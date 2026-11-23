<?php

namespace app\Services;

use App\Models\Document;
use App\Models\DocumentHistory;
use Illuminate\Support\Facades\DB;

class DocumentService
{
    
    /**
     * Format: DOC0000001 (10 karakter, sesuai string(10)).
     */
    private function generateId(): string
    {
        $last = Document::lockForUpdate()
            ->orderByDesc('id_document')
            ->value('id_document');

        $next = $last ? ((int) substr($last, 3)) + 1 : 1;

        return 'DOC' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function store(array $data, int $userId): Document
    {
        return DB::transaction(function () use ($data, $userId) {
            // 1. Tabel documents
            $document = Document::create([
                'id_document'       => $this->generateId(),
                'name'              => $data['name'],
                'departement_id'    => $data['departement_id'],
                'original_document' => $data['original_document'],
                'copy_document'     => $data['copy_document'],
                'added_by'          => $userId,
            ]);

            // 2. Tabel document_histories (riwayat pertama, line_no = 1)
            $document->histories()->create([
                'line_no'            => 1,
                'transaction_date'   => now(),
                'issuer'             => $data['issuer'] ?? null,
                'certificate_number' => $data['certificate_number'] ?? null,
                'document_date'      => $data['document_date'] ?? null,
                'validity_period'    => $data['validity_period'] ?? null,
                'validity_unit'      => $data['validity_unit'] ?? null,
                'due_date'           => $data['due_date'] ?? null,
                'reminder'           => $data['reminder'] ?? null,
                'status'             => 0,
                'changed_by'         => $userId,
            ]);

            return $document;
        });
    }

    public function update(Document $document, array $data, int $userId): Document
    {
        return DB::transaction(function () use ($document, $data, $userId) {
            // 1. Update tabel documents
            $document->update([
                'name'              => $data['name'],
                'departement_id'    => $data['departement_id'],
                'original_document' => $data['original_document'],
                'copy_document'     => $data['copy_document'],
            ]);

            // Baris data histories yang paling tertinggi
            $history = DocumentHistory::where('document_id', $document->id_document)
                ->orderByDesc('line_no')
                ->lockForUpdate()
                ->first();

            $historyData = [
                'issuer'             => $data['issuer'] ?? null,
                'certificate_number' => $data['certificate_number'] ?? null,
                'document_date'      => $data['document_date'] ?? null,
                'validity_period'    => $data['validity_period'] ?? null,
                'validity_unit'      => $data['validity_unit'] ?? null,
                'due_date'           => $data['due_date'] ?? null,
                'reminder'           => $data['reminder'] ?? null,
                'changed_by'         => $userId,
            ];

            if ($history) {
                // Timpa baris terbaru
                $history->update($historyData);
            } else {
                // Fallback: dokumen belum punya riwayat sama sekali
                DocumentHistory::create($historyData + [
                    'document_id'      => $document->id_document,
                    'line_no'          => 1,
                    'transaction_date' => now(),
                    'status'           => 0,
                ]);
            }

            return $document;
        });
    }
}