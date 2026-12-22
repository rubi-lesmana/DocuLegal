@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-bell-ring"></i>
                </span> Edit Document Reminder
            </h3>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('document-notifications.update', $reminder->document_id) }}">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label class="form-label">Document ID</label>
                                        <input class="form-control rounded-input" type="text"
                                            value="{{ $reminder->document_id }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label class="form-label">Department</label>
                                        <input class="form-control rounded-input" type="text"
                                            value="{{ $reminder->document->departement?->name }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Document Name</label>
                                <textarea class="form-control rounded-input" type="text" value="{{ $reminder->document->name }}" readonly>{{ $reminder->document->name }}</textarea>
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
                                    min="1" max="730"
                                    value="{{ old('reminder_start_days', $reminder->reminder_start_days) }}" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Repeat <code>*days</code></label>
                                <input class="form-control rounded-input" type="number" name="reminder_interval_days"
                                    min="1"
                                    value="{{ old('reminder_interval_days', $reminder->reminder_interval_days) }}" required>
                            </div>

                            <div class="mb-3">
                                <label>
                                    <input type="checkbox" name="is_active" value="1" @checked(session()->hasOldInput() ? old('is_active') : $reminder->is_active)>
                                    Reminder aktif
                                </label>
                            </div>

                            <button type="submit" class="btn btn-gradient-primary me-2">Update</button>
                            <a href="{{ route('document-notifications.index') }}" class="btn btn-light">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
@endsection
