<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\PurchasePackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('backend.content.package.index', compact('packages'));
    }

    public function create()
    {
        return view('backend.content.package.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric',
            'daily_profit' => 'required|numeric',
            'withdraw_amount' => 'required|numeric',
            'referral_bonus' => 'required|numeric',
            'task_limit' => 'required|integer',
            'status' => 'required',
        ]);

        $data = $request->all();
        Package::create($data);

        return redirect()->route('packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function edit(Package $package)
    {
        return view('backend.content.package.form', compact('package'));
    }
    public function update(Request $request, Package $package)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'base_price' => 'required|numeric',
            'daily_profit' => 'required|numeric',
            'withdraw_amount' => 'required|numeric',
            'referral_bonus' => 'required|numeric',
            'task_limit' => 'required|integer',
            'status' => 'required|in:active,inactive',
            'content' => 'nullable|string'
        ]);

        $package->update($request->all());

        return redirect()->route('packages.index')
            ->with('success', 'Package updated successfully.');
    }
    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('packages.index')
            ->with('success', 'Package deleted successfully.');
    }
}
