@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-email-outline"></i>
                </span> Email CC
            </h3>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-0">List CC Recipients</h4>
                    </div>
                    <button href="#" class="btn btn-sm btn-gradient-primary" data-bs-toggle="modal"
                        data-bs-target="#add_email_cc">
                        Add Data <i class="mdi mdi-plus-box"></i>
                    </button>
                </div>

                <div class="table-responsive">
                    <table id="order-listing" class="table table-hover">
                        <thead>
                            <tr>
                                <th>No #</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Departement</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $emailCc)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-wrap">{{ $emailCc->employee?->name ?? '-' }}</td>
                                    <td>{{ $emailCc->employee?->email ?? '-' }}</td>
                                    <td>{{ $emailCc->employee?->departement?->name ?? '-' }}</td>
                                    <td>
                                        @if ($emailCc->is_active)
                                            <label class="badge badge-pill badge-outline-success">Active</label>
                                        @else
                                            <label class="badge badge-pill badge-outline-secondary">Inactive</label>
                                        @endif

                                        @if ($emailCc->employee_inactive)
                                            <small class="text-danger d-block">Employee inactive, CC not sent</small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="d-none">Edit</span>
                                        <a href="#"
                                            class="btn btn-gradient-success btn-rounded btn-icon position-relative"
                                            data-bs-toggle="modal" data-bs-target="#edit_email_cc{{ $emailCc->id }}"
                                            title="Edit">
                                            <i
                                                class="mdi mdi-pencil position-absolute top-50 start-50 translate-middle"></i>
                                        </a>

                                        <span class="d-none">Delete</span>
                                        <a href="#"
                                            class="btn btn-gradient-danger btn-rounded btn-icon position-relative"
                                            data-bs-toggle="modal" data-bs-target="#delete_email_cc{{ $emailCc->id }}"
                                            title="Edit">
                                            <i
                                                class="mdi mdi-delete position-absolute top-50 start-50 translate-middle"></i>
                                        </a>

                                        {{-- <span class="d-none">Delete</span>
                                        <form action="#" method="POST" class="d-inline"
                                            onsubmit="return confirm('Remove this employee from the CC list?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-gradient-danger btn-rounded btn-icon position-relative"
                                                title="Delete">
                                                <i
                                                    class="mdi mdi-delete position-absolute top-50 start-50 translate-middle"></i>
                                            </button>
                                        </form> --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @include('setting.email-cc.create')
                    @include('setting.email-cc.update')
                    @include('setting.email-cc.delete')
                </div>
            </div>
        </div>
    </div>
@endsection
