<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Refferel;
use App\Models\TeamMember;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    public function store(Request $request)
    {
        // dd($request->all()); 
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'number' => 'required|string|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'referral_code' => 'required|string|exists:users,referral_code',
        ]);

        // Find referrer if code provided
        $referredBy = User::where('referral_code', $request->referral_code)->first();

        if (!$referredBy) {
            return redirect()->back()->with('error', 'Invalid referral code provided.');
        }

        $otp = random_int(100000, 999999);
        $code = $otp;

        $existingCode = User::where('referral_code', $code)->first();
        if ($existingCode) {
            $code = $code . random_int(100, 999);
        }

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->number,
            'otp'           => $otp,
            'active_status' => 0,
            'referral_code' => $code,
            'plain_password' => $request->password,
            'password'      => Hash::make($request->password),
            'role'          => 'team_member',
            'referred_by'   => $referredBy ? $referredBy->id : null,
        ]);

        event(new Registered($user));

        return redirect()->route('register.success', $user->id);
    }



    // public function store(Request $request)
    // {
    //     dd($request->all());

    //     // Find referrer if code was provided
    //     $referredBy = null;
    //     if ($request->referral_code) {
    //         $referredBy = Refferel::where('referral_code', $request->referral_code)->first();
    //     }



    //     $olduseremail = User::where('email', $request->email)->first();
    //     if (isset($olduseremail)) {
    //         return redirect()->back()->with('error', 'Email already exist !');
    //     } else {
    //         $oldphone = User::where('phone', $request->number)->first();

    //         if (isset($oldphone)) {
    //             return redirect()->back()->with('error', 'Phone number already exist !');
    //         } else {
    //             $user = new User();
    //             $user->name = $request->name;
    //             $user->email = $request->email;
    //             $user->phone = $request->number;
    //             $otp = random_int(100000, 999999);
    //             $user->otp = $otp;
    //             $otppass = $otp;
    //             $user->active_status = 0;
    //             $user->password = Hash::make($request->password);
    //             $user->plain_password = $request->password;
    //             $user->role = 'team_member';
    //             $user->referred_by  = $referredBy ? $referredBy->user_id : null;
    //             $success = $user->save();

    //             // TeamMember::create([
    //             //     'user_id' => $user->id,
    //             //     'name' => $request->name,
    //             //     'email' => $request->email,
    //             //     'phone' => $request->number,
    //             //     'join_date' => date('Y-m-d'),
    //             //     'active' => false,
    //             // ]);
    //         }
    //     }

    //     event(new Registered($user));

    //     return redirect()->route('register.success', $user->id);
    // }



    public function success($id)
    {
        $user = User::findOrFail($id);

        return view('auth.register-success', compact('user'));
    }
}
