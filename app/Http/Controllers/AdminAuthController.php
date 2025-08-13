<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private function getAdminCredentials()
    {
        return [
            [
                'email' => 'admin@moviesite.com',
                'password' => 'admin123',
                'name' => 'Super Admin',
                'role' => 'Administrator'
            ],
            [
                'email' => 'manager@moviesite.com',
                'password' => 'manager123',
                'name' => 'Content Manager',
                'role' => 'Manager'
            ],
            [
                'email' => 'moderator@moviesite.com',
                'password' => 'moderator123',
                'name' => 'Content Moderator',
                'role' => 'Moderator'
            ]
        ];
    }

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        
        $credentials = $this->getAdminCredentials();
        return view('admin.login', compact('credentials'));
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');
        
        $credentials = $this->getAdminCredentials();
        $admin = collect($credentials)->firstWhere('email', $email);
        
        if ($admin && $admin['password'] === $password) {
            session([
                'admin_logged_in' => true,
                'admin_user' => $admin
            ]);
            
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $admin['name'] . '!');
        }
        
        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login')->with('success', 'Logged out successfully!');
    }
}