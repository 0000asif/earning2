<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\PurchasePackage;
use App\Models\User;
use App\Models\UserTransaction;
use App\Models\WithdrawRequest;
use Illuminate\Http\Request;
use App\Models\Basicinfo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserTransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = UserTransaction::with(['refferel', 'teamMember', 'seniorLeader', 'trainer', 'teamLeader'])
            ->orderBy('date', 'desc')
            ->get();

        return view('backend.content.transactions.index', compact('transactions'));
    }

    public function withdrawRequest()
    {
        $user = Auth::user();
        $balance = DB::table('user_transactions')
            ->where('referral_id', $user->id)
            ->orWhere('user_id', $user->id)
            ->select(DB::raw('SUM(debit) as debit, SUM(credit) as credit'))
            ->first();

        $balance = ($balance->credit - $balance->debit);

        $status = WithdrawRequest::where('user_id', $user->id)->where('status', 0)->get();

        $packages = PurchasePackage::where('user_id', $user->id)
            ->where('is_active', 1)
            ->get();

        // Get the authenticated user
        return view('auth.withdraw', compact('user', 'balance', 'status', 'packages'));
    }

    public function selectBalance($id, $date = "")
    {
        // $reseller = Reseller::find($id);
        // return $reseller->balance;

        $balances = DB::table('user_transactions')
            ->where('user_id', $id)
            ->orWhere('referral_id', $id);
        if ($date != "" && $date != null) {
            $balances->where('date', '<', $date);
        }
        $balance = $balances->select(DB::raw('SUM(debit) as debit, SUM(credit) as credit'))
            ->first();
        return ($balance->credit - $balance->debit);
    }
    public function selectAdminBalance($id, $date = "")
    {
        // $reseller = Reseller::find($id);
        // return $reseller->balance;

        $balances = DB::table('user_transactions')
            ->where('admin_id', $id);
        if ($date != "" && $date != null) {
            $balances->where('date', '<', $date);
        }
        $balance = $balances->select(DB::raw('SUM(debit) as debit, SUM(credit) as credit'))
            ->first();
        return ($balance->credit - $balance->debit);
    }
    public function selectStatement(Request $request)
    {
        // $fromdate       = $request->fromdate ?? date('Y-m-d');
        // $todate         = $request->todate ?? date('Y-m-d');
        //->whereBetween('date', [$fromdate, $todate])
        $reseller_id = $request->user_id ?? Auth::user()->id;

        $selectStatements = UserTransaction::where('referral_id', $reseller_id)
            ->orWhere('user_id', $reseller_id)
            ->get();
        // $balance = $this->selectBalance($reseller_id, date('Y-m-d'));



        return view('auth.statement', compact('selectStatements'));
    }

    public function withdrawRequestlist($status = 0)
    {
        if (Auth::user()->hasRole('superadmin')) {
            $withdraws = WithdrawRequest::with('user')->where('status', $status)->orderBy('id', 'DESC')->get();
            // dd($withdraws);
            return view('admin.reseller.withdrawlist', compact('withdraws', 'status'));
        } else {
            $withdraws = WithdrawRequest::with('user')->where('status', $status)->where('user_id', Auth::user()->id)->orderBy('id', 'DESC')->get();
            // dd($withdraws);
            return view('webview.reseller.withdrawlist', compact('withdraws', 'status'));
        }
    }

    public function memberwithdrawRequestlist($status = 0)
    {
        $withdraws = WithdrawRequest::with('user')->where('status', $status)->where('user_id', '!=', null)->orderBy('id', 'DESC')->get();
        // dd($withdraws);
        return view('admin.reseller.withdrawlist', compact('withdraws', 'status'));
    }

    public function allwithdrawRequestlist()
    {
        $withdraws = WithdrawRequest::with('user')->where('user_id', '!=', null)->orderBy('id', 'DESC')->get();
        // dd($withdraws);
        return view('admin.reseller.allwithdrawlist', compact('withdraws'));
    }

    public function adminwithdrawRequestlist($status = 0)
    {
        $withdraws = WithdrawRequest::with('admin')->where('status', $status)->where('admin_id', '!=', null)->orderBy('id', 'DESC')->get();
        // dd($withdraws);
        return view('admin.reseller.adminwithdrawlist', compact('withdraws', 'status'));
    }
    public function newWithdrawRequest()
    {

        return view('admin.reseller.newWithdrawRequest', compact('withdraws'));
    }
    public function storeWithdrawRequest(Request $request)
    {
        $request->validate([
            'amount' => 'required',
            'user_id' => 'required',
            'request_date' => 'required',
            'package_id' => 'required',
        ]);
        $package = PurchasePackage::where('user_id', $request->user_id)
            ->where('id', $request->package_id)
            ->where('is_active', 1)
            ->first();

        if (!$package) {
            return redirect()->back()->with('failed', 'Invalid Package Selection.');
        }

        $balance = $this->selectBalance($request->user_id);

        if ($balance <= $package->package->withdraw_amount) {
            return redirect()->back()->with('failed', 'Insufficient Balance,First complete the task to enable withdraw.');
        }

        if ($balance >= $request->amount) {
            $withdrawRequest = new WithdrawRequest();
            $withdrawRequest->request_date = $request->request_date;
            $withdrawRequest->user_id = $request->user_id;
            $withdrawRequest->payment_method = $request->payment_method;
            $withdrawRequest->account_number = $request->account_number;
            $withdrawRequest->amount = $request->amount;
            $withdrawRequest->status = 0;
            $withdrawRequest->remarks = $request->remarks;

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

        try {
            DB::beginTransaction();

            $superadmin = Admin::role('superadmin')->first();
            $withdrawRequest = WithdrawRequest::findOrFail($request->id);

            $withdrawRequest->status = $request->status;
            $withdrawRequest->remarks = $request->remarks;

            // ----------------------------------------------------
            // PROCESS APPROVED WITHDRAW REQUEST
            // ----------------------------------------------------
            if ($withdrawRequest->status == 1) {

                $user = $withdrawRequest->user;
                $referrer = $user->referrer()->first();  // FIXED: Must use ->first()

                $balance = $this->selectBalance($user->id);
                $adminBalance = $this->selectAdminBalance($superadmin->id);

                if ($adminBalance < $request->amount) {
                    return redirect()->back()->with('failed', 'Company Fund Has Insufficient Balance');
                }

                if ($balance < $request->amount) {
                    return redirect()->back()->with('failed', 'User Account Has Insufficient Balance');
                }

                $amount = $request->amount;

                // Load percentage from basic info
                $webinfo = Basicinfo::first();
                $rate = $webinfo->usd_rate;     // Example: 10 = 10%
                $refPercent = $rate / 100;      // Convert to decimal

                $referrerAmount = $amount * $refPercent;
                $userAmount = $amount - $referrerAmount;

                // 1. Save status
                $withdrawRequest->save();

                // 2. User transaction (full debit)
                UserTransaction::create([
                    'date' => $request->request_date,
                    'user_id' => $user->id,
                    'debit' => $amount,
                    'transaction_id' => $request->transaction_id,
                    'naration' => $request->remarks,
                    'status' => 'Withdraw',
                ]);

                // 3. Deduct user balance (full amount)
                $user->balance -= $amount;
                $user->save();

                // 4. Referrer bonus
                if ($referrer) {

                    // lock referrer row
                    $refUser = User::where('id', $referrer->id)->lockForUpdate()->first();

                    // ADD referral bonus
                    $refUser->balance = bcadd($refUser->balance, $referrerAmount, 2);
                    $refUser->save();

                    // Referral transaction
                    UserTransaction::create([
                        'user_id' => $refUser->id,
                        'date' => now(),
                        'credit' => $referrerAmount,
                        'transaction_id' => uniqid('txn_'),
                        'status' => 'success',
                        'naration' => 'Referral ' . $rate . '% bonus from user #' . $user->name,
                        'referral_id' => $refUser->id,
                    ]);
                }

                // 5. Deduct superadmin balance
                $superadmin->decrement('balance', $amount);

                // 6. Admin transaction log
                UserTransaction::create([
                    'date' => $request->request_date,
                    'admin_id' => $superadmin->id,
                    'debit' => $amount,
                    'transaction_id' => $request->transaction_id,
                    'naration' => 'Withdraw for User ID #' . $withdrawRequest->user->uid,
                    'status' => 'Withdraw',
                ]);
            }

            // ----------------------------------------------------
            // CANCELED REQUEST (status = 2)
            // ----------------------------------------------------
            if ($withdrawRequest->status == 2) {

                $withdrawRequest->save();

                $statement = UserTransaction::where('date', $withdrawRequest->request_date)
                    ->where('debit', $withdrawRequest->amount)
                    ->where('user_id', $withdrawRequest->user_id)->first();

                if ($statement) {
                    $statement->delete();
                }

                $adminStatement = UserTransaction::where('date', $withdrawRequest->request_date)
                    ->where('debit', $withdrawRequest->amount)
                    ->where('admin_id', $superadmin->id)->first();

                if ($adminStatement) {
                    $adminStatement->delete();
                }
            }

            DB::commit();

            return redirect()->back()->with('success', 'Status Updated Successfully');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()->with('failed', 'Error Occurred: ' . $e->getMessage());
        }
    }

    // public function updateWithdrawRequestStatus(Request $request)
    // {
    //     $request->validate([
    //         'id' => 'required',
    //         'status' => 'required|integer',
    //         'amount' => ['required_if:status,1', 'numeric'],
    //         'transaction_id' => ['required_if:status,1', 'string'],
    //         'request_date' => ['required_if:status,1', 'date'],
    //     ]);

    //     $superadmin = Admin::role('superadmin')->first();
    //     $withdrawRequest = WithdrawRequest::findOrFail($request->id);
    //     if ($withdrawRequest) {

    //         $withdrawRequest->status = $request->status;
    //         $withdrawRequest->remarks = $request->remarks;


    //         if ($withdrawRequest->status == 1) {


    //             $balance = $this->selectBalance($withdrawRequest->user_id);
    //             $adminBalance = $this->selectAdminBalance($superadmin->id);

    //             if ($adminBalance >= $request->amount) {

    //                 if ($balance >= $request->amount) {
    //                     $withdrawRequest->save();
    //                     $statement = new UserTransaction();
    //                     $statement->date = $request->request_date;
    //                     $statement->user_id = $withdrawRequest->user_id;
    //                     $statement->debit = $request->amount;
    //                     $statement->transaction_id = $request->transaction_id;
    //                     $statement->naration = $request->remarks;
    //                     $statement->status = 'Withdraw';
    //                     $statement->save();

    //                     $user = User::find($withdrawRequest->user_id);
    //                     $user->balance -= $request->amount;
    //                     $user->save();
    //                 } else {
    //                     return redirect()->back()->with('failed', 'User Account Has Insufficient Balance');
    //                 }

    //                 $superadmin->decrement('balance', $request->amount);


    //                 $statement = new UserTransaction();
    //                 $statement->date = $request->request_date;
    //                 $statement->admin_id = $superadmin->id;
    //                 $statement->debit = $request->amount;
    //                 $statement->transaction_id = $request->transaction_id;
    //                 $statement->naration = 'Withdraw for User ID #' . $withdrawRequest->user->uid;
    //                 $statement->status = 'Withdraw';
    //                 $statement->save();
    //             } else {
    //                 return redirect()->back()->with('failed', 'Company Fund have Insufficient Balance');
    //             }
    //         }
    //         if ($withdrawRequest->status == 2) {
    //             $withdrawRequest->save();
    //             $statement = UserTransaction::where('date', $withdrawRequest->request_date)
    //                 ->where('debit', $withdrawRequest->amount)->where('user_id', $withdrawRequest->user_id)->first();
    //             if ($statement) {
    //                 $delete = UserTransaction::where('id', $statement->id)->delete();
    //             }

    //             $adminStatement = UserTransaction::where('date', $withdrawRequest->request_date)
    //                 ->where('debit', $withdrawRequest->amount)->where('admin_id', $superadmin->id)->first();

    //             if ($adminStatement) {
    //                 $deleteAdmin = UserTransaction::where('id', $adminStatement->id)->delete();
    //             }
    //         }

    //         return redirect()->back()->with('success', 'Status Updated Successfully');
    //     } else {
    //         return redirect()->back()->with('failed', 'Error Occoured');
    //     }
    // }
}
