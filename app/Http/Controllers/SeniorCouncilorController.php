<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\SeniorCouncilor;
use App\Models\SubCouncilor;
use App\Models\UserTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SeniorCouncilorController extends Controller
{
    public function index()
    {
        // Logic to retrieve and display senior councilors
        $seniorCouncilors = SeniorCouncilor::all();
        return view('backend.content.senior_councilors.index', compact('seniorCouncilors'));
    }

    public function create()
    {
        // Logic to show form for creating a new senior councilor
        return view('backend.content.senior_councilors.create');
    }
    public function store(Request $request)
    {
        // Logic to store a new senior councilor
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:senior_councilors,email',
            'phone' => 'required|string|max:15',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_date' => 'required|date',
            'active' => 'boolean',
        ]);

        $data = $request->all();
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        } else {
            $data['photo'] = null;
        }
        $seniorCouncilor = SeniorCouncilor::create($data);
        $email = $request->email;
        $existmail = Admin::where('email', $email)->first();
        if ($existmail) {
            return redirect()->route('trainers.index')->with('error', 'Email already exists in Admin table. Please use a different email.');
        }
        $admin = new Admin();
        $admin->name = $request->input('name');
        $admin->email = $request->input('email');
        $admin->password = Hash::make($request->input('password'));
        $admin->phone = $request->input('phone');
        $admin->profile =  $data['photo'];
        $admin->senior_councilor_id = $seniorCouncilor->id;
        $admin->save();

        $admin->assignRole('senior_councilor');


        return redirect()->route('senior_councilors.index')->with('success', 'Senior Councilor created successfully.');
    }




    public function edit($id)
    {
        $councilor = SeniorCouncilor::findOrFail($id);
        return view('backend.content.senior_councilors.edit', compact('councilor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:senior_councilors,email,' . $id,
            'phone' => 'required|string|max:15',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_date' => 'required|date',
            'active' => 'boolean',
        ]);
        $councilor = SeniorCouncilor::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Optional: Delete old photo if exists
            if ($councilor->photo) {
                Storage::disk('public')->delete($councilor->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        } else {
            $data['photo'] = $councilor->photo;
        }

        $councilor->update($data);



        return redirect()->route('senior_councilors.index')->with('success', 'Senior Councilor updated successfully.');
    }

    public function destroy($id)
    {
        $ifexits = UserTransaction::where('senior_councilor_id', $id)->first();
        if ($ifexits) {
            return redirect()->route('senior_councilors.index')->with('error', 'Cannot delete Senior Councilor with existing user statements.');
        }
        $admin = Admin::where('senior_councilor_id', $id)->first();
        if ($admin) {
            $admin->delete();
        }
        $councilor = SeniorCouncilor::findOrFail($id);
        // Optional: Delete photo if exists
        if ($councilor->photo) {
            Storage::disk('public')->delete($councilor->photo);
        }
        $councilor->delete();
        return redirect()->route('senior_councilors.index')->with('success', 'Senior Councilor deleted successfully.');
    }
}
