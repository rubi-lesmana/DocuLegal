<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = User::all();
        $departements = Departement::pluck('name', 'id_departement');
        return view('master.user.index', compact('data', 'departements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'departement_id' => 'required|exists:departements,id_departement',
        ]);

        $user = User::findOrFail($id);
        $user->update($request->all());

        Alert::success('Success', 'User updated successfully.');
        return redirect()->route('users.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        Alert::success('Success', 'User deleted successfully.');
        return redirect()->route('users.index');
    }
}
