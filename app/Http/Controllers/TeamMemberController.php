<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Commission;
use App\Models\Refferel;
use App\Models\Senior_leader;
use App\Models\SeniorCouncilor;
use App\Models\SubCouncilor;
use App\Models\TeamLeader;
use App\Models\TeamMember;
use App\Models\Trainer;
use App\Models\User;
use App\Models\UserTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    public function index()
    {
        $members = TeamMember::with(['user', 'seniorLeader', 'trainer', 'teamLeader'])->get();
        return view('backend.content.team_members.index', compact('members'));
    }

    public function memberCommission()
    {
        $members = TeamMember::with(['user', 'seniorLeader', 'trainer', 'teamLeader'])->get();
        return view('backend.content.team_members.cindex', compact('members'));
    }

    public function create()
    {
        $seniorLeaders = Senior_leader::where('active', true)->get();
        $trainers = Trainer::where('active', true)->get();
        $teamLeaders = TeamLeader::where('active', true)->get();

        return view('backend.content.team_members.create', compact('seniorLeaders', 'trainers', 'teamLeaders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'senior_leader_id' => 'required|exists:senior_leaders,id',
            'trainer_id' => 'required|exists:trainers,id',
            'team_leader_id' => 'required|exists:team_leaders,id',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'join_date' => 'nullable|date',
            'skills' => 'nullable|string',
        ]);

        // Create user first
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'team_member',
        ]);

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('team_members', 'public');
        }

        // Process skills (comma-separated to array)
        $skills = $request->skills ? explode(',', $request->skills) : null;

        // Create team member profile
        TeamMember::create([
            'user_id' => $user->id,
            'senior_leader_id' => $request->senior_leader_id,
            'trainer_id' => $request->trainer_id,
            'team_leader_id' => $request->team_leader_id,
            'name' => $request->name,
            'position' => $request->position,
            'department' => $request->department,
            'bio' => $request->bio,
            'photo' => $photoPath,
            'email' => $request->email,
            'phone' => $request->phone,
            'join_date' => $request->join_date,
            'skills' => $skills,
            'active' => true,
        ]);

        return redirect()->route('team_members.index')->with('success', 'Team member created successfully.');
    }

    public function show(TeamMember $teamMember)
    {
        return view('backend.content.team_members.show', compact('teamMember'));
    }

    public function edit(TeamMember $teamMember)
    {
        $seniorLeaders = Senior_leader::where('active', true)->get();
        $trainers = Trainer::where('active', true)->get();
        $teamLeaders = TeamLeader::where('active', true)->get();

        return view('backend.content.team_members.edit', compact('teamMember', 'seniorLeaders', 'trainers', 'teamLeaders'));
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teamMember->user_id,
            'phone' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'senior_leader_id' => 'required|exists:senior_leaders,id',
            'trainer_id' => 'required|exists:trainers,id',
            'team_leader_id' => 'required|exists:team_leaders,id',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'join_date' => 'nullable|date',
            'skills' => 'nullable|string',
            'active' => 'boolean',
        ]);

        if ($request->has('active') && $request->active == 1) {
            $status = 'Active';
        } else {
            $status = 'Inactive';
        }

        // Update user
        $user = $teamMember->user;
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => $status,
        ]);

        // Handle photo upload
        $photoPath = $teamMember->photo;
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('team_members', 'public');
        }

        // Process skills (comma-separated to array)
        $skills = $request->skills ? explode(',', $request->skills) : null;

        // Update team member profile
        $teamMember->update([
            'senior_leader_id' => $request->senior_leader_id,
            'trainer_id' => $request->trainer_id,
            'team_leader_id' => $request->team_leader_id,
            'name' => $request->name,
            'position' => $request->position,
            'department' => $request->department,
            'bio' => $request->bio,
            'photo' => $photoPath,
            'email' => $request->email,
            'phone' => $request->phone,
            'join_date' => $request->join_date,
            'skills' => $skills,
            'active' => $request->active ?? $teamMember->active,
        ]);

        return redirect()->route('team_members.index')->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $teamMember)
    {
        $ifexists = Commission::where('team_member_id', $teamMember->id)->first();
        if ($ifexists) {
            return redirect()->route('team_members.index')->with('error', 'Cannot delete team member with existing commissions.');
        }


        if ($teamMember->photo && Storage::disk('public')->exists($teamMember->photo)) {
            Storage::disk('public')->delete($teamMember->photo);
        }

        // Delete user
        $teamMember->user->delete();

        // Delete team member profile
        $teamMember->delete();

        return redirect()->route('team_members.index')->with('success', 'Team member deleted successfully.');
    }
    public function generateToken($id)
    {
        $teamMember = TeamMember::findOrFail($id);
        if ($teamMember->token !== null) {
            return redirect()->route('team_members.index')->with('error', 'Token already exists for ' . $teamMember->name);
        }
        $token = bin2hex(random_bytes(16));

        // Store the token in the team member's record
        $teamMember->update(['token' => $token]);
        $refferel = $teamMember->refferels()->create([
            'user_id' => $teamMember->user_id,
            'team_member_id' => $teamMember->id,
            'referral_code' => $token,
            'status' => 'approved',
            'notes' => 'Token generated successfully',
            'approved_at' => now(),
        ]);

        return redirect()->route('team_members.index')->with('success', 'Token generated successfully for ' . $teamMember->name);
    }
    public function memberTokens()
    {
        $members = Refferel::with('member')->where('status', 'approved')->get();
        return view('backend.content.team_members.tokens', compact('members'));
    }


    public function getmemberCommission(Request $request, $id)
    {
        $teamMember = TeamMember::with(['user', 'seniorLeader', 'trainer', 'teamLeader'])->findOrFail($id);

        // Check if the team member has a referral
        if (!$teamMember->user->referrer) {
            return redirect()->route('member.commission')->with('error', 'No referrer found for this team member.');
        }
        $referrer = $teamMember->user->referrer;
        $referrerMember = TeamMember::where('user_id', $referrer->id)->first();
        if (!$referrerMember) {
            return redirect()->route('member.commission')->with('error', 'Referrer is not a team member.');
        }

        $commission = $teamMember->commission;

        return view('backend.content.team_members.getcommision', compact('teamMember', 'referrerMember', 'referrer', 'commission'));
    }


    public function memberCommissionList()
    {
        $membercommissions = Commission::with('teamMember.user')->get();
        return view('backend.content.team_members.commissionlist', compact('membercommissions'));
    }

    public function Commissiondistribute(Request $request, $id)
    {
        $request->validate([
            'senior_leader_amount' => 'required|numeric|min:0',
            'trainer_amount' => 'required|numeric|min:0',
            'team_leader_amount' => 'required|numeric|min:0',
        ]);
        try {
            DB::beginTransaction();
            $teamMember = TeamMember::findOrFail($id);
            $seniorCouncilor = SeniorCouncilor::where('active', '1')->get();
            $subCouncilor = SubCouncilor::where('active', '1')->get();
            if ($teamMember->commission) {
                return redirect()->route('member.commission')->with('error', 'Commission already distributed to this team member.');
            }

            $teamMember->update([
                'senior_leader_id' => $request->senior_leader_id,
                'trainer_id' => $request->trainer_id,
                'team_leader_id' => $request->team_leader_id,
            ]);

            $superadmin = Admin::role('superadmin')->first();
            if ($request->has('admin_amount')) {
                $superadmin->increment('balance', $request->admin_amount);
            }

            if ($request->admin_amount > 0) {
                UserTransaction::create([
                    'date'              => now(),
                    'debit'             => 0,
                    'credit'            => $request->admin_amount,
                    'transaction_id'    => uniqid('txn_'),
                    'status'            => 'success',
                    'naration'          => 'Commission to Owner: ' . $superadmin->name,
                    'user_id'           => Auth::id(),
                    'admin_id'          => $superadmin->id,
                ]);
            }


            if ($request->senior_councilor_amount > 0) {
                foreach ($seniorCouncilor as $senior) {
                    $senior->increment('balance', $request->senior_councilor_amount);
                    UserTransaction::create([
                        'date'              => now(),
                        'debit'             => 0,
                        'credit'            => $request->senior_councilor_amount,
                        'transaction_id'    => uniqid('txn_'),
                        'status'            => 'success',
                        'naration'          => 'Commission to Senior Councilor: ' . $senior->name,
                        'user_id'           => Auth::id(),
                        'senior_councilor_id'    => $senior->id,
                    ]);
                }
            }

            if ($request->sub_councilor_amount > 0) {
                foreach ($subCouncilor as $sub) {
                    $sub->increment('balance', $request->sub_councilor_amount);

                    UserTransaction::create([
                        'date'              => now(),
                        'debit'             => 0,
                        'credit'            => $request->sub_councilor_amount,
                        'transaction_id'    => uniqid('txn_'),
                        'status'            => 'success',
                        'naration'          => 'Commission to Sub Councilor: ' . $sub->name,
                        'user_id'           => Auth::id(),
                        'sub_councilor_id'    => $sub->id ?? null,
                    ]);
                }
            }

            Commission::create([
                'team_member_id' => $teamMember->id,
                'senior_leader_amount' => $request->senior_leader_amount,
                'trainer_amount' => $request->trainer_amount,
                'team_leader_amount' => $request->team_leader_amount,
                'refference_amount' => $request->refference,
                'admin_amount' => $request->admin_amount ?? 0,
                'senior_councilor_amount' => $request->senior_councilor_amount ?? 0,
                'sub_councilor_amount' => $request->sub_councilor_amount ?? 0,
            ]);


            $referrer = $teamMember->user->referrer;
            $member = TeamMember::where('user_id', $referrer->id)->first();

            // Distribute commission
            $referrer->increment('balance', $request->refference);
            $member->teamLeader->increment('balance', $request->team_leader_amount);
            $member->trainer->increment('balance', $request->trainer_amount);
            $member->seniorLeader->increment('balance', $request->senior_leader_amount);

            UserTransaction::create([
                'date'              => now(),
                'debit'             => 0,
                'credit'            => $request->refference,
                'transaction_id'    => uniqid('txn_'),
                'status'            => 'success',
                'naration'          => 'Referral commission to ' . $referrer->name,
                'user_id'           => Auth::id(),
                'refferel_id'      => $member->user_id,
                'team_member_id'    => $member->id,
            ]);

            UserTransaction::create([
                'date' => now(),
                'debit' => 0,
                'credit' => $request->senior_leader_amount,
                'transaction_id' => uniqid('txn_'),
                'status' => 'success',
                'naration' => 'Senior Leader commission',
                'user_id' => Auth::id(),
                'senior_leader_id' => $request->senior_leader_id,
            ]);


            UserTransaction::create([
                'date' => now(),
                'debit' => 0,
                'credit' => $request->trainer_amount,
                'transaction_id' => uniqid('txn_'),
                'status' => 'success',
                'naration' => 'Trainer commission',
                'user_id' => Auth::id(),
                'trainer_id' => $request->trainer_id,
            ]);


            UserTransaction::create([
                'date' => now(),
                'debit' => 0,
                'credit' => $request->team_leader_amount,
                'transaction_id' => uniqid('txn_'),
                'status' => 'success',
                'naration' => 'Team Leader commission',
                'user_id' => Auth::id(),
                'team_leader_id' => $request->team_leader_id,
            ]);
            DB::commit();


            return redirect()->route('member.commission')->with('success', 'Commission distributed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('member.commission')->with('error', 'Failed to distribute commission: ' . $e->getMessage());
        }
    }
}