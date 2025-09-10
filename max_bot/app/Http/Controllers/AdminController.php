<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Agent;
use App\Models\House;
use App\Data\StatesData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('admin.login');
    }

    /**
     * Handle admin login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        $totalHouses = House::count();
        $pendingHouses = House::where('approved', false)->count();
        $approvedHouses = House::where('approved', true)->count();
        $availableHouses = House::where('available', true)->count();
        $totalAgents = Agent::count();
        
        // Get location statistics
        $stateStats = House::selectRaw('state, COUNT(*) as count')
            ->groupBy('state')
            ->orderBy('count', 'desc')
            ->get();
        
        $lgaStats = House::selectRaw('lga, COUNT(*) as count')
            ->groupBy('lga')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Recent houses for quick approval
        $recentHouses = House::with('agent')
            ->where('approved', false)
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalHouses', 'pendingHouses', 'approvedHouses', 'availableHouses', 
            'totalAgents', 'stateStats', 'lgaStats', 'recentHouses'
        ));
    }

    /**
     * Show all houses for approval.
     */
    public function houses(Request $request)
    {
        $query = House::with('agent');
        
        // Filter by approval status
        if ($request->has('status')) {
            if ($request->status === 'pending') {
                $query->where('approved', false);
            } elseif ($request->status === 'approved') {
                $query->where('approved', true);
            }
        }
        
        // Filter by state
        if ($request->has('state') && $request->state !== '') {
            $query->where('state', $request->state);
        }
        
        // Search by property type or description
        if ($request->has('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('property_type', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $houses = $query->latest()->paginate(12);
        $states = array_keys(StatesData::getAllStates());

        return view('admin.houses.index', compact('houses', 'states'));
    }

    /**
     * Show a specific house for detailed review.
     */
    public function showHouse(House $house)
    {
        $house->load('agent');
        return view('admin.houses.show', compact('house'));
    }

    /**
     * Approve a house.
     */
    public function approveHouse(House $house)
    {
        $house->update([
            'approved' => true,
            'available' => true, // Make available when approved
        ]);

        return back()->with('success', 'House approved successfully!');
    }

    /**
     * Reject a house.
     */
    public function rejectHouse(House $house)
    {
        $house->update([
            'approved' => false,
            'available' => false,
        ]);

        return back()->with('success', 'House rejected successfully!');
    }

    /**
     * Show all agents.
     */
    public function agents(Request $request)
    {
        $query = Agent::withCount(['houses', 'houses as approved_houses_count' => function ($q) {
            $q->where('approved', true);
        }]);

        // Search functionality
        if ($request->has('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $agents = $query->latest()->paginate(15);

        return view('admin.agents.index', compact('agents'));
    }

    /**
     * Show a specific agent with their properties.
     */
    public function showAgent(Agent $agent)
    {
        $agent->load(['houses' => function ($query) {
            $query->latest();
        }]);

        $stats = [
            'total_houses' => $agent->houses->count(),
            'approved_houses' => $agent->houses->where('approved', true)->count(),
            'pending_houses' => $agent->houses->where('approved', false)->count(),
            'available_houses' => $agent->houses->where('available', true)->count(),
        ];

        return view('admin.agents.show', compact('agent', 'stats'));
    }

    /**
     * Show location statistics.
     */
    public function locations()
    {
        $stateStats = House::selectRaw('state, COUNT(*) as total_houses, 
                                        SUM(CASE WHEN approved = 1 THEN 1 ELSE 0 END) as approved_houses,
                                        SUM(CASE WHEN available = 1 THEN 1 ELSE 0 END) as available_houses')
            ->groupBy('state')
            ->orderBy('total_houses', 'desc')
            ->get();

        $lgaStats = House::selectRaw('state, lga, COUNT(*) as total_houses, 
                                      SUM(CASE WHEN approved = 1 THEN 1 ELSE 0 END) as approved_houses')
            ->groupBy('state', 'lga')
            ->orderBy('total_houses', 'desc')
            ->get();

        return view('admin.locations', compact('stateStats', 'lgaStats'));
    }

    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully!');
    }
}