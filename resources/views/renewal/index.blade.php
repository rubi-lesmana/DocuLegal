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
                <div class="mb-3">
                    <a href="{{ route('renewals.index') }}"
                        class="btn btn-sm {{ $status ? 'btn-outline-primary' : 'btn-primary' }}">All</a>
                    <a href="{{ route('renewals.index', ['status' => 'IN_PROGRESS']) }}"
                        class="btn btn-sm {{ $status === 'IN_PROGRESS' ? 'btn-primary' : 'btn-outline-primary' }}">In
                        Progress</a>
                    <a href="{{ route('renewals.index', ['status' => 'COMPLETED']) }}"
                        class="btn btn-sm {{ $status === 'COMPLETED' ? 'btn-primary' : 'btn-outline-primary' }}">Completed</a>
                    <a href="{{ route('renewals.index', ['status' => 'CANCELED']) }}"
                        class="btn btn-sm {{ $status === 'CANCELED' ? 'btn-primary' : 'btn-outline-primary' }}">Cancelled</a>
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

                                        <a href="#" type="button"
                                            class="btn btn-gradient-success btn-rounded btn-icon position-relative"
                                            title="Completed Renewal">
                                            <i class="mdi mdi-check position-absolute top-50 start-50 translate-middle"></i>
                                        </a>

                                        <span class="d-none">Cancel</span>

                                        <a href="#" type="button"
                                            class="btn btn-gradient-danger btn-rounded btn-icon position-relative"
                                            title="Cancel Renewal">
                                            <i class="mdi mdi-close position-absolute top-50 start-50 translate-middle"></i>
                                        </a>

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
                </div>
            </div>
        </div>
    </div>
@endsection
