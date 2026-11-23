@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-folder-edit"></i>
                </span> Edit Document
            </h3>
        </div>

        <form action="{{ route('documents.update', $document->id_document) }}" method="POST">
            @csrf
            @method('PUT')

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
                            <div class="card-title mb-3">Form Edit</div>

                            <div class="form-group">
                                <label class="form-label">Document ID</label>
                                <input type="text" class="form-control rounded-input"
                                    value="{{ $document->id_document }}" disabled>
                            </div>

                            <div class="form-group">
                                <label for="name" class="form-label">Document Name</label>
                                <input type="text" class="form-control rounded-input @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $document->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="departement_id" class="form-label">Departement</label>
                                <select
                                    class="form-select rounded-input select2 @error('departement_id') is-invalid @enderror"
                                    id="departement_id" name="departement_id">
                                    <option value="">Select Departement</option>
                                    @foreach ($departements as $id => $name)
                                        <option value="{{ $id }}" @selected(old('departement_id', $document->departement_id) == $id)>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('departement_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Original Document</label>
                                        <div class="d-flex align-items-center">
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="original_document" id="originalYes" value="1"
                                                    @checked(old('original_document', (int) $document->original_document) == 1)>
                                                <label class="form-check-label" for="originalYes">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="original_document" id="originalNo" value="0"
                                                    @checked(old('original_document', (int) $document->original_document) == 0)>
                                                <label class="form-check-label" for="originalNo">No</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Copy Document</label>
                                        <div class="d-flex align-items-center">
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="copy_document" id="copyYes" value="1"
                                                    @checked(old('copy_document', (int) $document->copy_document) == 1)>
                                                <label class="form-check-label" for="copyYes">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="copy_document" id="copyNo" value="0"
                                                    @checked(old('copy_document', (int) $document->copy_document) == 0)>
                                                <label class="form-check-label" for="copyNo">No</label>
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
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="issuer" class="form-label">Penerbit</label>
                                        <input type="text"
                                            class="form-control rounded-input @error('issuer') is-invalid @enderror"
                                            id="issuer" name="issuer"
                                            value="{{ old('issuer', $document->histories->issuer) }}">
                                        @error('issuer')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="document_date" class="form-label">Document Date</label>
                                        <input type="date"
                                            class="form-control rounded-input @error('document_date') is-invalid @enderror"
                                            id="document_date" name="document_date"
                                            value="{{ old('document_date', $document->histories->document_date?->format('Y-m-d')) }}">
                                        @error('document_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="certificate_number" class="form-label">Certificate Number</label>
                                <input type="text"
                                    class="form-control rounded-input @error('certificate_number') is-invalid @enderror"
                                    id="certificate_number" name="certificate_number"
                                    value="{{ old('certificate_number', $document->histories->certificate_number) }}">
                                @error('certificate_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="validity_period" class="form-label">Masa Berlaku</label>
                                        <input type="number"
                                            class="form-control rounded-input @error('validity_period') is-invalid @enderror"
                                            id="validity_period" name="validity_period"
                                            value="{{ old('validity_period', $document->histories->validity_period) }}">
                                        @error('validity_period')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="validity_unit" class="form-label">Satuan</label>
                                        <select name="validity_unit" id="validity_unit"
                                            class="form-select select2 rounded-input @error('validity_unit') is-invalid @enderror">
                                            <option value=""> -- Select --</option>
                                            @foreach (['Day', 'Week', 'Month', 'Year'] as $unit)
                                                <option value="{{ $unit }}" @selected(old('validity_unit', $document->histories->validity_unit) === $unit)>
                                                    {{ $unit }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('validity_unit')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="due_date" class="form-label">Due Date</label>
                                        <input type="date"
                                            class="form-control rounded-input @error('due_date') is-invalid @enderror"
                                            id="due_date" name="due_date"
                                            value="{{ old('due_date', $document->histories->due_date?->format('Y-m-d')) }}">
                                        @error('due_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="reminder" class="form-label">Reminder</label>
                                        <input type="date"
                                            class="form-control rounded-input @error('reminder') is-invalid @enderror"
                                            id="reminder" name="reminder"
                                            value="{{ old('reminder', $document->histories->reminder?->format('Y-m-d')) }}">
                                        @error('reminder')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row justify-content-start gap-3 mt-2">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('documents.index') }}" class="btn btn-light">Cancel</a>
                            </div>

                            {{-- <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('documents.index') }}" class="btn btn-light">Cancel</a> --}}
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
