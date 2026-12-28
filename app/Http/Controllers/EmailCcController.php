<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailCcRequest;
use App\Models\EmailCc;
use App\Models\Employee;
use RealRashid\SweetAlert\Facades\Alert;

class EmailCcController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = EmailCc::with('employees.departement')->latest()->get();
        // Employee aktif yang belum ada di daftar CC
        $employees = Employee::active()
            ->whereNotIn('id_employee', EmailCc::select('employee_id'))
            ->with('departement')
            ->orderBy('name')
            ->get();
        return view('setting.email-cc.index', compact('data', 'employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Employee aktif yang belum ada di daftar CC
        $employees = Employee::active()
            ->whereNotIn('id_employee', EmailCc::select('employee_id'))
            ->with('departement')
            ->orderBy('name')
            ->get();

        return view('email_cc.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmailCcRequest $request)
    {
        EmailCc::create($request->validated());

        Alert::success('Success', 'CC recipient added.');

        return redirect()->route('email-cc.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmailCcRequest $request, EmailCc $emailCc)
    {
        $emailCc->update($request->validated());

        Alert::success('Success', 'CC recipient updated.');

        return redirect()->route('email-cc.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailCc $emailCc)
    {
        $emailCc->delete();

        Alert::success('Success', 'CC recipient removed.');

        return redirect()->route('email-cc.index');
    }
}
