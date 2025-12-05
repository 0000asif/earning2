<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\UserTransaction;
use App\Models\WithdrawRequest;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $admins = Admin::get();
        $admins = Admin::get()->reject(function ($admin) {
            return $admin->hasRole('superadmin');
        });
        return view('backend.content.admins.index', ['admins' => $admins]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $admin = new Admin();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);
        $admin->phone = $request->phone;
        $admin->save();


        $admin->syncRoles(['admin']);

        return redirect()->back()->with('message', 'Admin created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('backend.content.admins.create');
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $roles = Role::where('guard_name', 'admin')->where('name', '!=', 'superadmin')->get();
        $admin = Admin::where('id', $id)->first();
        return view('backend.content.admins.edit', ['roles' => $roles, 'admin' => $admin]);
    }

    public function show($id)
    {
        //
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

        $admin = Admin::findOrfail($id);
        $admin->name = $request->name;
        $admin->email = $request->email;
        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }
        $admin->phone = $request->phone;
        $admin->status = $request->status;
        $admin->save();

        // Always assign "admin" role only
        $admin->syncRoles(['admin']);

        return redirect()->back()->with('message', 'Admin updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $admin = Admin::where('id', $id)->first();

        $withdraw = WithdrawRequest::where('admin_id', $id)->first();

        if ($withdraw) {
            return back()->with('error', 'Admin Have Withdraw Request');
        }

        if ($admin->id == auth()->user()->id) {
            return redirect()->back()->with('error', 'You cannot delete your own account');
        }
        if ($admin->hasRole('superadmin')) {
            return redirect()->back()->with('error', 'You cannot delete a super admin account');
        }
        if (is_null($admin)) {
            return redirect()->back()->with('error', 'Something went wrong');
        } else {
            $admin->delete();
            return redirect()->back()->with('message', 'ADmin Deleted Successfully');
        }
    }

    public function withdrawRequest()
    {
        $admin = Auth::guard('admin')->user();
        // dd($admin);
        $balance = 0;

        if ($admin) {
            $query = DB::table('user_transactions');

            if ($admin->hasrole('superadmin')) {
                $query->where('admin_id', $admin->id);
            } elseif ($admin->hasrole('team_leader')) {
                $query->where('team_leader_id', $admin->team_leader_id);
            } elseif ($admin->hasrole('senior_councilor')) {
                $query->where('senior_councilor_id', $admin->senior_councilor_id);
            } elseif ($admin->hasrole('sub_councilor')) {
                $query->where('sub_councilor_id', $admin->sub_councilor_id);
            } elseif ($admin->hasrole('trainer')) {
                $query->where('trainer_id', $admin->trainer_id);
            } elseif ($admin->hasrole('senior_leader')) {
                $query->where('senior_leader_id', $admin->senior_leader_id);
            } else {
                // Unknown role, no balance calculated
                $query = null;
            }
            if ($query) {
                $result = $query
                    ->select(DB::raw('SUM(debit) as total_debit, SUM(credit) as total_credit'))
                    ->first();
                // dd($result);
                $balance = ($result->total_credit ?? 0) - ($result->total_debit ?? 0);
            }
        }

        $status = WithdrawRequest::where('admin_id', $admin->id)->where('status', 0)->get();

        return view('admin.settings.withdraw', compact('admin', 'balance', 'status'));
    }


    public function selectBalance($id, $date = "")
    {
        // $reseller = Reseller::find($id);
        // return $reseller->balance;
        $admin = Auth::guard('admin')->user();
        // dd($admin);
        $balance = 0;

        if ($admin) {
            $query = DB::table('user_transactions');

            if ($admin->hasrole('superadmin')) {
                $query->where('admin_id', $admin->id);
            } elseif ($admin->hasrole('team_leader')) {
                $query->where('team_leader_id', $admin->team_leader_id);
            } elseif ($admin->hasrole('senior_councilor')) {
                $query->where('senior_councilor_id', $admin->senior_councilor_id);
            } elseif ($admin->hasrole('sub_councilor')) {
                $query->where('sub_councilor_id', $admin->sub_councilor_id);
            } elseif ($admin->hasrole('trainer')) {
                $query->where('trainer_id', $admin->trainer_id);
            } elseif ($admin->hasrole('senior_leader')) {
                $query->where('senior_leader_id', $admin->senior_leader_id);
            } else {
                // Unknown role, no balance calculated
                $query = null;
            }
            if ($date != "" && $date != null) {
                $query->where('date', '<', $date);
            }
            if ($query) {
                $result = $query
                    ->select(DB::raw('SUM(debit) as total_debit, SUM(credit) as total_credit'))
                    ->first();
                // dd($result);
                $balance = ($result->total_credit ?? 0) - ($result->total_debit ?? 0);
            }
        }

        return $balance;
    }
    public function selectStatement(Request $request)
    {
        // $fromdate       = $request->fromdate ?? date('Y-m-d');
        // $todate         = $request->todate ?? date('Y-m-d');
        //->whereBetween('date', [$fromdate, $todate])
        $admin = Auth::guard('admin')->user();
        // dd($admin);
        $balance = 0;

        if ($admin) {
            $query = UserTransaction::query();

            if ($admin->hasrole('superadmin')) {
                $query->where('admin_id', $admin->id);
            } elseif ($admin->hasrole('team_leader')) {
                $query->where('team_leader_id', $admin->team_leader_id);
            } elseif ($admin->hasrole('senior_councilor')) {
                $query->where('senior_councilor_id', $admin->senior_councilor_id);
            } elseif ($admin->hasrole('sub_councilor')) {
                $query->where('sub_councilor_id', $admin->sub_councilor_id);
            } elseif ($admin->hasrole('trainer')) {
                $query->where('trainer_id', $admin->trainer_id);
            } elseif ($admin->hasrole('senior_leader')) {
                $query->where('senior_leader_id', $admin->senior_leader_id);
            } else {
                // Unknown role, no balance calculated
                $query = null;
            }
        }

        if ($query) {
            $selectStatements = $query->get();
        } else {
            $selectStatements = collect(); // Empty collection if no valid query
        }

        return view('admin.settings.statement', compact('selectStatements'));
    }

    public function withdrawRequestlist($status = 0)
    {
        if (Auth::user()->hasRole('superadmin')) {
            $withdraws = WithdrawRequest::with('teamMember', 'user')->where('status', $status)->orderBy('id', 'DESC')->get();
            // dd($withdraws);
            return view('admin.reseller.withdrawlist', compact('withdraws', 'status'));
        } else {
            $withdraws = WithdrawRequest::with('teamMember', 'user')->where('status', $status)->where('refferel_id', Auth::user()->id)->orderBy('id', 'DESC')->get();
            // dd($withdraws);
            return view('webview.reseller.withdrawlist', compact('withdraws', 'status'));
        }
    }
    public function newWithdrawRequest()
    {

        return view('admin.reseller.newWithdrawRequest', compact('withdraws'));
    }
    public function storeWithdrawRequest(Request $request)
    {
        $request->validate([
            'amount' => 'required',
            'admin_id' => 'required',
            'request_date' => 'required',
        ]);
        // dd($request->all());
        $balance = $this->selectBalance($request->admin_id);
        if ($balance >= $request->amount) {
            $withdrawRequest = new WithdrawRequest();
            $withdrawRequest->request_date = $request->request_date;
            $withdrawRequest->admin_id = $request->admin_id;
            $withdrawRequest->payment_method = $request->payment_method;
            $withdrawRequest->account_number = $request->account_number;
            $withdrawRequest->amount = $request->amount;
            $withdrawRequest->status = 0;
            $withdrawRequest->remarks = $request->remarks;
            // $withdrawRequest->team_member_id = $request->team_member_id;
            // $withdrawRequest->user_id = Auth::user()->id;

            $withdrawRequest->save();
            if ($withdrawRequest) {
                return redirect()->back()->with('success', 'Withdraw Request Added successfully');
            } else {
                return redirect()->back()->with('failed', 'Error Occoured');
            }
        } else {
            return redirect()->back()->with('failed', 'Insufficient Balance');
        }
    }
    public function updateWithdrawRequestStatus(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'status' => 'required|integer',
            'amount' => ['required_if:status,1', 'numeric'],
            'transaction_id' => ['required_if:status,1', 'string'],
            'request_date' => ['required_if:status,1', 'date'],
        ]);

        $withdrawRequest = WithdrawRequest::findOrFail($request->id);
        if ($withdrawRequest) {

            $withdrawRequest->status = $request->status;
            $withdrawRequest->remarks = $request->remarks;


            if ($withdrawRequest->status == 1) {
                $balance = $this->selectBalance($withdrawRequest->admin_id);
                $admin = Admin::find($withdrawRequest->admin_id);

                if ($balance >= $request->amount) {
                    $withdrawRequest->save();
                    $statement = new UserTransaction();
                    $statement->date = $request->request_date;
                    if ($admin->hasrole('superadmin')) {
                        $statement->admin_id = $admin->id;
                    } elseif ($admin->hasrole('team_leader')) {
                        $statement->team_leader_id = $admin->team_leader_id;
                    } elseif ($admin->hasrole('senior_councilor')) {
                        $statement->senior_councilor_id = $admin->senior_councilor_id;
                    } elseif ($admin->hasrole('sub_councilor')) {
                        $statement->sub_councilor_id = $admin->sub_councilor_id;
                    } elseif ($admin->hasrole('trainer')) {
                        $statement->trainer_id = $admin->trainer_id;
                    } elseif ($admin->hasrole('senior_leader')) {
                        $statement->senior_leader_id = $admin->senior_leader_id;
                    } else {
                        // Unknown role, no balance calculated
                        $statement = null;
                    }
                    $statement->debit = $request->amount;
                    $statement->transaction_id = $request->transaction_id;
                    $statement->naration = $request->remarks;
                    $statement->status = 'Withdraw';
                    $statement->user_id = Auth::user()->id;
                    $statement->save();

                    $user = Admin::find($withdrawRequest->admin_id);
                    $user->balance -= $request->amount;
                    $user->save();
                } else {
                    return redirect()->back()->with('failed', 'Insufficient Balance');
                }
            }
            if ($withdrawRequest->status == 2) {
                $withdrawRequest->save();

                $statement = UserTransaction::where('date', $withdrawRequest->request_date)
                    ->where('debit', $withdrawRequest->amount)
                    ->where(function ($q) use ($withdrawRequest) {
                        $q->where('admin_id', $withdrawRequest->admin_id)
                            ->orWhere('team_leader_id', $withdrawRequest->admin_id)
                            ->orWhere('senior_councilor_id', $withdrawRequest->admin_id)
                            ->orWhere('sub_councilor_id', $withdrawRequest->admin_id)
                            ->orWhere('trainer_id', $withdrawRequest->admin_id)
                            ->orWhere('senior_leader_id', $withdrawRequest->admin_id);
                    })
                    ->first();

                if ($statement) {
                    $statement->delete(); // ✅ cleaner way
                }
            }


            return redirect()->back()->with('success', 'Status Updated Successfully');
        } else {
            return redirect()->back()->with('failed', 'Error Occoured');
        }
    }
}
