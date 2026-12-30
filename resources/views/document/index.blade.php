@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-folder"></i>
                </span> Document Management
            </h3>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col">
                        <h4 class="card-title">List Data Document</h4>
                    </div>
                    <div class="col-auto">
                        <form method="GET" action="{{ route('documents.index') }}">
                            <select name="departement" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Departements</option>
                                @foreach ($departements as $departement)
                                    <option value="{{ $departement->getKey() }}" @selected((string) $departementId === (string) $departement->getKey())>
                                        {{ $departement->id_departement }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    <div class="col-auto">
                        <a type="button" class="btn btn-primary btn-sm" href="{{ route('documents.create') }}">
                            Add Data<i class=" mdi mdi-plus-box ms-1"></i>
                        </a>
                    </div>
                </div>
                <!-- Modal starts -->
                <div class="row">
                    {{-- Notifikasi Error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- TAMBAHKAN KODE INI: Notifikasi Sukses --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="col-12 table-responsive">
                        <table id="order-listing" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No #</th>
                                    <th>Document</th>
                                    <th>Publisher</th>
                                    <th>Certificate</th>
                                    <th>Expiry Date</th>
                                    <th>Reminder</th>
                                    <th>Department</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $document)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-wrap">{{ $document->name }} <br>
                                            <small
                                                class="fw-semibold text-secondary">{{ '(' . $document->id_document . ')' }}</small>
                                        </td>
                                        <td class="text-wrap">{{ $document->currentPeriod?->publisher->name ?? '-' }}</td>
                                        <td class="text-wrap">{{ $document->currentPeriod?->certificate_no ?? '-' }}</td>
                                        {{-- <td>{{ $document->currentPeriod?->expiry_date?->format('d-m-Y') }}</td> --}}
                                        <td>{{ $document->currentPeriod?->expiry_label }}</td>
                                        <td data-order="{{ $document->reminder_date?->format('Y-m-d') }}">
                                            {{ $document->reminder_date?->format('d-m-Y') ?? '-' }}
                                            {{-- <br><small class="text-muted">{{ $document->reminder_status }}</small> --}}
                                        </td>
                                        <td>{{ $document->departement->id_departement }}</td>
                                        <td>
                                            <span class="d-none">Edit</span>

                                            <a href="{{ route('documents.edit', $document->id_document) }}" type="button"
                                                class="btn btn-gradient-success btn-rounded btn-icon position-relative"
                                                title="Edit">
                                                <i
                                                    class="mdi mdi-pencil-outline position-absolute top-50 start-50 translate-middle"></i>
                                            </a>
                                            <span class="d-none">Delete</span>

                                            <a type="button"
                                                class="btn btn-gradient-danger btn-rounded btn-icon position-relative"
                                                data-bs-toggle="modal"
                                                data-bs-target="#delete_document{{ $document->id_document }}"
                                                title="Delete">
                                                <i
                                                    class="mdi mdi-delete-outline position-absolute top-50 start-50 translate-middle"></i>
                                            </a>
                                            <span class="d-none">Show</span>

                                            <a type="button" href="{{ route('documents.show', $document->id_document) }}"
                                                class="btn btn-gradient-info btn-rounded btn-icon position-relative"
                                                title="Show">
                                                <i
                                                    class="mdi mdi-eye position-absolute top-50 start-50 translate-middle"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Modal --}}
                        @include('document.delete')
                        {{-- End Modal --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
