<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Shop;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    // ── Middleware : admin only ────────────────────────────────────────────────
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->isAdmin()) {
                abort(403, 'Accès réservé aux administrateurs.');
            }
            return $next($request);
        });
    }

    // ── Dashboard ──────────────────────────────────────────────────────────────
    public function dashboard()
    {
        try {
            $stats = [
                'users'    => User::count(),
                'vendors'  => User::where('role', 'vendor')->count(),
                'visitors' => User::where('role', 'visitor')->count(),
                'shops'    => Shop::count(),
                'active'   => Shop::where('status', 'active')->count(),
                'inactive' => Shop::where('status', 'inactive')->count(),
            ];
            $recentUsers = User::latest()->take(5)->get();
            $recentShops = Shop::with('category', 'vendor.user')->latest()->take(5)->get();

            return view('admin.dashboard', compact('stats', 'recentUsers', 'recentShops'));

        } catch (\Exception $e) {
            Log::error('Erreur dashboard admin : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du chargement du dashboard.');
        }
    }

    // ── Users list ─────────────────────────────────────────────────────────────
    public function users(Request $request)
    {
        try {
            $query = User::query();

            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('email', 'like', '%' . $request->search . '%');
            }
            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }

            $users = $query->latest()->paginate(10);
            return view('admin.users', compact('users'));

        } catch (\Exception $e) {
            Log::error('Erreur liste utilisateurs : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du chargement des utilisateurs.');
        }
    }

    // ── Edit user role ─────────────────────────────────────────────────────────
    public function editUser(User $user)
    {
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:visitor,vendor,admin',
        ]);

        try {
            $oldRole = $user->role;
            $user->update([
                'name'  => $request->name,
                'email' => $request->email,
                'role'  => $request->role,
            ]);

            // If promoted to vendor, create vendor profile
            if ($request->role === 'vendor' && $oldRole !== 'vendor') {
                Vendor::firstOrCreate(['user_id' => $user->id]);
            }

            return redirect()->route('admin.users')
                ->with('success', 'Utilisateur mis à jour avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur mise à jour utilisateur ID ' . $user->id . ' : ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Une erreur est survenue lors de la mise à jour.');
        }
    }

    // ── Delete user ────────────────────────────────────────────────────────────
    public function destroyUser(User $user)
    {
        try {
            if ($user->id === auth()->id()) {
                return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            }
            $user->delete();
            return redirect()->route('admin.users')
                ->with('success', 'Utilisateur supprimé avec succès.');

        } catch (\Exception $e) {
            Log::error('Erreur suppression utilisateur ID ' . $user->id . ' : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    // ── Shops management ───────────────────────────────────────────────────────
    public function shops(Request $request)
    {
        try {
            $query = Shop::with(['category', 'vendor.user']);

            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $shops = $query->latest()->paginate(10);
            return view('admin.shops', compact('shops'));

        } catch (\Exception $e) {
            Log::error('Erreur liste boutiques admin : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du chargement des boutiques.');
        }
    }

    // ── Toggle shop status ─────────────────────────────────────────────────────
    public function toggleShop(Shop $shop)
    {
        try {
            $shop->update([
                'status' => $shop->status === 'active' ? 'inactive' : 'active'
            ]);
            $label = $shop->status === 'active' ? 'activée' : 'désactivée';
            return back()->with('success', "Boutique {$label} avec succès.");

        } catch (\Exception $e) {
            Log::error('Erreur toggle boutique ID ' . $shop->id . ' : ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du changement de statut.');
        }
    }
}
