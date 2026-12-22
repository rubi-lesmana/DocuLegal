@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-folder-plus"></i>
                </span> Create Document
            </h3>
        </div>
        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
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
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title mb-3">Form Create</div>
                            <div class="form-group">
                                <label for="name" class="form-label">
                                    Document Name</label>
                                <textarea class="form-control rounded-input" id="name" name="name" placeholder="Enter Document Name"
                                    value="{{ old('name') }}" required></textarea>
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="departement_id" class="form-label">Departement</label>
                                <select class="form-select rounded-input select2" id="departement_id" name="departement_id">
                                    <option value="">Select Departement</option>
                                    @foreach ($departements as $id => $name)
                                        <option value="{{ $id }}"
                                            {{ old('departement_id') == $id ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('departement_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Original Document</label>
                                        <div class="d-flex align-items-center">
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="original_document" id="original_yes" value="1">
                                                <label class="form-check-label" for="original_yes">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="original_document" id="original_no" value="0" checked>
                                                <label class="form-check-label" for="original_no">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Copy Document</label>
                                        <div class="d-flex align-items-center">
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="copy_document" id="copy_yes" value="1">
                                                <label class="form-check-label" for="copy_yes">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0" type="radio" name="copy_document"
                                                    id="copy_no" value="0" checked>
                                                <label class="form-check-label" for="copy_no">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-body">
                            <div class="card-title mb-3">Document Details</div>
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="issue_date" class="form-label">Document Date</label>
                                        <input type="date" class="form-control rounded-input" id="issue_date"
                                            name="issue_date" placeholder="Document Date" value="{{ old('issue_date') }}">
                                        @error('issue_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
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
                                        @error('publisher_id')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror

                                        @include('document.modal.publisher')
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="certificate_no" class="form-label">Certificate Number</label>
                                        <textarea class="form-control rounded-input" id="certificate_no" name="certificate_no" rows="3"
                                            placeholder="Certificate Number" value="{{ old('certificate_no') }}"></textarea>
                                        @error('certificate_no')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="expiry_date" class="form-label">Due Date</label>
                                        <input type="date" class="form-control rounded-input" id="expiry_date"
                                            name="expiry_date" placeholder="Due Date" value="{{ old('expiry_date') }}">
                                        @error('expiry_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="attachment" class="form-label">Attachment <code>*Optional</code> </label>
                                <input type="file" class="form-control rounded-input" id="attachment"
                                    name="attachment">
                                <small class="text-muted">Max file size: 2MB. Allowed file types: pdf, doc, docx, jpg,
                                    png.</small>
                                @error('attachment')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-gradient-primary">Submit</button>

                        </div>
                    </div>
                </div>
            </div>
        </form>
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
