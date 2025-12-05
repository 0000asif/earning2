<?php

namespace App\Http\Controllers;

use App\Models\Information;
use App\Models\Policy;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $type = $request->query('type');
        $policy = Policy::where('type', $type)->first(); // Use first() instead of get()

        if (!$policy) {
            return redirect()->back()->with('error', 'Policy not found.');
        }

        return view("admin.policy.index", compact('policy'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Policy  $policy
     * @return \Illuminate\Http\Response
     */
    public function show(Policy $policy)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Policy  $policy
     * @return \Illuminate\Http\Response
     */
    public function edit(Policy $policy)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Policy  $policy
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Policy $policy)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|string',
        ]);

        $policy = Policy::where('type', $request->type)->first();

        if (!$policy) {
            return redirect()->back()->with('error', 'Policy not found.');
        }

        $policy->title = $request->title;
        $policy->content = $request->content;
        $policy->save();

        return redirect()->back()->with('success', 'Policy updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Policy  $policy
     * @return \Illuminate\Http\Response
     */
    public function destroy(Policy $policy)
    {
        //
    }

    public function view(Request $request)
    {
        $type = $request->query('type');
        $policy = Information::where('key', $type)->first();

        if ($type == 'privacy_policy') {
            $title = 'Privacy Policy';
        } else if ($type == 'terms_codition') {
            $title = 'Terms & Conditions';
        } else {
        }

        if (!$policy) {
            return redirect()->back()->with('error', 'Policy not found.');
        }

        return view("admin.policy.view", compact('policy', 'title'));
    }
}
