@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-recycle"></i>
                </span> Renewal List
            </h3>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col mb-3">
                        <div class="card-title">
                            List Data Renewal
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="dropdown mb-3">
                            <button class="btn btn-gradient-primary dropdown-toggle" type="button" id="renewalStatusFilter"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-filter-variant"></i> Status: {{ $statusLabel }}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="renewalStatusFilter">
                                <h6 class="dropdown-header">Filter by Status</h6>
                                <a class="dropdown-item {{ $status ? '' : 'active' }}"
                                    href="{{ route('renewals.index') }}">All</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item {{ $status === 'IN_PROGRESS' ? 'active' : '' }}"
                                    href="{{ route('renewals.index', ['status' => 'IN_PROGRESS']) }}">In Progress</a>
                                <a class="dropdown-item {{ $status === 'COMPLETED' ? 'active' : '' }}"
                                    href="{{ route('renewals.index', ['status' => 'COMPLETED']) }}">Completed</a>
                                <a class="dropdown-item {{ $status === 'CANCELED' ? 'active' : '' }}"
                                    href="{{ route('renewals.index', ['status' => 'CANCELED']) }}">Canceled</a>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="table-responsive">
                    <table id="order-listing" class="table table-hover">
                        <thead>
                            <tr>
                                <th>Document</th>
                                <th>Dept</th>
                                <th>Status</th>
                                <th>Started</th>
                                <th>Estimated</th>
                                <th>Completed</th>
                                <th>New Period</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($renewals as $renewal)
                                <tr>
                                    <td class="wrap-text">
                                        {{ $renewal->oldPeriod->document->name }}
                                        <small
                                            class="text-muted d-block">{{ $renewal->oldPeriod->document->id_document }}</small>
                                    </td>
                                    <td>{{ $renewal->oldPeriod->document->departement?->id_departement ?? '-' }}</td>
                                    <td><span
                                            class="badge {{ $renewal->status_badge }}">{{ $renewal->status_label }}</span>
                                    </td>
                                    <td data-order="{{ $renewal->date_start?->format('Y-m-d') }}">
                                        {{ $renewal->date_start?->format('d-m-Y') ?? '-' }}</td>
                                    <td data-order="{{ $renewal->date_estimated?->format('Y-m-d') }}">
                                        {{ $renewal->date_estimated?->format('d-m-Y') ?? '-' }}</td>
                                    <td data-order="{{ $renewal->completed_at?->format('Y-m-d') }}">
                                        {{ $renewal->completed_at?->format('d-m-Y') ?? '-' }}</td>
                                    <td>{{ $renewal->newPeriod?->id_document_period ?? '-' }}</td>
                                    <td>
                                        <span class="d-none">Completed Renewal</span>

                                        <a href="{{ route('renewals.complete.create', $renewal) }}"
                                            class="btn btn-gradient-success btn-rounded btn-icon position-relative {{ $renewal->is_open ? '' : 'disabled' }}"
                                            title="Completed Renewal"
                                            @if (!$renewal->is_open) aria-disabled="true" tabindex="-1" @endif>
                                            <i class="mdi mdi-check position-absolute top-50 start-50 translate-middle"></i>
                                        </a>

                                        <span class="d-none">Cancel</span>

                                        <button type="button"
                                            class="btn btn-gradient-danger btn-rounded btn-icon position-relative"
                                            data-bs-toggle="modal" data-bs-target="#cancel_renewal" title="Cancel Renewal"
                                            data-action="{{ route('renewals.cancel', $renewal) }}"
                                            data-document="{{ $renewal->oldPeriod->document->name }}"
                                            @disabled(!$renewal->is_open)>
                                            <i class="mdi mdi-close position-absolute top-50 start-50 translate-middle"></i>
                                        </button>

                                        <span class="d-none">Show Detail</span>

                                        <a type="button" href="{{ route('renewals.show', $renewal) }}"
                                            class="btn btn-gradient-info btn-rounded btn-icon position-relative"
                                            title="Show Detail">
                                            <i class="mdi mdi-eye position-absolute top-50 start-50 translate-middle"></i>
                                        </a>

                                        {{-- <a href="{{ route('renewals.show', $renewal) }}"
                                            class="btn btn-sm btn-outline-primary">Detail</a> --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @include('renewal.modal.canceled')
                </div>
            </div>
        </div>
    </div>
@endsection
