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
                        <table id="order-listing" class="table table-hover dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No #</th>
                                    <th>Document</th>
                                    <th>Issuer</th>
                                    <th>Certificate</th>
                                    <th>Due Date</th>
                                    <th>Reminder</th>
                                    <th>Department</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $document)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-wrap" data-label="Document">{{ $document->name }}</td>
                                        <td>{{ $document->histories->issuer }}</td>
                                        <td>{{ $document->histories->certificate_number }}</td>
                                        <td>{{ $document->histories->due_date?->format('d-m-Y') }}</td>
                                        <td>{{ $document->histories->reminder?->format('d-m-Y') }}</td>
                                        <td>{{ $document->departement->id_departement }}</td>
                                        <td>
                                            <span class="d-none">Edit</span>

                                            <a href="{{ route('documents.edit', $document->id_document) }}" type="button"
                                                class="btn btn-gradient-success btn-rounded btn-icon position-relative"
                                                title="Edit">
                                                <i
                                                    class="mdi mdi-pencil-outline position-absolute top-50 start-50 translate-middle"></i>
                                            </a>
                                            {{-- <span class="d-none">Delete</span>

                                            <a type="button"
                                                class="btn btn-gradient-danger btn-rounded btn-icon position-relative"
                                                title="Delete">
                                                <i
                                                    class="mdi mdi-delete-outline position-absolute top-50 start-50 translate-middle"></i>
                                            </a> --}}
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
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
