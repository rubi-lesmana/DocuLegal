@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-clock-alert"></i>
                </span> Renewal Process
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
                        <div class="card-title mb-3">Renewal Info</div>
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th style="width: 40%">Document ID</th>
                                <td>{{ $renewal->oldPeriod->document->id_document }}</td>
                            </tr>
                            <tr>
                                <th>Document Name</th>
                                <td>{{ $renewal->oldPeriod->document->name }}</td>
                            </tr>
                            <tr>
                                <th>Departement</th>
                                <td>{{ $renewal->oldPeriod->document->departement?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><span class="badge {{ $renewal->status_badge }}">{{ $renewal->status_label }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Started At</th>
                                <td>{{ $renewal->created_at?->format('d-m-Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Completed At</th>
                                <td>{{ $renewal->completed_at?->format('d-m-Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Cost</th>
                                <td>{{ $renewal->cost ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Notes</th>
                                <td>{{ $renewal->notes ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="card-title mb-3">Current Period</div>
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th style="width: 40%">Penerbit</th>
                                <td>{{ $renewal->oldPeriod->publisher?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Certificate Number</th>
                                <td>{{ $renewal->oldPeriod->certificate_no }}</td>
                            </tr>
                            <tr>
                                <th>Due Date</th>
                                <td>{{ $renewal->oldPeriod->expiry_text }}</td>
                            </tr>
                            <tr>
                                <th>Sisa</th>
                                <td>{{ $renewal->oldPeriod->days_left_text }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                @if ($renewal->is_open)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="card-title mb-3">Complete Renewal</div>
                            <p class="text-muted">Isi data sertifikat baru yang sudah terbit. Periode saat ini akan menjadi
                                riwayat.</p>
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
                                                <input type="text" class="form-control rounded-input"
                                                    id="publisher_display" value="{{ $selectedPublisher?->label }}"
                                                    placeholder="Pilih publisher" data-bs-toggle="modal"
                                                    data-bs-target="#publisher" style="cursor: pointer;" readonly>
                                                <input type="hidden" id="publisher_id" name="publisher_id"
                                                    value="{{ $selectedPublisher?->id_publisher }}">
                                                <span class="input-group-text" data-bs-toggle="modal"
                                                    data-bs-target="#publisher" style="cursor: pointer;">
                                                    <i class="icon-magnifier ms-1"></i>
                                                </span>
                                            </div>
                                            <small class="text-muted">Default: publisher saat ini, bisa diganti.</small>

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
                                            <label for="expiry_date" class="form-label">Due Date</label>
                                            <input type="date" class="form-control rounded-input" id="expiry_date"
                                                name="expiry_date" value="{{ old('expiry_date') }}">
                                            <small class="text-muted">Sebelumnya: {{ $renewal->oldPeriod->expiry_text }}.
                                                Kosongkan jika berlaku selamanya.</small>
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
                                            <label for="cost" class="form-label">Cost <code>*Optional</code></label>
                                            <input type="number" step="0.01" min="0"
                                                class="form-control rounded-input" id="cost" name="cost"
                                                value="{{ old('cost') }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="notes" class="form-label">Notes <code>*Optional</code></label>
                                    <textarea class="form-control rounded-input" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="attachment" class="form-label">Attachment <code>*Optional</code></label>
                                    <input type="file" class="form-control rounded-input" id="attachment"
                                        name="attachment">
                                    <small class="text-muted">Max file size: 2MB. Allowed file types: pdf, doc, docx,
                                        jpg, png.</small>
                                </div>

                                <button type="submit" class="btn btn-primary">Complete Renewal</button>
                                <a href="{{ route('renewals.index') }}" class="btn btn-light">Back</a>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="card-title mb-3">Cancel Renewal</div>
                            <form action="{{ route('renewals.cancel', $renewal) }}" method="POST"
                                onsubmit="return confirm('Batalkan proses perpanjangan ini? Reminder akan aktif kembali.')">
                                @csrf
                                <div class="form-group">
                                    <label for="cancel_notes" class="form-label">Reason <code>*Optional</code></label>
                                    <textarea class="form-control rounded-input" id="cancel_notes" name="notes" rows="2"></textarea>
                                </div>
                                <button type="submit" class="btn btn-outline-danger">Cancel Renewal</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title mb-3">Result</div>
                            @if ($renewal->newPeriod)
                                <p>Perpanjangan selesai. Periode baru:
                                    <strong>{{ $renewal->newPeriod->id_document_period }}</strong>
                                    ({{ $renewal->newPeriod->certificate_no }}, berlaku sampai
                                    {{ $renewal->newPeriod->expiry_text }}).
                                </p>
                                <a href="{{ route('documents.show', $renewal->oldPeriod->document_id) }}"
                                    class="btn btn-primary">View Document</a>
                            @else
                                <p>Perpanjangan dibatalkan.</p>
                            @endif
                            <a href="{{ route('renewals.index') }}" class="btn btn-light">Back</a>
                        </div>
                    </div>
                @endif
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
