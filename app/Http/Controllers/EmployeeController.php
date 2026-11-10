<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Employee;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Employee::all();
        $departements = Departement::pluck('name', 'id_departement');
        return view('master.employee.index', compact('data', 'departements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_employee' => 'required|unique:employees,id_employee',
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'departement_id' => 'required|exists:departements,id_departement',
        ]);

        Employee::create($request->all());

        Alert::success('Success', 'Employee created successfully.');
        return redirect()->route('employees.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:employees,email,' . $id . ',id_employee',
            'departement_id' => 'required|exists:departements,id_departement',
            'is_active' => 'required|boolean',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->only(['name', 'email', 'departement_id', 'is_active']));

        Alert::success('Success', 'Employee updated successfully.');
        return redirect()->route('employees.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        Alert::success('Success', 'Employee deleted successfully.');
        return redirect()->route('employees.index');
    }
}
