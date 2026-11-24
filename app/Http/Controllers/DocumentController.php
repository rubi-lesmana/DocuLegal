<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Models\Departement;
use App\Models\Document;
use App\Services\DocumentService;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data = Document::with('departement', 'addedBy', 'histories')->get();
        $data = Document::with('departement', 'addedBy', 'histories')
            ->visibleTo(Auth::user())
            ->get();
        return view('document.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departements = Departement::pluck('name', 'id_departement');
        return view('document.create', compact('departements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DocumentRequest $request, DocumentService $documentService)
    {
        $validatedData = $request->validated();
        $userId = auth()->id();

        $document = $documentService->store($validatedData, $userId);

        Alert::success('Success', 'Document created successfully.');

        return redirect()->route('documents.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $document = Document::with('histories', 'departement', 'addedBy')->findOrFail($id);
        return view('document.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $document = Document::with('histories')->findOrFail($id);
        $departements = Departement::pluck('name', 'id_departement');

        return view('document.update', compact('document', 'departements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DocumentRequest $request, string $id, DocumentService $documentService)
    {
        $document = Document::findOrFail($id);

        $documentService->update($document, $request->validated(), auth()->id());

        Alert::success('Success', 'Document updated successfully.');

        return redirect()->route('documents.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
