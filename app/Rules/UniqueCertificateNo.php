<?php

namespace App\Rules;

use App\Models\DocumentPeriod;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Nomor sertifikat harus unik di seluruh periode dokumen (termasuk riwayat dokumen yang sama).
 *
 * @param string|null $ignorePeriodId  periode yang sedang diedit (diabaikan saat memeriksa duplikat)
 * @param string|null $currentDocumentId dokumen yang sedang diproses, hanya untuk memperjelas pesan
 */
class UniqueCertificateNo implements ValidationRule
{
    public function __construct(
        private ?string $ignorePeriodId = null,
        private ?string $currentDocumentId = null,
    ) {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || trim($value) === '') {
            return;
        }

        $periods = DocumentPeriod::with('document:id_document,name')
            ->where('certificate_no', trim($value))
            ->when($this->ignorePeriodId, fn ($query, $id) => $query->where('id_document_period', '!=', $id))
            ->get();

        if ($periods->isEmpty()) {
            return;
        }

        $list = $periods
            ->map(function ($period) {
                $name = $period->document?->name ?? $period->document_id;

                return $period->document_id === $this->currentDocumentId
                    ? "this document, expiry date {$period->expiry_text}"
                    : "{$name} ({$period->document_id})";
            })
            ->unique()
            ->take(3)
            ->implode(', ');

        $more = $periods->count() > 3 ? ' and ' . ($periods->count() - 3) . ' more' : '';

        $fail("This certificate number is already used by: {$list}{$more}.");
    }
}