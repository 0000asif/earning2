<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\SubCouncilor;
use App\Models\UserTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SubCouncilorController extends Controller
{

    public function index()
    {
        // Logic to retrieve and display sub councilors
        $subCouncilors = SubCouncilor::all();
        return view('backend.content.sub_councilors.index', compact('subCouncilors'));
    }
    public function create()
    {
        // Logic to show form for creating a new sub councilor
        return view('backend.content.sub_councilors.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:sub_councilors,email',
            'phone' => 'required|string|max:15',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_date' => 'required|date',
            'password' => 'required|confirmed|min:6',
        ]);

        $data = $request->except('password_confirmation');
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photo', 'public');
        } else {
            $data['photo'] = null;
        }
        $subCouncilor = SubCouncilor::create($data);
        $email = $request->email;
        $existmail = Admin::where('email', $email)->first();
        if ($existmail) {
            return redirect()->route('trainers.index')->with('error', 'Email already exists in Admin table. Please use a different email.');
        }

        $admin = new Admin();
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->password = Hash::make($request->password);
        $admin->phone = $request->phone;
        $admin->profile = $data['photo'] ?? null;
        $admin->sub_councilor_id = $subCouncilor->id;
        $admin->save();

        $admin->assignRole('sub_councilor');

        return redirect()->route('sub_councilors.index')->with('success', 'Sub-Councilor created successfully.');
    }
    public function edit($id)
    {
        $subCouncilor = SubCouncilor::findOrFail($id);
        return view('backend.content.sub_councilors.edit', compact('subCouncilor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:sub_councilors,email,' . $id,
            'phone' => 'required|string|max:15',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_date' => 'required|date',
            'password' => 'nullable|confirmed|min:6',
        ]);

        $subCouncilor = SubCouncilor::findOrFail($id);
        $data = $request->except(['password', 'password_confirmation']);


        if ($request->hasFile('photo')) {
            // Optional: Delete old photo if exists
            if ($subCouncilor->photo) {
                Storage::disk('public')->delete($subCouncilor->photo);
            }
            $data['photo'] = $request->file('photo')->store('photo', 'public');
        } else {
            $data['photo'] = $subCouncilor->photo;
        }


        $subCouncilor->update($data);


        return redirect()->route('sub_councilors.index')->with('success', 'Sub-Councilor updated successfully.');
    }

    public function destroy($id)
    {
        $ifexits = UserTransaction::where('sub_councilor_id', $id)->first();
        if ($ifexits) {
            return redirect()->route('sub_councilors.index')->with('error', 'Cannot delete Sub-Councilor with existing transactions.');
        }
        $admin = Admin::where('sub_councilor_id', $id)->first();
        if ($admin) {
            $admin->delete();
        }
        $subCouncilor = SubCouncilor::findOrFail($id);
        // Optional: Delete associated photo if exists
        if ($subCouncilor->photo) {
            Storage::disk('public')->delete($subCouncilor->photo);
        }
        $subCouncilor->delete();
        return redirect()->route('sub_councilors.index')->with('success', 'Sub-Councilor deleted successfully.');
    }
}
