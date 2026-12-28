<?php

namespace App\Http\Controllers;

use App\Http\Requests\RenewalCompleteRequest;
use App\Http\Requests\RenewalStartRequest;
use App\Models\Document;
use App\Models\Publisher;
use App\Models\Renewal;
use App\Services\RenewalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class RenewalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $status = in_array($status, ['IN_PROGRESS', 'COMPLETED', 'CANCELED'], true) ? $status : null;

        $statusLabel = [
            'IN_PROGRESS' => 'In Progress',
            'COMPLETED'   => 'Completed',
            'CANCELED'    => 'Canceled',
        ][$status] ?? 'All';

        $renewals = Renewal::with(['oldPeriod.document.departement', 'oldPeriod.publisher', 'newPeriod'])
            ->whereHas('oldPeriod.document', fn ($document) => $document->visibleTo(Auth::user()))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('renewal.index', compact('renewals', 'status', 'statusLabel'));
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
    public function store(RenewalStartRequest $request, string $document, RenewalService $renewalService)
    {
        $document = Document::findOrFail($document);

        $renewal = $renewalService->start($document, $request->validated());

        Alert::success('Success', 'Renewal process started.');

        return redirect()->route('renewals.show', $renewal);
    }

    /**
     * Display the specified resource.
     */
    public function show(Renewal $renewal)
    {
        $renewal->load(['oldPeriod.document.departement', 'oldPeriod.publisher', 'newPeriod']);

        $publishers = Publisher::where('is_active', true)->orderBy('name')->get();
        $selectedPublisher = Publisher::find(old('publisher_id', $renewal->oldPeriod->publisher_id));
        $today = today()->toDateString();

        return view('renewal.show', compact('renewal', 'publishers', 'selectedPublisher', 'today'));
    }

    public function completeForm(Renewal $renewal)
    {
        if (! $renewal->is_open) {
            Alert::warning('Warning', 'This renewal is already closed.');

            return redirect()->route('renewals.list');
        }

        $renewal->load(['oldPeriod.document.departement', 'oldPeriod.publisher']);

        $publishers        = Publisher::where('is_active', true)->orderBy('name')->get();
        $selectedPublisher = Publisher::find(old('publisher_id', $renewal->oldPeriod->publisher_id));
        $today             = today()->toDateString();

        return view('renewal.complete', compact('renewal', 'publishers', 'selectedPublisher', 'today'));
    }

    public function complete(RenewalCompleteRequest $request, Renewal $renewal, RenewalService $renewalService)
    {
        $newPeriod = $renewalService->complete($renewal, $request->validated(), auth()->id());

        Alert::success('Success', 'Renewal completed. New period created.');

        return redirect()->route('documents.show', $newPeriod->document_id);
    }

    public function cancel(Request $request, Renewal $renewal, RenewalService $renewalService)
    {
        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $renewalService->cancel($renewal, $data['notes'] ?? null);

        Alert::success('Success', 'Renewal cancelled.');

        return redirect()->route('renewals.index');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
