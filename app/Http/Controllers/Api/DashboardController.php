<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::get();

        return response()->json([
            'data' => $users,

        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $users = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        return response()->json([
            'data' => $users,

        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $user = User::where('id',$id)->first();

          return response()->json([
            'data' => $user,

        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $user = User::find($id);

        if($request->has('password')) {
            $request->password = Hash::make($request->password) ;
        }

         $user->update($request->all());

        return response()->json([
            'data' => $user,

        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $user = User::find($id);

          $user->delete();

          return response()->json([
            'message' => "user deleted succesfully",

        ]);
    }
}
