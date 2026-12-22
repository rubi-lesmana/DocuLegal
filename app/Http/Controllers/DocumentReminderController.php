<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class DocumentReminderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        $data = DocumentReminder::with('document.departement')
            ->whereHas('document', fn ($query) => $query->visibleTo($user))
            ->get();

        return view('setting.reminder.index', compact('data'));
    }

    private function availableDocuments()
    {
        return Document::with('departement')
            ->whereDoesntHave('reminders')
            ->visibleTo(Auth::user());
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $documents = $this->availableDocuments()->get();
        $selected = $documents->firstWhere('id_document', old('document_id'));

        return view('setting.reminder.create', compact('documents', 'selected'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'document_id'            => ['required', 'string'],
            'reminder_start_days'    => ['required', 'integer', 'between:1,730'],
            'reminder_interval_days' => ['required', 'integer', 'min:1', 'lte:reminder_start_days'],
        ]);

        $document = $this->availableDocuments()->find($data['document_id']);

        if (! $document) {
            Alert::error('Error', 'Document not found or already has a reminder.');
            return redirect()->back()->withInput();
        }

        $document->reminders()->create([
            'reminder_start_days'    => $data['reminder_start_days'],
            'reminder_interval_days' => $data['reminder_interval_days'],
            'is_active'              => $request->boolean('is_active'),
        ]);

        Alert::success('Success', 'Document Reminder has been created successfully.');
        return redirect()->route('document-notifications.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reminder = DocumentReminder::with('document.departement')->findOrFail($id);
        $documents = $this->availableDocuments()->orWhere('id_document', $reminder->document_id)->get();
        $selected = $documents->firstWhere('id_document', old('document_id', $reminder->document_id));

        return view('setting.reminder.update', compact('reminder', 'documents', 'selected'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reminder = DocumentReminder::findOrFail($id);

        $data = $request->validate([
            'reminder_start_days'    => ['required', 'integer', 'between:1,730'],
            'reminder_interval_days' => ['required', 'integer', 'min:1', 'lte:reminder_start_days'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $reminder->update($data); // document_id tidak ikut berubah

        Alert::success('Success', 'Document Reminder has been updated successfully.');
        return redirect()->route('document-notifications.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reminder = DocumentReminder::findOrFail($id);
        $reminder->delete();

        Alert::success('Success', 'Document Reminder has been deleted successfully.');
        return redirect()->route('document-notifications.index');
    }
}
