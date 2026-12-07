<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class PublisherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Publisher::all();

        // Generate a new publisher ID for the form
        $nextId = Publisher::generateId();
        return view('master.publisher.index', compact('data', 'nextId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'is_active' => 'required|boolean',
        ]);

        DB::transaction(function () use ($validated) {
            // Generate ulang saat simpan supaya tidak bentrok
            $validated['id_publisher'] = Publisher::generateId();
            Publisher::create($validated);
        });

        Alert::success('Success', 'Publisher created successfully.');
        return redirect()->route('publishers.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'is_active' => 'required|boolean',
        ]);

        $publisher = Publisher::findOrFail($id);
        $publisher->update($validated);

        Alert::success('Success', 'Publisher updated successfully.');
        return redirect()->route('publishers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $publisher = Publisher::findOrFail($id);
        $publisher->delete();

        Alert::success('Success', 'Publisher deleted successfully.');
        return redirect()->route('publishers.index');
    }
}
