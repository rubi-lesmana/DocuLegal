@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-clock-alert"></i>
                </span> Complete Renewal
            </h3>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-md-5 mb-3 mb-md-0">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="card-title mb-0">Renewal Info</div>
                                <small class="text-muted">{{ $renewal->oldPeriod->document->name }}</small>
                            </div>
                            <span class="badge rounded-pill {{ $renewal->status_badge }}">
                                {{ $renewal->status_label }}
                            </span>
                        </div>

                        <dl class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 mb-0 mt-3">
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
                                <dd class="fw-semibold mb-0">{{ $renewal->date_estimated?->format('d-m-Y') ?? '-' }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Completed At</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->completed_at?->format('d-m-Y') ?? '-' }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Notes</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->notes ?? '-' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="card-title mb-0">Current Period</div>
                            </div>
                        </div>

                        <dl class="row row-cols-1 row-cols-sm-2 row-cols-md-2 g-3 mb-0 mt-3">
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Penerbit</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->publisher?->name ?? '-' }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Certificate No.</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->certificate_no }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Due Date</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->expiry_text }}</dd>
                            </div>
                            <div class="col">
                                <dt class="fw-normal text-body-secondary">Days Left</dt>
                                <dd class="fw-semibold mb-0">{{ $renewal->oldPeriod->days_left_text }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title mb-3">New active document</div>
                        <form action="{{ route('renewals.complete', $renewal) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="issue_date" class="form-label">Document Date</label>
                                        <input type="date" class="form-control rounded-input" id="issue_date"
                                            name="issue_date" value="{{ old('issue_date') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="publisher_id" class="form-label">Publisher</label>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control rounded-input" id="publisher_display"
                                                value="{{ $selectedPublisher?->label }}" placeholder="Pilih publisher"
                                                data-bs-toggle="modal" data-bs-target="#publisher" style="cursor: pointer;"
                                                readonly>
                                            <input type="hidden" id="publisher_id" name="publisher_id"
                                                value="{{ $selectedPublisher?->id_publisher }}">
                                            <span class="input-group-text" data-bs-toggle="modal"
                                                data-bs-target="#publisher" style="cursor: pointer;">
                                                <i class="icon-magnifier ms-1"></i>
                                            </span>
                                        </div>

                                        @include('document.modal.publisher')
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="certificate_no" class="form-label">Certificate Number</label>
                                        <textarea class="form-control rounded-input" id="certificate_no" name="certificate_no" rows="3"
                                            placeholder="Certificate Number" required>{{ old('certificate_no') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="expiry_date" class="form-label">Due Date </label>
                                        <input type="date" class="form-control rounded-input" id="expiry_date"
                                            name="expiry_date" value="{{ old('expiry_date') }}">
                                        <code>*Leave blank for lifetime validity.</code>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="completed_at" class="form-label">Completed At</label>
                                        <input type="date" class="form-control rounded-input" id="completed_at"
                                            name="completed_at" value="{{ old('completed_at', $today) }}">
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="notes" class="form-label">Notes <code>*Optional</code></label>
                                        <textarea class="form-control rounded-input" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="attachment" class="form-label">Attachment <code>*Optional</code></label>
                                <input type="file" class="form-control rounded-input" id="attachment"
                                    name="attachment">
                                <small class="text-muted">Max file size: 2MB. Allowed file types: pdf, doc, docx,
                                    jpg, png.</small>
                            </div>

                            <button type="submit" class="btn btn-primary me-2">Submit</button>
                            <a href="{{ route('renewals.index') }}" class="btn btn-light">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).on('click', '.select-publisher', function() {
            const id = $(this).attr('data-id');
            const name = $(this).attr('data-name');

            $('#publisher_id').val(id);
            $('#publisher_display').val(id + ' - ' + name);
        });
    </script>
@endpush
