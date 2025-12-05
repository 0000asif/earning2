<?php

namespace App\Http\Controllers;

use App\Models\Refferel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RefferelController extends Controller
{
    public function index()
    {
        $refferels = Refferel::with('user', 'member')->get();
        dd($refferels);
        return view('backend.content.refferels.index', compact('refferels'));
    }

    public function generateReferralCode(Request $request)
    {
        $user = Auth::user();

        if ($user->hasReferralCode()) {
            return response()->json([
                'success' => true,
                'message' => 'Refferel code already exists',
                'code' => $user->referralCode()
            ]);
        }

        $referral = $user->generateReferralCode();

        return response()->json([
            'success' => true,
            'message' => 'Refferel code generated successfully',
            'code' => $referral->referral_code
        ]);
    }

    public function applyReferralCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'referral_code' => 'required|exists:referrals,referral_code'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $referrer = Refferel::where('referral_code', $request->referral_code)
            ->first()
            ->referrer;

        $user = Auth::user();

        // Check if user already applied this code
        $existing = Refferel::where('referred_user_id', $user->id)
            ->where('referred_by_code', $request->referral_code)
            ->exists();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'You have already used this referral code'
            ], 400);
        }

        $referral = Refferel::create([
            'referrer_id' => $referrer->id,
            'referred_user_id' => $user->id,
            'referral_code' => Refferel::generateReferralCode($user),
            'referred_by_code' => $request->referral_code,
            'status' => 'pending'
        ]);

        // Here you can add any referral bonus logic

        return response()->json([
            'success' => true,
            'message' => 'Refferel code applied successfully',
            'referral' => $referral
        ]);
    }

    public function approveReferral($id)
    {
        $referral = Refferel::findOrFail($id);

        if ($referral->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Refferel is not in pending status'
            ], 400);
        }

        $referral->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id()
        ]);

        // Add referral rewards logic here

        return response()->json([
            'success' => true,
            'message' => 'Refferel approved successfully',
            'referral' => $referral
        ]);
    }

    public function rejectReferral($id, Request $request)
    {
        $referral = Refferel::findOrFail($id);

        if ($referral->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Refferel is not in pending status'
            ], 400);
        }

        $referral->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => Auth::id(),
            'notes' => $request->notes ?? 'Rejected by admin'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Refferel rejected successfully',
            'referral' => $referral
        ]);
    }

    public function userReferrals()
    {
        $user = Auth::user();

        $referrals = Refferel::with('referredUser')
            ->where('referrer_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'referrals' => $referrals
        ]);
    }
}