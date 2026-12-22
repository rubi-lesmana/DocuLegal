@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-clock-alert"></i>
                </span> Document Renewal Management
            </h3>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col">
                        <h4 class="card-title">List Data Document</h4>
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
                                    <th>Departement</th>
                                    <th>Publisher</th>
                                    <th>Expiry Date</th>
                                    <th>Days Left</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documents as $document)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-wrap">{{ $document->name }}</td>
                                        <td>{{ $document->departement?->id_departement }}</td>
                                        <td class="text-wrap">{{ $document->currentPeriod->publisher?->name }}</td>
                                        <td>{{ $document->currentPeriod->expiry_text }}</td>
                                        <td>{{ $document->currentPeriod->days_left_text }}</td>
                                        <td>
                                            @if ($document->currentPeriod->activeRenewal)
                                                <span
                                                    class="badge bg-info">{{ ucfirst($document->currentPeriod->activeRenewal->status) }}</span>
                                            @else
                                                <button type="button" class="btn btn-sm btn-custom btn-gradient-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#startRenewal{{ $document->id_document }}">
                                                    Renewal
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    {{-- Modal Start Renewal --}}
                                    <div class="modal fade" id="startRenewal{{ $document->id_document }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Start Renewal</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="card-title">
                                                                <div>Process Renewal Document :</div>
                                                                <small class="text-muted">{{ $document->name }}</small>
                                                            </div>
                                                            <form
                                                                action="{{ route('renewals.store', $document->id_document) }}"
                                                                method="POST">
                                                                @csrf
                                                                <div class="form-group">
                                                                    <label for="date_start{{ $document->id_document }}"
                                                                        class="form-label">Start Date</label>
                                                                    <input type="date" class="form-control rounded-input"
                                                                        id="date_start{{ $document->id_document }}"
                                                                        name="date_start"
                                                                        value="{{ old('date_start', now()->format('Y-m-d')) }}"
                                                                        required>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="date_estimated{{ $document->id_document }}"
                                                                        class="form-label">Estimated Finish Date</label>
                                                                    <input type="date" class="form-control rounded-input"
                                                                        id="date_estimated{{ $document->id_document }}"
                                                                        name="date_estimated" required>
                                                                </div>
                                                                <button type="submit"
                                                                    class="btn btn-primary">Process</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Modal End Renewal --}}
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
