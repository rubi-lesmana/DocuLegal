@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-bell-ring"></i>
                </span> Create Document Reminder
            </h3>
        </div>
        <form class="forms-sample" action="{{ route('document-notifications.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-7 mb-3 mb-md-0">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Document ID</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control rounded-input" id="document_display"
                                        value="{{ $selected?->id_document }}" placeholder="Document ID"
                                        data-bs-toggle="modal" data-bs-target="#document" style="cursor: pointer;" readonly>
                                    <input type="hidden" id="document_id" name="document_id"
                                        value="{{ $selected?->id_document }}">
                                    <span class="input-group-text" data-bs-toggle="modal" data-bs-target="#document"
                                        style="cursor: pointer;">
                                        <i class="icon-magnifier ms-1"></i>
                                    </span>
                                </div>
                            </div>
                            @include('setting.reminder.modal.document')

                            <div class="form-group">
                                <label class="form-label">Document Name</label>
                                <textarea class="form-control rounded-input" type="text" id="document_name_display" value="{{ $selected?->name }}"
                                    readonly>
                                </textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label class="form-label">Start reminder <code>*days before expiry</code> </label>
                                <input class="form-control rounded-input" type="number" name="reminder_start_days"
                                    min="1" max="730" value="{{ old('reminder_start_days', 60) }}" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Repeat <code>*days</code></label>
                                <input class="form-control rounded-input" type="number" name="reminder_interval_days"
                                    min="1" value="{{ old('reminder_interval_days', 1) }}" required>
                            </div>

                            <div class="mb-3">
                                <label>
                                    <input type="checkbox" name="is_active" value="1" @checked(!session()->hasOldInput() || old('is_active'))>
                                    Active Reminder
                                </label>
                            </div>
                            <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                            <a href="{{ route('document-notifications.index') }}" type="button"
                                class="btn btn-light">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).on('click', '.select-document', function() {
            const id = $(this).attr('data-id');

            $('#document_id').val(id);
            $('#document_display').val(id);
            $('#document_name_display').val($(this).attr('data-name'));
        });
    </script>
@endpush
