<?php

namespace App\Http\Controllers\Admin;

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
    /**
     * Generate a random color for inventory containers
     */
    public function generateRandomColor()
    {
        $colors = [
            '#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7',
            '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2',
            '#F8B739', '#52B788', '#E76F51', '#8E7CC3', '#F4A261',
            '#E9C46A', '#2A9D8F', '#E63946', '#A8DADC', '#457B9D',
            '#1D3557', '#F1FAEE', '#A8DADC', '#457B9D', '#1D3557',
            '#FF006E', '#FB5607', '#FFBE0B', '#8338EC', '#3A86FF'
        ];
        
        return $colors[array_rand($colors)];
    }

    // Level 1 — All categories
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        // Debug: Log the search term
        if ($search) {
            \Log::info('Search term: ' . $search);
        }
        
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
        
        // Search items if search query provided
        $searchResults = null;
        if ($search) {
            $searchResults = Item::with('subcategory.category')
                ->where(function($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%')
                          ->orWhereHas('subcategory', function($subQuery) use ($search) {
                              $subQuery->where('name', 'LIKE', '%' . $search . '%');
                          })
                          ->orWhereHas('subcategory.category', function($catQuery) use ($search) {
                              $catQuery->where('name', 'LIKE', '%' . $search . '%');
                          });
                })
                ->get();
                
            // Debug: Log the number of results
            \Log::info('Search results count: ' . $searchResults->count());
            foreach ($searchResults as $result) {
                \Log::info('Found item: ' . $result->name);
            }
        }
        
        return view('admin.inventory.index', compact(
            'categories',
            'lowStockItems',
            'lowStockCount',
            'expiringItems',
            'expiringCount',
            'allInventoryItems',
            'search',
            'searchResults'
        ));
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

        return view('admin.inventory.show_category', compact(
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
        return view('admin.inventory.show_subcategory', compact('subcategory', 'items'));
    }

    // Category CRUD
    public function createCategory()
    {
        return view('admin.inventory.create_category');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name'        => $request->name,
            'description' => $request->description,
            'color'       => $this->generateRandomColor(),
        ]);

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Category created successfully.');
    }

    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.inventory.edit_category', compact('category'));
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Category updated.');
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Category deleted.');
    }

    // Subcategory CRUD
    public function createSubcategory($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        return view('admin.inventory.create_subcategory', compact('category'));
    }

    public function storeSubcategory(Request $request, $categoryId)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        Subcategory::create([
            'category_id' => $categoryId,
            'name'        => $request->name,
            'color'       => $this->generateRandomColor(),
        ]);

        return redirect()->route('admin.inventory.category.show', $categoryId)
            ->with('success', 'Subcategory created.');
    }

    public function editSubcategory($id)
    {
        $subcategory = Subcategory::with('category')->findOrFail($id);
        return view('admin.inventory.edit_subcategory', compact('subcategory'));
    }

    public function updateSubcategory(Request $request, $id)
    {
        $subcategory = Subcategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $subcategory->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.inventory.category.show', $subcategory->category_id)
            ->with('success', 'Subcategory updated.');
    }

    public function destroySubcategory($id)
    {
        $subcategory = Subcategory::findOrFail($id);
                $categoryId = $subcategory->category_id;
        $subcategory->delete();

        return redirect()->route('admin.inventory.category.show', $categoryId)
            ->with('success', 'Subcategory deleted.');
    }

    // Item CRUD
    public function createItem($subcategoryId)
    {
        $subcategory = Subcategory::with('category')->findOrFail($subcategoryId);
        return view('admin.inventory.create_item', compact('subcategory'));
    }

    public function storeItem(Request $request, $subcategoryId)
    {
        $subcategory = Subcategory::findOrFail($subcategoryId);

        $request->validate([
            'name'            => 'required|string|max:150',
            'description'     => 'nullable|string',
            'unit'            => 'required|string|max:50',
            'quantity'        => 'required|integer|min:0',
            'expiration_date' => 'nullable|date',
            'box_code'        => 'nullable|string|max:50',
        ]);

        $item = Item::create([
            'category_id'    => $subcategory->category_id,
            'subcategory_id' => $subcategoryId,
            'name'           => $request->name,
            'description'    => $request->description,
            'unit'           => $request->unit,
            'color'          => $this->generateRandomColor(),
        ]);

        Inventory::create([
            'item_id'         => $item->id,
            'quantity'        => $request->quantity,
            'expiration_date' => $request->expiration_date,
            'box_code'        => $request->box_code,
        ]);

        // Trigger notification for inventory addition
        NotificationService::inventoryAdded($item->id, auth()->id());

        return redirect()->route('admin.inventory.category.show', [
            'id' => Subcategory::findOrFail($subcategoryId)->category_id,
            'subcategory' => $subcategoryId,
        ])->with('success', 'Item added successfully.');
    }

    public function editItem($id)
    {
        $item        = Item::with(['inventory', 'subcategory.category'])->findOrFail($id);
        $subcategory = $item->subcategory;
        return view('admin.inventory.edit_item', compact('item', 'subcategory'));
    }

    public function updateItem(Request $request, $id)
    {
        $item = Item::with('inventory')->findOrFail($id);

        $request->validate([
            'name'            => 'required|string|max:150',
            'description'     => 'nullable|string',
            'unit'            => 'required|string|max:50',
            'quantity'        => 'required|integer|min:0',
            'expiration_date' => 'nullable|date',
            'box_code'        => 'nullable|string|max:50',
        ]);

        $item->update([
            'name'        => $request->name,
            'description' => $request->description,
            'unit'        => $request->unit,
        ]);

        if ($item->inventory) {
            $item->inventory->update([
                'quantity'        => $request->quantity,
                'expiration_date' => $request->expiration_date,
                'box_code'        => $request->box_code,
            ]);

            // Check for low stock (10 or less)
            if ($request->quantity <= 10) {
                NotificationService::stockLow($item->id);
            }

            // Check for expiring items (within 7 days)
            if ($request->expiration_date) {
                $expirationDate = \Carbon\Carbon::parse($request->expiration_date);
                if ($expirationDate->diffInDays(now()) <= 7 && $expirationDate->isFuture()) {
                    NotificationService::expirySoon($item->id, $expirationDate->diffInDays(now()));
                }
            }

            NotificationService::inventoryUpdated($item->id, auth()->id());
        } else {
            Inventory::create([
                'item_id'         => $item->id,
                'quantity'        => $request->quantity,
                'expiration_date' => $request->expiration_date,
                'box_code'        => $request->box_code,
            ]);
        }

        return redirect()->route('admin.inventory.category.show', [
            'id' => $item->subcategory->category_id ?? Subcategory::find($item->subcategory_id)?->category_id,
            'subcategory' => $item->subcategory_id,
        ])->with('success', 'Item updated.');
    }

    public function destroyItem($id)
    {
        $item          = Item::with('subcategory')->findOrFail($id);
        $categoryId    = $item->subcategory->category_id ?? null;
        $subcategoryId = $item->subcategory_id;
        if ($item->image) Storage::disk('public')->delete($item->image);
        if ($item->inventory) {
            $item->inventory->delete();
        }
        $item->delete();

        return redirect()->route('admin.inventory.category.show', [
            'id' => $categoryId,
            'subcategory' => $subcategoryId,
        ])->with('success', 'Item deleted.');
    }

    // PDF Generation - Inventory by Category
    public function pdf(Request $request)
    {
        try {
            // Get all categories with their subcategories and items
            $categories = Category::with(['subcategories.items.inventory'])
                ->orderBy('name')
                ->get();

            // Calculate summary statistics
            $totalCategories = $categories->count();
            $totalSubcategories = $categories->sum(function($category) {
                return $category->subcategories->count();
            });
            $totalItems = 0;
            $totalQuantity = 0;
            $lowStockItems = 0;
            $expiringItems = 0;

            foreach ($categories as $category) {
                foreach ($category->subcategories as $subcategory) {
                    $totalItems += $subcategory->items->count();
                    foreach ($subcategory->items as $item) {
                        if ($item->inventory) {
                            $totalQuantity += $item->inventory->quantity;

                            // Check low stock (10 or less)
                            if ($item->inventory->quantity <= 10) {
                                $lowStockItems++;
                            }

                            // Check expiring items (within 100 days)
                            if ($item->inventory->expiration_date) {
                                $expirationDate = \Carbon\Carbon::parse($item->inventory->expiration_date);
                                if ($expirationDate->isPast()) {
                                    $expiringItems++;
                                } elseif ($expirationDate->diffInDays(now()) <= 100) {
                                    $expiringItems++;
                                }
                            }
                        } else {
                            $lowStockItems++; // No stock counts as low stock
                        }
                    }
                }
            }

            $pdfData = [
                'categories' => $categories,
                'totalCategories' => $totalCategories,
                'totalSubcategories' => $totalSubcategories,
                'totalItems' => $totalItems,
                'totalQuantity' => $totalQuantity,
                'lowStockItems' => $lowStockItems,
                'expiringItems' => $expiringItems,
                'generated_date' => now()->format('F d, Y - h:i A')
            ];

            // Get paper size and orientation from request (default to A4 landscape)
            $paperSize = $request->input('paper_size', 'A4');
            $orientation = $request->input('orientation', 'landscape');

            $pdf = PDF::loadView('admin.inventory.pdf', $pdfData);
            $pdf->setPaper($paperSize, $orientation);
            return $pdf->download('inventory-by-category-' . now()->format('Y-m-d') . '.pdf');

        } catch (\Exception $e) {
            return redirect()->route('admin.inventory.index')
                ->with('error', 'Failed to generate PDF: ' . $e->getMessage());
        }
    }

    /**
     * Process disposal of expiring item
     */
    public function processDisposal(Request $request, $inventoryId)
    {
        \Log::info('processDisposal called', ['inventoryId' => $inventoryId, 'request' => $request->all()]);
        
        $inventory = Inventory::with('item')->findOrFail($inventoryId);

        $validated = $request->validate([
            'disposal_type' => 'required|in:throw,others',
            'other_description' => 'required_if:disposal_type,others|nullable|string|max:500',
            'quantity_disposed' => 'required|integer|min:1|max:' . $inventory->quantity,
        ]);

        \Log::info('Validation passed', ['validated' => $validated]);

        // Create disposal record
        $disposal = InventoryDisposal::create([
            'inventory_id' => $inventory->id,
            'disposal_type' => $validated['disposal_type'],
            'other_description' => $validated['other_description'] ?? null,
            'quantity_disposed' => $validated['quantity_disposed'],
            'disposed_by' => auth()->id(),
            'disposed_at' => now(),
        ]);

        \Log::info('Disposal record created', ['disposal_id' => $disposal->id]);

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

        // Return JSON for AJAX requests, redirect for normal form submissions
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item disposed successfully'
            ]);
        }

        return redirect()->route('admin.inventory.index')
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

        return view('admin.inventory.disposal_history', compact('disposals'));
    }
}