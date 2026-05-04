<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Shop;
use App\Models\ShopPhoto;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    /**
     * List all active shops (public).
     */
    public function index(Request $request)
    {
        $query = Shop::with(['category', 'vendor.user', 'coverPhoto'])
            ->active();

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $shops      = $query->latest()->paginate(9);
        $categories = Category::all();

        return view('shops.index', compact('shops', 'categories'));
    }

    /**
     * Show a single shop (public).
     */
    public function show(Shop $shop)
    {
        $shop->load(['category', 'vendor.user', 'photos', 'reviews.user']);
        return view('shops.show', compact('shop'));
    }

    /**
     * Show form to create a new shop (vendor only).
     */
    public function create()
    {
        $this->authorizeVendorOrAdmin();
        $categories = Category::all();
        return view('shops.create', compact('categories'));
    }

    /**
     * Store a new shop in the database.
     */
    public function store(Request $request)
    {
        $this->authorizeVendorOrAdmin();

        $validated = $request->validate([
            'name'         => 'required|string|min:3|max:100',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string|max:1000',
            'phone'        => 'nullable|string|max:20',
            'stall_number' => 'nullable|string|max:20',
            'photos'       => 'nullable|array',
            'photos.*'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Get or create vendor profile for the logged-in user
        $vendor = Vendor::firstOrCreate(
            ['user_id' => Auth::id()],
            ['phone' => $validated['phone'] ?? null]
        );

        $shop = Shop::create([
            'vendor_id'    => $vendor->id,
            'category_id'  => $validated['category_id'],
            'name'         => $validated['name'],
            'description'  => $validated['description'] ?? null,
            'phone'        => $validated['phone'] ?? null,
            'stall_number' => $validated['stall_number'] ?? null,
            'status'       => 'active',
        ]);

        // Handle photo uploads
        if ($request->hasFile('photos')) {
            $first = true;
            foreach ($request->file('photos') as $file) {
                $path = $file->store('photos', 'public');
                ShopPhoto::create([
                    'shop_id'  => $shop->id,
                    'path'     => $path,
                    'is_cover' => $first,
                ]);
                $first = false;
            }
        }

        return redirect()->route('shops.show', $shop)
            ->with('success', 'Boutique créée avec succès !');
    }

    /**
     * Show form to edit a shop.
     */
    public function edit(Shop $shop)
    {
        $this->authorizeOwnerOrAdmin($shop);
        $categories = Category::all();
        return view('shops.edit', compact('shop', 'categories'));
    }

    /**
     * Update shop in the database.
     */
    public function update(Request $request, Shop $shop)
    {
        $this->authorizeOwnerOrAdmin($shop);

        $validated = $request->validate([
            'name'         => 'required|string|min:3|max:100',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string|max:1000',
            'phone'        => 'nullable|string|max:20',
            'stall_number' => 'nullable|string|max:20',
            'status'       => 'required|in:active,inactive',
            'photos'       => 'nullable|array',
            'photos.*'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $shop->update($validated);

        // Handle new photo uploads
        if ($request->hasFile('photos')) {
            $hascover = $shop->coverPhoto()->exists();
            foreach ($request->file('photos') as $file) {
                $path = $file->store('photos', 'public');
                ShopPhoto::create([
                    'shop_id'  => $shop->id,
                    'path'     => $path,
                    'is_cover' => ! $hascover,
                ]);
                $hascover = true;
            }
        }

        return redirect()->route('shops.show', $shop)
            ->with('success', 'Boutique mise à jour avec succès !');
    }

    /**
     * Delete a shop.
     */
    public function destroy(Shop $shop)
    {
        $this->authorizeOwnerOrAdmin($shop);

        // Delete photos from storage
        foreach ($shop->photos as $photo) {
            Storage::disk('public')->delete($photo->path);
        }

        $shop->delete();

        return redirect()->route('shops.index')
            ->with('success', 'Boutique supprimée avec succès !');
    }

    /**
     * Delete a single photo from a shop.
     */
    public function destroyPhoto(ShopPhoto $photo)
    {
        $this->authorizeOwnerOrAdmin($photo->shop);
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return back()->with('success', 'Photo supprimée.');
    }

    // ── Private helpers ────────────────────────────────────────────────────────

    private function authorizeVendorOrAdmin(): void
    {
        $user = Auth::user();
        if (! $user->isVendor() && ! $user->isAdmin()) {
            abort(403, 'Accès refusé.');
        }
    }

    private function authorizeOwnerOrAdmin(Shop $shop): void
    {
        $user = Auth::user();
        if ($user->isAdmin()) return;

        $vendor = $user->vendor;
        if (! $vendor || $shop->vendor_id !== $vendor->id) {
            abort(403, 'Accès refusé.');
        }
    }
}
