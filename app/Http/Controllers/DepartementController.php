<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class DepartementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Departement::withCount('employees')->get();
        return view('master.departement.index', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_departement' => 'required|unique:departements,id_departement',
            'name' => 'required',
        ]);

        Departement::create($request->all());

        Alert::success('Success', 'Departement created successfully.');
        return redirect()->route('departements.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $departement = Departement::findOrFail($id);
        $departement->update($request->all());

        Alert::success('Success', 'Departement updated successfully.');
        return redirect()->route('departements.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $departement = Departement::findOrFail($id);
        if ($departement->employees()->exists()) {
            Alert::error('Failed', 'Departement cannot be deleted because it is still used by employees.');
            return redirect()->route('departements.index');
        }
        $departement->delete();

        Alert::success('Success', 'Departement deleted successfully.');
        return redirect()->route('departements.index');
    }
}
