{{-- Lampiran satu periode, satu kolom. Variabel: $period. Pasang di dalam <dl class="row"> --}}
<div class="col">
    <dt class="fw-normal text-body-secondary">Attachments</dt>
    <dd class="fw-semibold mb-0">
        @forelse ($period->attachments as $attachment)
            <div class="d-flex align-items-center justify-content-between py-1 mb-1">
                <div class="text-wrap fw-semibold">
                    <i class="mdi mdi-file-document-outline me-1 text-body-secondary"></i>
                    {{ $attachment->file_name }}
                    <small class="text-muted fw-normal d-block">{{ $attachment->size_text }}</small>
                </div>
                <div class="text-nowrap ms-2">
                    <a href="{{ route('attachments.show', $attachment) }}" target="_blank"
                        class="btn btn-rounded btn-gradient-primary btn-icon position-relative" title="Open">
                        <i class="mdi mdi-eye position-absolute top-50 start-50 translate-middle"></i>
                    </a>
                    <a href="{{ route('attachments.show', [$attachment, 'download' => 1]) }}"
                        class="btn btn-rounded btn-gradient-secondary btn-icon position-relative" title="Download">
                        <i class="mdi mdi-download position-absolute top-50 start-50 translate-middle"></i>
                    </a>
                </div>
            </div>
        @empty
            <span class="text-muted">-</span>
        @endforelse
    </dd>
</div>
