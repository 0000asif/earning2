<?php

namespace App\Http\Controllers\Backend;

use DataTables;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::all();
        return view('backend.content.users.index', ['users' => $users]);
        $users = User::all();
        return view('backend.content.users.index', ['users' => $users]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'name'          => 'required',
            'email'         => 'required|email',
            'password'      => 'required|min:6',
            'phone'         => 'required|unique:users,phone',
            'referral_code' => 'nullable|string|exists:users,referral_code',
        ]);

        if ($request->referral_code) {
            $refferuser = User::where('referral_code', $request->referral_code)->first();
        }

        $otp = random_int(100000, 999999);
        $code = $otp;

        $existingCode = User::where('referral_code', $code)->first();
        if ($existingCode) {
            $code = $code . random_int(100, 999);
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->plain_password = $request->password;
        $user->phone = $request->phone;
        $user->referred_by = $refferuser->id ?? null;
        $user->referral_code = $code;
        $user->otp = $otp;
        $user->save();

        return redirect()->back()->with('message', 'User created successfully');
        return redirect()->back()->with('message', 'User created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.content.users.create');
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);

        $users = User::where('id', '!=', $id)
            ->where('status', 'Active')
            ->get();

        return view('backend.content.users.edit', compact('user', 'users'));
    }


    public function show($id)
    {
        $user = User::findOrFail($id);
        $balance = DB::table('user_transactions')
            ->where('user_id', $user->id)
            ->orWhere('referral_id', $user->id)
            ->select(DB::raw('SUM(debit) as debit, SUM(credit) as credit'))
            ->first();

        $balance = $balance->credit - $balance->debit;

        $members = User::where('referred_by', $user->id)->get();

        $selectStatements = UserTransaction::where('referral_id', $user->id)
            ->orWhere('user_id', $user->id)
            ->get();
        return view('backend.content.users.show', compact('user', 'balance', 'members', 'selectStatements'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'name'          => 'required',
            'email'         => 'required|email',
            'phone'         => 'required|unique:users,phone,' . $id,
            'referral_code' => 'nullable|string|exists:users,referral_code',
            'status'        => 'required|in:Active,Inactive',
        ]);


        $user = User::findOrfail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = Hash::make($request->password);
            $user->plain_password = $request->password;
        }
        $user->phone = $request->phone;
        $user->referred_by = $request->referred_by;
        $user->status = $request->status;
        $user->save();


        return redirect()->back()->with('message', 'User updated successfully');
        return redirect()->back()->with('message', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::where('id', $id)->first();
        if (is_null($user)) {
            return redirect()->back()->with('error', 'Something went wrong');
        } else {
            $user = User::where('id', $id)->first();
            if (is_null($user)) {
                return redirect()->back()->with('error', 'Something went wrong');
            } else {
                $user->delete();
                return redirect()->back()->with('message', 'User Deleted Successfully');
                return redirect()->back()->with('message', 'User Deleted Successfully');
            }
        }
    }


    public function referral_list()
    {
        $users = User::withCount('referrals')->with('referrer')->get();
        return view('backend.content.users.referral_list', compact('users'));
    }

    public function viewReferrals($id)
    {
        $user = User::with('referrals')->findOrFail($id);
        return view('backend.content.users.view', compact('user'));
    }

    public function lavel_member()
    {
        // Fetch users with referral counts
        $users = User::withCount('referrals')->get();

        // Group users by level
        $levels = [
            'Level 0' => $users->where('referrals_count', '<', 10),
            'Level 1' => $users->whereBetween('referrals_count', [10, 29]),
            'Level 2' => $users->whereBetween('referrals_count', [30, 49]),
            'Level 3' => $users->whereBetween('referrals_count', [50, 79]),
            'Level 4' => $users->whereBetween('referrals_count', [80, 99]),
            'Level 5' => $users->where('referrals_count', '>=', 100),
        ];

        return view('backend.content.lavel.index', compact('levels'));
    }

    public function view_lavel_members($level)
    {
        $users = User::withCount('referrals')->get();

        switch ($level) {
            case 5:
                $members = $users->where('referrals_count', '>=', 100);
                break;
            case 4:
                $members = $users->whereBetween('referrals_count', [80, 99]);
                break;
            case 3:
                $members = $users->whereBetween('referrals_count', [50, 79]);
                break;
            case 2:
                $members = $users->whereBetween('referrals_count', [30, 49]);
                break;
            case 1:
                $members = $users->whereBetween('referrals_count', [10, 29]);
                break;
            default:
                $members = $users->where('referrals_count', '<', 10);
                break;
        }

        return view('backend.content.lavel.view', compact('members', 'level'));
    }
}
