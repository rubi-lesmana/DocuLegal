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
        <form action="{{ route('documents.store') }}" method="POST">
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
                                <input type="text" class="form-control rounded-input" id="name" name="name"
                                    placeholder="Enter Document Name" value="{{ old('name') }}" required>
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
                                                    name="original_document" id="vehicleYes" value="1">
                                                <label class="form-check-label" for="vehicleYes">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0 me-2" type="radio"
                                                    name="original_document" id="vehicleNo" value="0" checked>
                                                <label class="form-check-label" for="vehicleNo">No</label>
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
                                                    name="copy_document" id="vehicleYes" value="1">
                                                <label class="form-check-label" for="vehicleYes">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline ps-0">
                                                <input class="form-check-input ms-0" type="radio" name="copy_document"
                                                    id="vehicleNo" value="0" checked>
                                                <label class="form-check-label" for="vehicleNo">No</label>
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
                                        <input type="text" class="form-control rounded-input" id="issuer"
                                            name="issuer" rows="4" placeholder="Penerbit"
                                            value="{{ old('issuer') }}">
                                        @error('issuer')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="document_date" class="form-label">Document Date</label>
                                        <input type="date" class="form-control rounded-input" id="document_date"
                                            name="document_date" placeholder="Document Date"
                                            value="{{ old('document_date') }}">
                                        @error('document_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="certificate_number" class="form-label">Certificate Number</label>
                                <input type="text" class="form-control rounded-input" id="certificate_number"
                                    name="certificate_number" rows="4" placeholder="Certificate Number"
                                    value="{{ old('certificate_number') }}">
                                @error('certificate_number')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="validity_period" class="form-label">Masa Berlaku <code>*Ex : 1
                                                Year</code> </label>
                                        <input type="number" class="form-control rounded-input" id="validity_period"
                                            name="validity_period" rows="4" placeholder="Masa Berlaku"
                                            value="{{ old('validity_period') }}">
                                        @error('validity_period')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="validity_unit" class="form-label"></label>
                                        <select name="validity_unit" id="validity_unit"
                                            class="form-select select2 rounded-input">
                                            <option value=""> -- Select --</option>
                                            <option value="Day">Day</option>
                                            <option value="Week">Week</option>
                                            <option value="Month">Month</option>
                                            <option value="Year">Year</option>
                                        </select>
                                        @error('validity_unit')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="due_date" class="form-label">Due Date</label>
                                        <input type="date" class="form-control rounded-input" id="due_date"
                                            name="due_date" placeholder="Due Date" value="{{ old('due_date') }}">
                                        @error('due_date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="reminder" class="form-label">Reminder</label>
                                        <input type="date" class="form-control rounded-input" id="reminder"
                                            name="reminder" placeholder="Reminder" value="{{ old('reminder') }}">
                                        @error('reminder')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Submit</button>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
