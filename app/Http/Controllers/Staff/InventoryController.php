<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\InventoryDisposal;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PDF;

class InventoryController extends Controller
{
    // Level 1 — All categories
    public function index()
    {
        $categories = Category::withCount('subcategories')->get();
        
        // Get low stock items (only available items for alerts)
        $lowStockItems = Inventory::available()
            ->where('quantity', '<=', 100)
            ->with('item.subcategory.category')
            ->get();
        $lowStockCount = $lowStockItems->count();
        
        // Get expiring items (only available items for alerts)
        $expiringItems = Inventory::expiringWithin(100)
            ->whereDate('expiration_date', '>=', now())
            ->with('item.subcategory.category')
            ->get();
        $expiringCount = $expiringItems->count();
        
        // Get inventory items with quantity 0-100 for the main page
        $allInventoryItems = Inventory::with('item.subcategory.category')
            ->whereHas('item')
            ->where('quantity', '<=', 100)
            ->orderBy('item_id')
            ->get();
        
        return view('staff.inventory.index', compact(
            'categories',
            'lowStockItems',
            'lowStockCount',
            'expiringItems',
            'expiringCount',
            'allInventoryItems'
        ));
    }

    // PDF Generation - Inventory by Category
    public function pdf(Request $request)
    {
        try {
            // Get all categories with their subcategories and items
            $categories = Category::with(['subcategories.items.inventory'])
                ->orderBy('name')
                ->get();

            $pdfData = [
                'categories' => $categories,
                'generated_date' => now()->format('F d, Y - h:i A')
            ];

            // Get paper size and orientation from request (default to A4 landscape)
            $paperSize = $request->input('paper_size', 'A4');
            $orientation = $request->input('orientation', 'landscape');

            $pdf = PDF::loadView('staff.inventory.pdf', $pdfData);
            $pdf->setPaper($paperSize, $orientation);
            return $pdf->download('inventory-by-category-' . now()->format('Y-m-d') . '.pdf');

        } catch (\Exception $e) {
            return redirect()->route('staff.inventory.index')
                ->with('error', 'Failed to generate PDF: ' . $e->getMessage());
        }
    }

    // Level 2 — Subcategories under a category
    public function showCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $subcategories = Subcategory::withCount('items')
            ->where('category_id', $id)
            ->orderBy('name')
            ->get();

        $subcategoryId = $request->query('subcategory');

        $itemsQuery = Item::with(['inventory', 'subcategory'])
            ->whereHas('subcategory', function ($q) use ($id) {
                $q->where('category_id', $id);
            });

        if ($subcategoryId) {
            $itemsQuery->where('subcategory_id', $subcategoryId);
        }

        $items = $itemsQuery->orderBy('name')->get();

