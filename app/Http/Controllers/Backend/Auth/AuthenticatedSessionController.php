<?php

namespace App\Http\Controllers\Backend\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view or redirect if already logged in.
     */
    public function create()
    {
        if (Auth::guard('admin')->check()) {
            return $this->redirectByRole(Auth::guard('admin')->user());
        }

        return view('backend.auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        // Debug incoming request
        // dd($request->all());

        // Try to login with email, password and status = 1 (active)
        if (Auth::guard('admin')->attempt([
            'email'    => $request->email,
            'password' => $request->password,
            'status'   => 'Active',
        ])) {
            $admin = Auth::guard('admin')->user();

            \Log::info("Logged in as role(s): " . json_encode($admin->getRoleNames()));

            return $this->redirectByRole($admin);
        }

        // If credentials or status don't match
        return redirect()->back()->with('error', 'Your account is inactive or credentials do not match.');
    }


    /**
     * Logout admin.
     */
    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }

    /**
     * Common role-based redirection logic.
     */
    private function redirectByRole(Admin $admin)
    {
        if ($admin->hasRole('superadmin')) {
            return redirect()->intended(RouteServiceProvider::ADMINHOME);
        }

        if ($admin->hasRole(['admin', 'team_leader', 'senior_councilor', 'sub_councilor', 'trainer', 'senior_leader', 'account_manager'])) {
            return redirect('admin/dashboard');
        }

        // if ($admin->hasRole('manager')) {
        //     return redirect('order/manager/dashboard');
        // }

        if ($admin->hasRole('user')) {
            return redirect('order/dashboard');
        }

        abort(403, 'Unauthorized');
    }

    /**
     * Generic admin dashboard (multiple roles allowed).
     */
    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->hasRole(['superadmin', 'admin', 'account_manager', 'user', 'team_leader', 'senior_councilor', 'sub_councilor', 'trainer', 'senior_leader'])) {
            return view('backend.content.maincontent');
        }

        abort(403, 'Unauthorized');
    }

    /**
     * Manager dashboard.
     */
    public function managerdashboard()
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->hasRole(['account_manager', 'superadmin', 'admin'])) {
            return view('admin.content.adminmaincontent');
        }

        abort(403, 'Unauthorized');
    }

    /**
     * User dashboard.
     */
    public function userdashboard()
    {
        $admin = Auth::guard('admin')->user();

        if ($admin->hasRole(['user', 'superadmin', 'admin'])) {
            return view('admin.content.adminmaincontent');
        }

        abort(403, 'Unauthorized');
    }
}