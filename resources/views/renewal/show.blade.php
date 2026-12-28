@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-recycle"></i>
                </span> Renewal Detail
            </h3>
            <div>
                @if ($renewal->is_open)
                    <a href="{{ route('renewals.complete.create', $renewal) }}"
                        class="btn btn-gradient-success rounded-input me-2">
                        <i class="mdi mdi-check"></i> Complete
                    </a>
                    <button type="button" class="btn btn-gradient-danger rounded-input me-2" data-bs-toggle="modal"
                        data-bs-target="#cancel_renewal" data-action="{{ route('renewals.cancel', $renewal) }}"
                        data-document="{{ $renewal->oldPeriod->document->name }}">
                        <i class="mdi mdi-close"></i> Cancel
                    </button>
                @elseif ($renewal->newPeriod)
                    <a href="{{ route('documents.show', $renewal->oldPeriod->document_id) }}"
                        class="btn btn-gradient-info rounded-input me-2">
                        <i class="mdi mdi-file-document"></i> View Document
                    </a>
                @endif
                <a href="{{ route('renewals.index') }}" class="btn btn-gradient-primary rounded-input">
                    <i class="mdi mdi-arrow-left"></i>Back</a>
            </div>
        </div>

        <div class="row">
            {{-- Proses renewal --}}
            <div class="col-md-6 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="card-title mb-0">Renewal Process</div>
                                <small class="text-muted">{{ $renewal->oldPeriod->document->name }}</small>
                            </div>
                            <span class="badge rounded-pill {{ $renewal->status_badge }}">
                                {{ $renewal->status_label }}
                            </span>
                        </div>

                        <dl class="row row-cols-1 row-cols-sm-2 g-3 mb-0 mt-3">
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Document ID</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->document->id_document }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Departement</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->document->departement?->name ?? '-' }}
                                </dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Start Date</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->date_start?->format('d-m-Y') ?? '-' }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Estimated Finish</dt>
                                <dd class="fw-semibold mb-0">
                                    {{ $renewal->date_estimated?->format('d-m-Y') ?? '-' }}
                                    @if ($renewal->estimate_text)
                                        <span
                                            class="badge {{ $renewal->estimate_badge }} ms-1">{{ $renewal->estimate_text }}</span>
                                    @endif
                                </dd>
                            </div>
                            @if ($renewal->status === 'COMPLETED')
                                <div class="col">
                                    <dt class="fw-normal text-body-secondary">Completed At</dt>
                                    <dd class="fw-semibold mb-0">{{ $renewal->completed_at?->format('d-m-Y') ?? '-' }}</dd>
                                </div>
                            @elseif ($renewal->status === 'CANCELED')
                                <div class="col">
                                    <dt class="fw-normal text-body-secondary">Cancelled At</dt>
                                    <dd class="fw-semibold mb-0">{{ $renewal->updated_at?->format('d-m-Y') }}</dd>
                                </div>
                            @endif
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Duration</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->duration_text }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Notes</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->notes ?: '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            {{-- Periode lama: tidak ditampilkan bila renewal sudah selesai --}}
            @if ($renewal->status !== 'COMPLETED')
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <div class="card-title mb-0">Previous Period</div>
                                    <small class="text-muted">Certificate No
                                        : {{ $renewal->oldPeriod->certificate_no }}</small>
                                </div>
                                @if ($renewal->is_open)
                                    <span class="badge rounded-pill text-bg-secondary">
                                        {{ $renewal->oldPeriod->days_left_text }}
                                    </span>
                                @endif
                            </div>

                            <dl class="row row-cols-1 row-cols-md-2 g-3 mb-3 mt-3">
                                <div class="col">
                                    <dt class="fw-normal text-body-secondary">Period ID</dt>
                                    <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->id_document_period }}</dd>
                                </div>
                                <div class="col">
                                    <dt class="fw-normal text-body-secondary">Publisher</dt>
                                    <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->publisher?->name ?? '-' }}</dd>
                                </div>
                                <div class="col">
                                    <dt class="fw-normal text-body-secondary">Document Date</dt>
                                    <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->issue_date?->format('d-m-Y') }}
                                    </dd>
                                </div>
                                <div class="col">
                                    <dt class="fw-normal text-body-secondary">Due Date</dt>
                                    <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->expiry_text }}</dd>
                                </div>
                                @include('renewal.attachment', ['period' => $renewal->oldPeriod])
                            </dl>
                            @if ($renewal->status === 'CANCELED')
                                <div class="alert alert-secondary">
                                    This renewal was cancelled. The document reminder is active again.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @elseif ($renewal->newPeriod)
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <div class="card-title mb-0">New Period</div>
                                    <small class="text-muted">Certificate No :
                                        {{ $renewal->newPeriod->certificate_no }}</small>
                                </div>
                            </div>

                            @if ($renewal->publisher_changed)
                                <div class="alert alert-warning">
                                    Publisher changed: <b>{{ $renewal->oldPeriod->publisher?->name ?? '-' }}</b>
                                    &rarr; <b>{{ $renewal->newPeriod->publisher?->name ?? '-' }}</b>
                                </div>
                            @endif

                            <div class="row g-3">
                                <dl class="row row-cols-1 row-cols-sm-2 g-3 mb-0">
                                    <div class="col">
                                        <dt class="fw-normal text-body-secondary">Period ID</dt>
                                        <dd class="fw-semibold mb-0">{{ $renewal->newPeriod->id_document_period }}</dd>
                                    </div>
                                    <div class="col">
                                        <dt class="fw-normal text-body-secondary">Publisher</dt>
                                        <dd class="fw-semibold mb-0">{{ $renewal->newPeriod->publisher?->name ?? '-' }}
                                        </dd>
                                    </div>
                                    <div class="col">
                                        <dt class="fw-normal text-body-secondary">Document Date</dt>
                                        <dd class="fw-semibold mb-0">
                                            {{ $renewal->newPeriod->issue_date?->format('d-m-Y') }}</dd>
                                    </div>
                                    <div class="col">
                                        <dt class="fw-normal text-body-secondary">Due Date</dt>
                                        <dd class="fw-semibold mb-0">{{ $renewal->newPeriod->expiry_text }}</dd>
                                    </div>
                                    @include('renewal.attachment', ['period' => $renewal->newPeriod])
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Hasil --}}
        {{-- @if ($renewal->newPeriod)
            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <div class="card-title mb-0">New Period</div>
                                    <small class="text-muted">{{ $renewal->newPeriod->certificate_no }}</small>
                                </div>
                            </div>

                            @if ($renewal->publisher_changed)
                                <div class="alert alert-warning">
                                    Publisher changed: <b>{{ $renewal->oldPeriod->publisher?->name ?? '-' }}</b>
                                    &rarr; <b>{{ $renewal->newPeriod->publisher?->name ?? '-' }}</b>
                                </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <dl class="row row-cols-1 row-cols-sm-2 g-3 mb-0">
                                        <div class="col">
                                            <dt class="fw-normal text-body-secondary">Period ID</dt>
                                            <dd class="fw-semibold mb-0">{{ $renewal->newPeriod->id_document_period }}
                                            </dd>
                                        </div>
                                        <div class="col">
                                            <dt class="fw-normal text-body-secondary">Publisher</dt>
                                            <dd class="fw-semibold mb-0">
                                                {{ $renewal->newPeriod->publisher?->name ?? '-' }}
                                            </dd>
                                        </div>
                                        <div class="col">
                                            <dt class="fw-normal text-body-secondary">Document Date</dt>
                                            <dd class="fw-semibold mb-0">
                                                {{ $renewal->newPeriod->issue_date?->format('d-m-Y') }}</dd>
                                        </div>
                                        <div class="col">
                                            <dt class="fw-normal text-body-secondary">Due Date</dt>
                                            <dd class="fw-semibold mb-0">{{ $renewal->newPeriod->expiry_text }}</dd>
                                        </div>
                                        @include('renewal.attachment', ['period' => $renewal->newPeriod])
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($renewal->status === 'CANCELED')
            <div class="alert alert-secondary">
                This renewal was cancelled. The document reminder is active again.
            </div>
        @endif --}}
    </div>

    @if ($renewal->is_open)
        @include('renewal.modal.canceled')
    @endif
@endsection
