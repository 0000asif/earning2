<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Senior_leader;
use App\Models\TeamLeader;
use App\Models\TeamMember;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TeamLeaderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teamLeaders = TeamLeader::with('user', 'leader', 'trainer')->get();
        return view('backend.content.team_leaders.index', compact('teamLeaders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $seniorLeaders = Senior_leader::all();
        $trainers = Trainer::all();
        return view('backend.content.team_leaders.create', compact('seniorLeaders', 'trainers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'senior_leader_id' => 'required|exists:senior_leaders,id',
            'trainer_id' => 'required|exists:trainers,id',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_date' => 'nullable|date',
            'team_size' => 'nullable|integer|min:0',
            'responsibilities' => 'nullable|string',
        ]);



        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('team_leaders', 'public');
        }

        // Process responsibilities (comma-separated to array)
        $responsibilities = $request->responsibilities ?
            array_map('trim', explode(',', $request->responsibilities)) : null;

        // Create team leader profile
        $teamLeader = TeamLeader::create([
            // 'user_id' => $user->id,
            'senior_leader_id' => $request->senior_leader_id,
            'trainer_id' => $request->trainer_id,
            'name' => $request->name,
            'position' => $request->position,
            'department' => $request->department,
            'bio' => $request->bio,
            'photo' => $photoPath,
            'email' => $request->email,
            'phone' => $request->phone,
            'start_date' => $request->start_date,
            'team_size' => $request->team_size ?? 0,
            'responsibilities' => $responsibilities,
            'active' => true,
        ]);
        $email = $request->email;
        $existmail = Admin::where('email', $email)->first();
        if ($existmail) {
            return redirect()->route('trainers.index')->with('error', 'Email already exists in Admin table. Please use a different email.');
        }
        // Create user first
        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'team_leader_id' => $teamLeader->id,
        ]);
        // Assign "team_leader" role
        $admin->assignRole('team_leader');

        return redirect()->route('team_leaders.index')->with('success', 'Team leader created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TeamLeader $teamLeader)
    {
        return view('backend.team_leaders.show', compact('teamLeader'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TeamLeader $teamLeader)
    {
        $seniorLeaders = Senior_leader::all();
        $trainers = Trainer::all();
        return view('backend.content.team_leaders.edit', compact('teamLeader', 'seniorLeaders', 'trainers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TeamLeader $teamLeader)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_date' => 'nullable|date',
            'team_size' => 'nullable|integer|min:0',
            'responsibilities' => 'nullable|string',
            'active' => 'boolean',
        ]);


        // Handle photo upload
        $photoPath = $teamLeader->photo;
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('team_leaders', 'public');
        }

        // Process responsibilities (comma-separated to array)
        $responsibilities = $request->responsibilities ?
            array_map('trim', explode(',', $request->responsibilities)) : null;

        // Update team leader profile
        $teamLeader->update([
            'name' => $request->name,
            'position' => $request->position,
            'department' => $request->department,
            'bio' => $request->bio,
            'photo' => $photoPath,
            'email' => $request->email,
            'phone' => $request->phone,
            'start_date' => $request->start_date,
            'team_size' => $request->team_size ?? $teamLeader->team_size,
            'responsibilities' => $responsibilities,
            'active' => $request->active ?? $teamLeader->active,
        ]);

        return redirect()->route('team_leaders.index')->with('success', 'Team leader updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TeamLeader $teamLeader)
    {
        $ifexists = TeamMember::where('team_leader_id', $teamLeader->id)->first();
        if ($ifexists) {
            return redirect()->route('team_leaders.index')->with('error', 'Cannot delete team leader with assigned team members. Please reassign or remove team members first.');
        }

        // Delete photo if exists
        if ($teamLeader->photo && Storage::disk('public')->exists($teamLeader->photo)) {
            Storage::disk('public')->delete($teamLeader->photo);
        }


        // Delete team leader profile
        $teamLeader->delete();

        return redirect()->route('team_leaders.index')->with('success', 'Team leader deleted successfully.');
    }
    public function getByTrainer($trainerId)
    {
        $teamLeaders = TeamLeader::where('trainer_id', $trainerId)
            ->get(['id', 'name', 'department']);
        return response()->json($teamLeaders);
    }
}
