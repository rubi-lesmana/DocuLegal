@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title w-100">
                <div class="row align-items-center w-100">
                    <div class="col">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class="mdi mdi-folder-search"></i>
                        </span> Detail Document
                    </div>
                    <div class="col-auto ms-auto text-end">
                        <a class="btn btn-primary btn-sm" href="{{ route('documents.index') }}">
                            <i class="mdi mdi-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </h3>
        </div>

        <div class="row">
            <div class="col-md-7 mb-5 mb-md-0">
                {{-- Information --}}
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="card-title mb-0">Document Information</div>
                                <small class="text-muted">{{ $document->name }}</small>
                            </div>
                            <span class="badge rounded-pill text-bg-warning">
                                {{ $document->departement?->name ?? '-' }}
                            </span>
                        </div>

                        <dl class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 mb-0 mt-3">
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Publisher</dt>
                                <dd class="fw-semibold mb-0">{{ $document->currentPeriod?->publisher?->name ?? '-' }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Certificate</dt>
                                <dd class="fw-semibold mb-0">{{ $document->currentPeriod?->certificate_no ?? '-' }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Document Date</dt>
                                <dd class="fw-semibold mb-0">
                                    {{ $document->currentPeriod?->issue_date?->format('d-m-Y') ?? '-' }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Due Date</dt>
                                <dd class="fw-semibold mb-0">
                                    {{ $document->currentPeriod?->expiry_date?->format('d-m-Y') ?? '-' }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Reminder</dt>
                                <dd class="fw-semibold mb-0">{{ $document->reminder_date?->format('d-m-Y') ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {{-- Lampiran --}}
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">More Information</div>
                        <h6 class="text-body-secondary small fw-semibold mb-0">Attachments</h6>
                        <ul class="list-group list-group-flush">
                            @forelse ($attachments as $attachment)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <a href="{{ route('attachments.show', $attachment) }}" target="_blank" rel="noopener">
                                        {{ $attachment->file_name }}
                                    </a>
                                    <span>
                                        <span class="text-body-secondary me-3">{{ $attachment->size_text }}</span>
                                        <a href="{{ route('attachments.show', [$attachment, 'download' => 1]) }}"
                                            class="btn btn-sm btn-outline-secondary">Download</a>
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item px-0 text-muted">No attachments.</li>
                            @endforelse
                        </ul>

                        <div>
                            <h6 class="text-body-secondary small fw-semibold mb-2">Document Reminder Status
                            </h6>

                            <div class="d-flex align-items-center gap-2">
                                <span class="badge {{ $document->reminder_state_badge }}">
                                    {{ $document->reminder_state }}
                                </span>
                            </div>

                            @if ($document->reminders)
                                <p class="text-body-secondary small mt-2 mb-0">
                                    Starts <strong>{{ $document->reminders->reminder_start_days }}</strong> day(s) before
                                    expiry,
                                    repeats every <strong>{{ $document->reminders->reminder_interval_days }}</strong>
                                    day(s).
                                </p>
                            @else
                                <p class="text-body-secondary small mt-2 mb-0">
                                    No reminder setting yet, so no email will be sent.
                                </p>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            {{-- History --}}
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="card-title">Data History</div>
                            </div>
                        </div>
                        <div class="card-body" style="overflow-x: scroll; height: 350px;">
                            <ul class="list-unstyled mb-0" id="timeline">
                                @forelse ($document->periods as $period)
                                    <li class="timeline-item" data-type="edit">
                                        <span class="timeline-dot bg-primary"></span>
                                        <div class="fw-semibold d-flex align-items-center gap-2">
                                            <span>{{ $period->publisher?->name ?? '-' }}</span>
                                            @if ($period->is_current)
                                                <span class="badge badge-outline-primary badge-pill">Is
                                                    Active</span>
                                            @else
                                                <span class="badge badge-outline-secondary badge-pill">History</span>
                                            @endif
                                        </div>
                                        <div class="small text-body-secondary">Certificate No:
                                            {{ $period->certificate_no }}
                                        </div>
                                        <button class="btn btn-link btn-sm p-0 btn-toggle collapsed" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#change-2{{ $period->id_document_period }}"
                                            aria-expanded="false" aria-controls="change-2"></button>
                                        <div class="collapse" id="change-2{{ $period->id_document_period }}">
                                            <div class="bg-body-tertiary rounded p-3 mt-1 small">
                                                <div class="text-danger-emphasis">Document Date :
                                                    {{ $period->issue_date?->format('d-m-Y') ?? '-' }}
                                                </div>
                                                <div class="text-primary-emphasis">Expiration Date :
                                                    {{ $period->expiry_date?->format('d-m-Y') ?? '-' }}
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                @empty
                                    <li class="timeline-item" data-type="status">
                                        <span class="timeline-dot bg-secondary"></span>
                                        <div class="fw-semibold">No data history yet.</div>
                                    </li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
