<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PageController extends Controller
{
    public function dashboard(Request $request)
    {
        if(Auth::check() && Auth::user()->role !== 'admin'){
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('admin.login');
        }

        $users = User::query()->latest()->paginate(10);
        return view('pages.dashboard', compact('users'));
    }
    public function user_details($id)
    {
        $user = User::findOrFail($id)->with('profile')->first();
        return view('components.user_details', compact('user'));
    }

    public function login()
    {
        return view('pages.login');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function loginPost(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'phone' => 'Login failed. Invalid credentials.',
            ])->withInput($request->only('phone'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role !== 'admin') {
            Auth::logout();

            return back()->withErrors([
                'phone' => 'You do not have admin access.',
            ]);
        }

        return redirect()->intended(route('admin.dashboard'));
    }


}