        return view('staff.inventory.show_category', compact(
            'category',
            'subcategories',
            'items',
            'subcategoryId'
        ));
    }

    // Level 3 — Items under a subcategory
    public function showSubcategory($id)
    {
        $subcategory = Subcategory::with('category')->findOrFail($id);
        $items       = Item::with('inventory')
            ->where('subcategory_id', $id)->get();
        return view('staff.inventory.show_subcategory', compact('subcategory', 'items'));
    }

    // Category CRUD
    public function createCategory()
    {
        return view('staff.inventory.create_category');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        Category::create($validated);

        return redirect()->route('staff.inventory.index')
            ->with('success', 'Category created successfully.');
    }

    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('staff.inventory.edit_category', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $category->update($validated);

        return redirect()->route('staff.inventory.index')
            ->with('success', 'Category updated successfully.');
    }

    // Subcategory CRUD
    public function createSubcategory($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        return view('staff.inventory.create_subcategory', compact('category'));
    }

    public function storeSubcategory(Request $request, $categoryId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $validated['category_id'] = $categoryId;
        Subcategory::create($validated);

        return redirect()->route('staff.inventory.category.show', $categoryId)
            ->with('success', 'Subcategory created successfully.');
    }

    public function editSubcategory($id)
    {
        $subcategory = Subcategory::with('category')->findOrFail($id);
        return view('staff.inventory.edit_subcategory', compact('subcategory'));
    }

    public function updateSubcategory(Request $request, $id)
    {
        $subcategory = Subcategory::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $subcategory->update($validated);

        return redirect()->route('staff.inventory.category.show', $subcategory->category_id)
            ->with('success', 'Subcategory updated successfully.');
    }

    // Item CRUD
    public function createItem($subcategoryId)
    {
        $subcategory = Subcategory::with('category')->findOrFail($subcategoryId);
        return view('staff.inventory.create_item', compact('subcategory'));
    }

    public function storeItem(Request $request, $subcategoryId)
    {
        $subcategory = Subcategory::with('category')->findOrFail($subcategoryId);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'location' => 'nullable|string|max:255',
            'condition' => 'nullable|string|max:255',
            'expiration_date' => 'nullable|date',
            'box_code' => 'nullable|string|max:50'
        ]);

        $item = Item::create([
            'category_id'    => $subcategory->category_id,
            'subcategory_id' => $subcategoryId,
            'name'           => $validated['name'],
            'description'    => $validated['description'],
            'unit'           => $validated['unit'],
        ]);

        // Create inventory record
        Inventory::create([
            'item_id'         => $item->id,
            'quantity'        => $validated['quantity'],
            'expiration_date' => $validated['expiration_date'] ?? null,
            'box_code'        => $validated['box_code'] ?? null,
        ]);

        return redirect()->route('staff.inventory.category.show', [
            'id' => Subcategory::findOrFail($subcategoryId)->category_id,
            'subcategory' => $subcategoryId,
        ])->with('success', 'Item created successfully.');
    }

    public function editItem($id)
    {
        $item = Item::with(['subcategory.category', 'inventory'])->findOrFail($id);
        return view('staff.inventory.edit_item', compact('item'));
    }

    public function updateItem(Request $request, $id)
    {
        $item = Item::with('inventory')->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'location' => 'nullable|string|max:255',
            'condition' => 'nullable|string|max:255',
            'expiration_date' => 'nullable|date',
            'box_code' => 'nullable|string|max:50'
        ]);

        $item->update([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'unit' => $validated['unit'],
        ]);

        // Update inventory record
        if ($item->inventory) {
            $item->inventory->update([
                'quantity' => $validated['quantity'],
                'expiration_date' => $validated['expiration_date'] ?? null,
                'box_code' => $validated['box_code'] ?? null,
            ]);

            // Check for low stock (10 or less)
            if ($validated['quantity'] <= 10) {
                NotificationService::stockLow($item->id);
            }

            // Check for expiring items (within 7 days)
            if ($validated['expiration_date']) {
                $expirationDate = \Carbon\Carbon::parse($validated['expiration_date']);
                if ($expirationDate->diffInDays(now()) <= 7 && $expirationDate->isFuture()) {
                    NotificationService::expirySoon($item->id, $expirationDate->diffInDays(now()));
                }
            }

            NotificationService::inventoryUpdated($item->id, auth()->id());
        }

        return redirect()->route('staff.inventory.category.show', [
            'id' => $item->subcategory->category_id ?? Subcategory::find($item->subcategory_id)?->category_id,
            'subcategory' => $item->subcategory_id,
        ])->with('success', 'Item updated successfully.');
    }

    // Category destroy
    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        
        // Check if category has subcategories
        if ($category->subcategories()->count() > 0) {
            return redirect()->route('staff.inventory.index')
                ->with('error', 'Cannot delete category with existing subcategories.');
        }
        
        $category->delete();
        
        return redirect()->route('staff.inventory.index')
            ->with('success', 'Category deleted successfully.');
    }

    // Subcategory destroy
    public function destroySubcategory($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        
        // Check if subcategory has items
        if ($subcategory->items()->count() > 0) {
            return redirect()->route('staff.inventory.category.show', $subcategory->category_id)
                ->with('error', 'Cannot delete subcategory with existing items.');
        }
        
        $subcategory->delete();
        
        return redirect()->route('staff.inventory.category.show', $subcategory->category_id)
            ->with('success', 'Subcategory deleted successfully.');
    }

    // Item destroy
    public function destroyItem($id)
    {
        $item = Item::with('subcategory')->findOrFail($id);
        $categoryId = $item->subcategory->category_id ?? null;
        $subcategoryId = $item->subcategory_id;
        
        // Delete inventory record if exists
        if ($item->inventory) {
            $item->inventory->delete();
        }
        
        $item->delete();
        
        return redirect()->route('staff.inventory.category.show', [
            'id' => $categoryId,
            'subcategory' => $subcategoryId,
        ])->with('success', 'Item deleted successfully.');
    }

    /**
     * Process disposal of expiring item
     */
    public function processDisposal(Request $request, $inventoryId)
    {
        \Log::info('Staff processDisposal called', ['inventoryId' => $inventoryId, 'request' => $request->all()]);
        
        $inventory = Inventory::with('item')->findOrFail($inventoryId);

        $validated = $request->validate([
            'disposal_type' => 'required|in:throw,others',
            'other_description' => 'required_if:disposal_type,others|nullable|string|max:500',
            'quantity_disposed' => 'required|integer|min:1|max:' . $inventory->quantity,
        ]);

        \Log::info('Staff Validation passed', ['validated' => $validated]);

        // Create disposal record
        $disposal = InventoryDisposal::create([
            'inventory_id' => $inventory->id,
            'disposal_type' => $validated['disposal_type'],
            'other_description' => $validated['other_description'] ?? null,
            'quantity_disposed' => $validated['quantity_disposed'],
            'disposed_by' => auth()->id(),
            'disposed_at' => now(),
        ]);

        \Log::info('Staff Disposal record created', ['disposal_id' => $disposal->id]);

        // Trigger notification for inventory disposal
        try {
            NotificationService::inventoryDisposed(
                $inventory->id,
                $validated['quantity_disposed'],
                $validated['disposal_type'],
                auth()->id()
            );
            \Log::info('Inventory disposal notification sent', ['inventory_id' => $inventory->id]);
        } catch (\Exception $e) {
            \Log::error('Failed to send inventory disposal notification', ['error' => $e->getMessage()]);
        }

        // Update inventory based on quantity
        if ($validated['quantity_disposed'] >= $inventory->quantity) {
            // Set quantity to 0 instead of deleting to preserve disposal record
            $inventory->update([
                'quantity' => 0,
            ]);
        } else {
            // Reduce quantity
            $inventory->update([
                'quantity' => $inventory->quantity - $validated['quantity_disposed'],
            ]);
        }

        return redirect()->route('staff.inventory.index')
            ->with('success', 'Item disposed successfully and removed from inventory.');
    }

    /**
     * Show disposal history
     */
    public function disposalHistory()
    {
        $disposals = InventoryDisposal::with(['inventory.item.subcategory.category', 'disposedBy'])
            ->orderBy('disposed_at', 'desc')
            ->paginate(20);

        return view('staff.inventory.disposal_history', compact('disposals'));
    }
}
