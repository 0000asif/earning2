<?php

namespace App\Http\Controllers;

use App\Models\Bannar;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BannarController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bannars = Bannar::with('user')->get();
        return view("backend.content.bannar.index", compact("bannars"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users = User::all();
        return view("backend.content.bannar.form", compact("users"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'content' => 'nullable|string',
            'status' => 'nullable|boolean',
            'all_user'      => 'nullable|boolean',
        ]);


        $item = new Bannar();
        $item->user_id = $validated['user_id'];
        $item->content = $validated['content'] ?? null;
        $item->status = $request->has('status') ? 1 : 0;
        $item->all_user = $request->has('all_user') ? 1 : 0;
        $item->save();

        return redirect()->route('admin.bannar.index')->with('success', 'Notice created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bannar  $bannar
     * @return \Illuminate\Http\Response
     */
    public function show(Bannar $bannar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Bannar  $bannar
     * @return \Illuminate\Http\Response
     */
    public function edit(String $id)
    {
        $bannar = Bannar::find($id);
        $users = User::all();
        return view("backend.content.bannar.form", compact("bannar", 'users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Bannar  $bannar
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'content' => 'nullable|string',
            'status' => 'nullable|boolean',
            'all_user'      => 'nullable|boolean',
        ]);


        $item = Bannar::findOrFail($id);
        $item->user_id = $validated['user_id'];
        $item->content = $validated['content'] ?? null;
        $item->status = $request->has('status') ? 1 : 0;
        $item->all_user = $request->has('all_user') ? 1 : 0;
        $item->save();

        return redirect()->route('admin.bannar.index')->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Bannar  $bannar
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bannar = Bannar::findOrFail($id);


        $bannar->delete();

        return redirect()->route('admin.bannar.index')->with('success', 'Ad deleted successfully!');
    }
}
