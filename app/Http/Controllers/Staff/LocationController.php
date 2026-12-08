<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Municipality;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    /**
     * Display staff location management page
     */
    public function index()
    {
        // Get all municipalities
        $municipalities = DB::table('municipalities')
            ->orderBy('name')
            ->get()
            ->map(function ($municipality) {
                $municipality->type = 'municipality';
                $municipality->province = $municipality->province;
                return $municipality;
            });

        // Get all barangays with municipality info
        $barangays = DB::table('barangays')
            ->leftJoin('municipalities', 'barangays.municipality_id', '=', 'municipalities.id')
            ->select('barangays.*', 'municipalities.name as municipality_name', 'municipalities.province')
            ->orderBy('municipalities.name')
            ->orderBy('barangays.name')
            ->get()
            ->map(function ($barangay) {
                $barangay->type = 'barangay';
                $barangay->province = $barangay->province;
                return $barangay;
            });

        // Combine all locations
        $allLocations = $municipalities->concat($barangays);

        // Get statistics
        $municipalityCount = $municipalities->count();
        $barangayCount = $barangays->count();
        $totalLocations = $allLocations->count();

        return view('staff.locations.index', compact(
            'allLocations',
            'municipalityCount',
            'barangayCount',
            'totalLocations'
        ));
    }

    // ──────────────────────────────────────────────────────
    // Store Municipality - Direct creation without approval
    // ──────────────────────────────────────────────────────
    public function storeMunicipality(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'province' => 'required|string|max:100',
        ]);

        // Check for duplicates
        $exists = DB::table('municipalities')
            ->whereRaw('LOWER(name) = ?', [strtolower($data['name'])])
            ->where('province', $data['province'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => "'{$data['name']}' already exists in {$data['province']}."])
                ->withInput();
        }

        DB::table('municipalities')->insert([
            'name'       => $data['name'],
            'province'   => $data['province'],
            'status'     => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('staff.locations.index')
            ->with('success', "Municipality '{$data['name']}' added successfully.");
    }

    // ──────────────────────────────────────────────────────
    // Update Municipality - Staff can update municipalities
    // ──────────────────────────────────────────────────────
    public function updateMunicipality(Request $request, $id)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'province' => 'required|string|max:100',
        ]);

        // Check for duplicates (excluding current record)
        $exists = DB::table('municipalities')
            ->where('id', '!=', $id)
            ->whereRaw('LOWER(name) = ?', [strtolower($data['name'])])
            ->where('province', $data['province'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => "'{$data['name']}' already exists in {$data['province']}."])
                ->withInput();
        }

        DB::table('municipalities')->where('id', $id)->update([
            'name'       => $data['name'],
            'province'   => $data['province'],
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('staff.locations.index')
            ->with('success', "Municipality updated successfully.");
    }

    // ──────────────────────────────────────────────────────
    // Delete Municipality - Staff can delete municipalities
    // ──────────────────────────────────────────────────────
    public function destroyMunicipality($id)
    {
        // Check if any barangays are linked
        $barangayCount = DB::table('barangays')
            ->where('municipality_id', $id)
            ->count();

        if ($barangayCount > 0) {
            return back()->with('error', "Cannot delete — this municipality has {$barangayCount} barangay(s) linked to it. Delete the barangays first.");
        }

        $muni = DB::table('municipalities')->where('id', $id)->first();
        DB::table('municipalities')->where('id', $id)->delete();

        return redirect()
            ->route('staff.locations.index')
            ->with('success', "Municipality '{$muni->name}' deleted successfully.");
    }

    // ──────────────────────────────────────────────────────
    // Store Barangay - Direct creation without approval
    // ──────────────────────────────────────────────────────
    public function storeBarangay(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:100',
            'municipality_id' => 'required|exists:municipalities,id',
        ]);

        // Check for duplicates
        $exists = DB::table('barangays')
            ->whereRaw('LOWER(name) = ?', [strtolower($data['name'])])
            ->where('municipality_id', $data['municipality_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => "Barangay '{$data['name']}' already exists in this municipality."])
                ->withInput();
        }

        DB::table('barangays')->insert([
            'name'            => $data['name'],
            'municipality_id' => $data['municipality_id'],
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()
            ->route('staff.locations.index')
            ->with('success', "Barangay '{$data['name']}' added successfully.");
    }

    // ──────────────────────────────────────────────────────
    // Update Barangay - Staff can update barangays
    // ──────────────────────────────────────────────────────
    public function updateBarangay(Request $request, $id)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:100',
            'municipality_id' => 'required|exists:municipalities,id',
        ]);

        // Check for duplicates (excluding current record)
        $exists = DB::table('barangays')
            ->where('id', '!=', $id)
            ->whereRaw('LOWER(name) = ?', [strtolower($data['name'])])
            ->where('municipality_id', $data['municipality_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => "Barangay '{$data['name']}' already exists in this municipality."])
                ->withInput();
        }

        DB::table('barangays')->where('id', $id)->update([
            'name'            => $data['name'],
            'municipality_id' => $data['municipality_id'],
            'updated_at'      => now(),
        ]);

        return redirect()
            ->route('staff.locations.index')
            ->with('success', "Barangay updated successfully.");
    }

    // ──────────────────────────────────────────────────────
    // Delete Barangay - Staff can delete barangays
    // ──────────────────────────────────────────────────────
    public function destroyBarangay($id)
    {
        $bgy = DB::table('barangays')->where('id', $id)->first();
        DB::table('barangays')->where('id', $id)->delete();

        return redirect()
            ->route('staff.locations.index')
            ->with('success', "Barangay '{$bgy->name}' deleted successfully.");
    }

}