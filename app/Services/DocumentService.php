<?php

namespace app\Services;

use App\Models\Document;
use App\Models\DocumentPeriod;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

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
        $storedPath = null;

        try {
            return DB::transaction(function () use ($data, $userId, &$storedPath) {
                // 1. Tabel documents
                $document = Document::create([
                    'id_document'       => $this->generateId(),
                    'name'              => $data['name'],
                    'departement_id'    => $data['departement_id'],
                    'original_document' => (bool) $data['original_document'],
                    'copy_document'     => (bool) $data['copy_document'],
                    'added_by'          => $userId,
                ]);

                // 2. Tabel document_periods (periode pertama = periode aktif)
                $period = DocumentPeriod::create([
                    'document_id'    => $document->id_document,
                    'publisher_id'   => $data['publisher_id'],
                    'certificate_no' => trim($data['certificate_no']),
                    'issue_date'     => $data['issue_date'],
                    'expiry_date'    => $data['expiry_date'] ?? null,
                    'is_current'     => true,
                ]);

                // 3. Tabel attachments (opsional)
                $file = $data['attachment'] ?? null;

                if ($file) {
                    $storedPath = $file->store("attachments/{$document->id_document}", 'local');

                    $period->attachments()->create([
                        'file_name'   => $file->getClientOriginalName(),
                        'file_path'   => $storedPath,
                        'file_type'   => $file->getMimeType(),
                        'file_size'   => $file->getSize(),
                        'uploaded_by' => $userId,
                    ]);
                }

                return $document;
            });
        } catch (Throwable $e) {
            // Transaksi dibatalkan: hapus file yang terlanjur tersimpan
            if ($storedPath) {
                Storage::disk('local')->delete($storedPath);
            }

            throw $e;
        }
    }

    public function update(Document $document, array $data, int $userId): Document
    {
        $storedPath = null;
        $removedPaths = [];

        try {
            $document = DB::transaction(function () use ($document, $data, $userId, &$storedPath, &$removedPaths) {
                // 1. Tabel documents
                $document->update([
                    'name'              => $data['name'],
                    'departement_id'    => $data['departement_id'],
                    'original_document' => (bool) $data['original_document'],
                    'copy_document'     => (bool) $data['copy_document'],
                ]);

                // 2. Tabel document_periods: koreksi data periode aktif
                $periodData = [
                    'publisher_id'   => $data['publisher_id'],
                    'certificate_no' => trim($data['certificate_no']),
                    'issue_date'     => $data['issue_date'],
                    'expiry_date'    => $data['expiry_date'] ?? null,
                ];

                $period = $document->currentPeriod()->lockForUpdate()->first();

                if ($period) {
                    $period->update($periodData);
                } else {
                    // Dokumen belum punya periode sama sekali
                    $period = DocumentPeriod::create($periodData + [
                        'document_id' => $document->id_document,
                        'is_current'  => true,
                    ]);
                }

                // 3. Tabel attachments: hapus yang dicentang
                $removedPaths = $this->removeAttachments($period, $data['remove_attachments'] ?? []);

                // 4. Tabel attachments: tambah lampiran baru (opsional)
                $file = $data['attachment'] ?? null;

                if ($file) {
                    $storedPath = $this->storeAttachment($period, $file, $userId);
                }

                return $document;
            });
        } catch (Throwable $e) {
            if ($storedPath) {
                Storage::disk('local')->delete($storedPath);
            }

            throw $e;
        }

        // File fisik dihapus setelah transaksi berhasil
        Storage::disk('local')->delete($removedPaths);

        return $document;
    }

    private function removeAttachments(DocumentPeriod $period, array $ids): array
    {
        if (! $ids) {
            return [];
        }

        // Hanya lampiran milik periode ini yang bisa dihapus
        $query = DB::table('attachments')
            ->where('document_period_id', $period->id_document_period)
            ->whereIn('id_attachment', $ids);

        $paths = (clone $query)->pluck('file_path')->all();
        $query->delete();

        return $paths;
    }

    public function delete(Document $document): void
    {
        $paths = [];

        DB::transaction(function () use ($document, &$paths) {
            $periodIds = $document->periods()->pluck('id_document_period');

            // Query builder: ikut menghapus lampiran yang sudah di-soft-delete
            $attachments = DB::table('attachments')->whereIn('document_period_id', $periodIds);
            $paths = (clone $attachments)->pluck('file_path')->all();
            $attachments->delete();

            $document->periods()->delete();
            $document->reminders()->delete();
            $document->delete(); // document_histories ikut terhapus lewat cascade
        });

        // File fisik dihapus setelah transaksi berhasil
        Storage::disk('local')->delete($paths);
    }

    private function storeAttachment(DocumentPeriod $period, UploadedFile $file, int $userId): string
    {
        $path = $file->store("attachments/{$period->document_id}", 'local');

        $period->attachments()->create([
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'file_type'   => $file->getMimeType(), // samakan dengan yang dipakai di store()
            'file_size'   => $file->getSize(),
            'uploaded_by' => $userId,
        ]);

        return $path;
    }
}