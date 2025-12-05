<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\User;
use App\Models\UserTransaction;
use Illuminate\Http\Request;

class BonusController extends Controller
{
    public function give()
    {
        $users = User::where('status', 'Active')->get();
        return view('backend.content.bonus.give', compact('users'));
    }

    public function given(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric'
        ]);
        $user = User::findOrFail($request->user_id);
        $user->balance += $request->amount;
        $user->save();

        $amount = $request->amount;

        if ($request->amount > 0) {
            UserTransaction::create([
                'user_id' => $user->id,
                'date' => now(),
                'debit' => 0,
                'credit' => $request->amount,
                'transaction_id' => uniqid('txn_'),
                'status' => 'success',
                'naration' => $request->narration ? $request->narration : 'Admin Sent Bonus',
            ]);

            $superadmin = Admin::role('superadmin')->first();
            $superadmin->decrement('balance', $amount);

            // create transaction record
            UserTransaction::create([
                // 'user_id' => $referrerUser->id,
                'date'              =>  now(),
                'credit'            =>  0,
                'debit'             =>  $amount,
                'transaction_id'    =>  uniqid('txn_'),
                'status'            => 'success',
                'naration'          => 'Give Bonus for user #' . $user->id,
                'admin_id'          => $superadmin->id,
                'type'              => 'bonus',
            ]);
        }

        return redirect()->back()->with('success', 'Bonus given successfully.');
    }

    public function cut()
    {
        $users = User::where('status', 'Active')->get();
        return view('backend.content.bonus.cut', compact('users'));
    }

    public function cutting(Request $request)
    {

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric'
        ]);
        $user = User::findOrFail($request->user_id);
        $user->balance -= $request->amount;
        $user->save();


        if ($request->amount > 0) {
            UserTransaction::create([
                'user_id' => $user->id,
                'date' => now(),
                'debit' => $request->amount,
                'credit' => 0,
                'transaction_id' => uniqid('txn_'),
                'status' => 'success',
                'naration' => $request->narration ? $request->narration : 'Admin Cut Balance',
            ]);
        }

        return redirect()->back()->with('success', 'Balance cut successfully.');
    }
}
