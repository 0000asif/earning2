<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Senior_leader;
use App\Models\TeamLeader;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TrainerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trainers = Trainer::with('user', 'leader')->get();
        return view('backend.content.trainers.index', compact('trainers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $leaders = Senior_leader::all();
        return view('backend.content.trainers.create', compact('leaders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'senior_leader_id' => 'required|exists:senior_leaders,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'certification' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'skills' => 'nullable|string',
        ]);





        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('trainers', 'public');
        }

        // Process skills (comma-separated to array)
        $skills = $request->skills ? explode(',', $request->skills) : null;

        // Create trainer profile
        $trainer = Trainer::create([
            // 'user_id' => $user->id,
            'senior_leader_id' => $request->senior_leader_id,
            'name' => $request->name,
            'specialization' => $request->specialization,
            'bio' => $request->bio,
            'photo' => $photoPath,
            'email' => $request->email,
            'phone' => $request->phone,
            'certification' => $request->certification,
            'experience_years' => $request->experience_years ?? 0,
            'skills' => $skills,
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
            'trainer_id' => $trainer->id,
        ]);
        // Assign "trainer" role
        $admin->assignRole('trainer');
        return redirect()->route('trainers.index')->with('success', 'Trainer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Trainer $trainer)
    {
        return view('backend.content.trainers.show', compact('trainer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trainer $trainer)
    {
        $leaders = Senior_leader::all();
        return view('backend.content.trainers.edit', compact('trainer', 'leaders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trainer $trainer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'certification' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'skills' => 'nullable|string',
            'active' => 'boolean',
        ]);


        // Handle photo upload
        $photoPath = $trainer->photo;
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('trainers', 'public');
        }

        // Process skills (comma-separated to array)
        $skills = $request->skills ? explode(',', $request->skills) : null;

        // Update trainer profile
        $trainer->update([
            'name' => $request->name,
            'specialization' => $request->specialization,
            'bio' => $request->bio,
            'photo' => $photoPath,
            'email' => $request->email,
            'phone' => $request->phone,
            'certification' => $request->certification,
            'experience_years' => $request->experience_years ?? $trainer->experience_years,
            'skills' => $skills,
            'active' => $request->active ?? $trainer->active,
        ]);

        return redirect()->route('trainers.index')->with('success', 'Trainer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trainer $trainer)
    {
        $ifexists = TeamLeader::where('trainer_id', $trainer->id)->first();
        if ($ifexists) {
            return redirect()->route('trainers.index')->with('error', 'Cannot delete trainer with assigned team leaders. Please reassign or remove team leaders first.');
        }

        // Delete photo if exists
        if ($trainer->photo && Storage::disk('public')->exists($trainer->photo)) {
            Storage::disk('public')->delete($trainer->photo);
        }


        // Delete trainer profile
        $trainer->delete();

        return redirect()->route('trainers.index')->with('success', 'Trainer deleted successfully.');
    }

    public function getBySeniorLeader($seniorLeaderId)
    {
        $trainers = Trainer::where('senior_leader_id', $seniorLeaderId)->get(['id', 'name', 'phone', 'email', 'specialization']);
        return response()->json($trainers);
    }
}
