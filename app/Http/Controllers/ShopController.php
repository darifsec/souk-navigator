<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Shop;
use App\Models\ShopPhoto;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Shop::with(['category', 'vendor.user', 'coverPhoto'])->active();

            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            $shops      = $query->latest()->paginate(9);
            $categories = Category::all();

            return view('shops.index', compact('shops', 'categories'));

        } catch (\Exception $e) {
            Log::error('Erreur chargement boutiques : ' . $e->getMessage());
            return back()->with('error', 'Impossible de charger les boutiques. Veuillez réessayer.');
        }
    }

    public function show(Shop $shop)
    {
        try {
            $shop->load(['category', 'vendor.user', 'photos', 'reviews.user']);
            return view('shops.show', compact('shop'));

        } catch (\Exception $e) {
            Log::error('Erreur affichage boutique ID ' . $shop->id . ' : ' . $e->getMessage());
            return redirect()->route('shops.index')
                ->with('error', 'Boutique introuvable ou une erreur est survenue.');
        }
    }

    public function create()
    {
        try {
            $this->authorizeVendorOrAdmin();
            $categories = Category::all();
            return view('shops.create', compact('categories'));

        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Erreur formulaire création : ' . $e->getMessage());
            return redirect()->route('shops.index')
                ->with('error', 'Impossible d\'ouvrir le formulaire. Veuillez réessayer.');
        }
    }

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

        try {
            $vendor = Vendor::firstOrCreate(
                ['user_id' => Auth::id()],
                ['phone'   => $validated['phone'] ?? null]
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

        } catch (\Exception $e) {
            Log::error('Erreur création boutique : ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Une erreur est survenue lors de la création. Veuillez réessayer.');
        }
    }

    public function edit(Shop $shop)
    {
        try {
            $this->authorizeOwnerOrAdmin($shop);
            $categories = Category::all();
            return view('shops.edit', compact('shop', 'categories'));

        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Erreur formulaire édition : ' . $e->getMessage());
            return redirect()->route('shops.index')
                ->with('error', 'Impossible d\'ouvrir le formulaire de modification.');
        }
    }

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

        try {
            $shop->update($validated);

            if ($request->hasFile('photos')) {
                $hascover = $shop->coverPhoto()->exists();
                foreach ($request->file('photos') as $file) {
                    $path = $file->store('photos', 'public');
                    ShopPhoto::create([
                        'shop_id'  => $shop->id,
                        'path'     => $path,
                        'is_cover' => !$hascover,
                    ]);
                    $hascover = true;
                }
            }

            return redirect()->route('shops.show', $shop)
                ->with('success', 'Boutique mise à jour avec succès !');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour boutique ID ' . $shop->id . ' : ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Une erreur est survenue lors de la mise à jour.');
        }
    }

    public function destroy(Shop $shop)
    {
        try {
            $this->authorizeOwnerOrAdmin($shop);

            foreach ($shop->photos as $photo) {
                Storage::disk('public')->delete($photo->path);
            }

            $shop->delete();

            return redirect()->route('shops.index')
                ->with('success', 'Boutique supprimée avec succès !');

        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Erreur suppression boutique ID ' . $shop->id . ' : ' . $e->getMessage());
            return redirect()->route('shops.index')
                ->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }

    public function destroyPhoto(ShopPhoto $photo)
    {
        try {
            $this->authorizeOwnerOrAdmin($photo->shop);
            Storage::disk('public')->delete($photo->path);
            $photo->delete();
            return back()->with('success', 'Photo supprimée.');

        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Erreur suppression photo ID ' . $photo->id . ' : ' . $e->getMessage());
            return back()->with('error', 'Impossible de supprimer la photo.');
        }
    }

    private function authorizeVendorOrAdmin(): void
    {
        $user = Auth::user();
        if (!$user->isVendor() && !$user->isAdmin()) {
            abort(403, 'Accès refusé. Vous devez être vendeur ou administrateur.');
        }
    }

    private function authorizeOwnerOrAdmin(Shop $shop): void
    {
        $user = Auth::user();
        if ($user->isAdmin()) return;

        $vendor = $user->vendor;
        if (!$vendor || $shop->vendor_id !== $vendor->id) {
            abort(403, 'Accès refusé. Vous n\'êtes pas le propriétaire de cette boutique.');
        }
    }
}
