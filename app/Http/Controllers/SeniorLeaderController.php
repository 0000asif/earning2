<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Senior_leader;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SeniorLeaderController extends Controller
{
    public function index()
    {
        $leaders = Senior_leader::with('user')->get();
        return view('backend.content.senior_leaders.index', compact('leaders'));
    }

    public function create()
    {
        return view('backend.content.senior_leaders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'password' => 'required|min:8|confirmed',
                'phone' => 'nullable|string|max:20',
                'position' => 'required|string|max:255',
                'bio' => 'nullable|string',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'department' => 'nullable|string|max:255',
                'start_date' => 'nullable|date',
            ]);

            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('senior_leaders', 'public');
            }

            // Create senior leader profile
            $leader = Senior_leader::create([
                // 'user_id' => $user->id,
                'name' => $request->name,
                'position' => $request->position,
                'bio' => $request->bio,
                'photo' => $photoPath,
                'email' => $request->email,
                'phone' => $request->phone,
                'department' => $request->department,
                'start_date' => $request->start_date,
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
                'senior_leader_id' => $leader->id,
            ]);
            // Assign "senior_leader" role
            $admin->assignRole('senior_leader');
            DB::commit();

            return redirect()->route('senior_leaders.index')->with('success', 'Senior leader created successfully.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'An error occurred while creating the senior leader: ' . $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Senior_leader $seniorLeader)
    {
        return view('backend.content.senior_leaders.show', compact('seniorLeader'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Senior_leader $seniorLeader)
    {
        return view('backend.content.senior_leaders.edit', compact('seniorLeader'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Senior_leader $seniorLeader)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'department' => 'nullable|string|max:255',
            'start_date' => 'nullable|date',
            'active' => 'boolean',
        ]);




        // Handle photo upload
        $photoPath = $seniorLeader->photo;
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('senior_leaders', 'public');
        }

        // Update senior leader profile
        $seniorLeader->update([
            'name' => $request->name,
            'position' => $request->position,
            'bio' => $request->bio,
            'photo' => $photoPath,
            'email' => $request->email,
            'phone' => $request->phone,
            'department' => $request->department,
            'start_date' => $request->start_date,
            'active' => $request->active ?? $seniorLeader->active,
        ]);

        return redirect()->route('senior_leaders.index')->with('success', 'Senior leader updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Senior_leader $seniorLeader)
    {
        $ifexists = Trainer::where('senior_leader_id', $seniorLeader->id)->first();
        if ($ifexists) {
            return redirect()->route('senior_leaders.index')->with('error', 'Cannot delete senior leader with assigned trainers. Please reassign or remove trainers first.');
        }
        // $admin = Admin::where('senior_leader_id', $seniorLeader->id)->first();
        // if ($admin) {
        //     return redirect()->route('senior_leaders.index')->with('error', 'Cannot delete senior leader with existing admin account. Please remove the admin account first.');
        // }

        // Delete photo if exists
        if ($seniorLeader->photo && Storage::disk('public')->exists($seniorLeader->photo)) {
            Storage::disk('public')->delete($seniorLeader->photo);
        }

        // Delete senior leader profile
        $seniorLeader->delete();

        return redirect()->route('senior_leaders.index')->with('success', 'Senior leader deleted successfully.');
    }
}