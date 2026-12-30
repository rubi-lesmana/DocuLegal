<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Models\Departement;
use App\Models\Document;
use App\Models\Publisher;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $departementId = $request->query('departement');

        $data = Document::with([
                'departement', 'addedBy', 'reminders',
                'currentPeriod.publisher',
            ])
            ->visibleTo(Auth::user())
            ->when($departementId, fn ($q) => $q->whereHas(
                'departement',
                fn ($d) => $d->whereKey($departementId)
            ))
            ->orderBy('name')
            ->get();

        $departements = Departement::orderBy('name')->get();

        return view('document.index', compact('data', 'departements', 'departementId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departements = Departement::pluck('name', 'id_departement');
        $publishers = Publisher::where('is_active', true)->orderBy('name')->get();

        // Terisi kembali jika validasi gagal, selain itu null
        $selectedPublisher = $publishers->firstWhere('id_publisher', old('publisher_id'));
        return view('document.create', compact('departements', 'publishers', 'selectedPublisher'));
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
        $document = Document::with([
            'departement', 'addedBy', 'reminders',
            'currentPeriod.publisher', 'currentPeriod.attachments',
            'periods' => fn ($q) => $q->with('publisher')->orderByDesc('issue_date'),
        ])->findOrFail($id);

        $attachments = $document->currentPeriod?->attachments ?? collect();
        return view('document.show', compact('document', 'attachments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $document   = Document::with(['currentPeriod.attachments'])->findOrFail($id);
        $period     = $document->currentPeriod;

        $departements       = Departement::pluck('name', 'id_departement');
        $publishers         = Publisher::where('is_active', true)->orderBy('name')->get();
        $selectedPublisher = old('publisher_id')
                                ? Publisher::find(old('publisher_id'))
                                : $document->currentPeriod?->publisher;
        $attachments = $period?->attachments ?? collect();

        return view('document.update', compact(
            'document', 'departements', 'publishers', 'selectedPublisher', 'attachments'
        ));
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
    public function destroy(string $id, DocumentService $documentService)
    {
        $document = Document::findOrFail($id);
        $documentService->delete($document);

        Alert::success('Success', 'Document deleted successfully.');

        return redirect()->route('documents.index');
    }
}
