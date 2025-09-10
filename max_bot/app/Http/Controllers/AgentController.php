<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AgentController extends Controller
{
    /**
     * Show the signup form.
     */
    public function showSignup()
    {
        return view('agent.signup');
    }

    /**
     * Handle agent registration.
     */
    public function signup(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:agents'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $agent = Agent::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'whatsapp_number' => $request->whatsapp_number,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('agent')->login($agent);

        return redirect()->route('agent.dashboard')->with('success', 'Registration successful!');
    }

    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('agent.login');
    }

    /**
     * Handle agent login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('agent')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('agent.dashboard')->with('success', 'Login successful!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the agent dashboard.
     */
    public function dashboard()
    {
        $agent = Auth::guard('agent')->user();
        $houses = $agent->houses()->latest()->get();

        return view('agent.dashboard', compact('agent', 'houses'));
    }

    /**
     * Handle agent logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('agent')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('agent.login')->with('success', 'Logged out successfully!');
    }
}