@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-bell"></i>
                </span> Document Notification Setting
            </h3>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col">
                        <h4 class="card-title">List Data Document Notification</h4>
                    </div>
                    <div class="col-auto">
                        <a type="button" class="btn btn-primary btn-sm"
                            href="{{ route('document-notifications.create') }}">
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

                    <div class="col-12 table-responsive">
                        <table id="order-listing" class="table table-hover dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No #</th>
                                    <th>Document</th>
                                    <th>Department</th>
                                    <th>Reminder Start</th>
                                    <th>Reminder Interval</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $reminder)
                                    <tr>
                                        <td data-label="No #">{{ $loop->iteration }}</td>
                                        <td data-label="Document" class="text-wrap">{{ $reminder->document->name }}</td>
                                        <td data-label="Department">{{ $reminder->document->departement->id_departement }}
                                        </td>
                                        <td data-label="Reminder Start">{{ $reminder->reminder_start_days . ' days' }}</td>
                                        <td data-label="Reminder Interval">{{ $reminder->reminder_interval_days . ' days' }}
                                        </td>
                                        <td data-label="Status">
                                            @if ($reminder->is_active)
                                                <span class="badge badge-outline-success badge-pill">Active</span>
                                            @else
                                                <span class="badge badge-outline-danger badge-pill">Inactive</span>
                                            @endif
                                        </td>
                                        <td data-label="Actions">
                                            <span class="d-none">Edit</span>

                                            <a href="{{ route('document-notifications.edit', $reminder->document_id) }}"
                                                type="button"
                                                class="btn btn-gradient-success btn-rounded btn-icon position-relative"
                                                title="Edit">
                                                <i
                                                    class="mdi mdi-pencil-outline position-absolute top-50 start-50 translate-middle"></i>
                                            </a>

                                            <span class="d-none">Delete</span>

                                            <a type="button"
                                                class="btn btn-gradient-danger btn-rounded btn-icon position-relative"
                                                data-bs-toggle="modal"
                                                data-bs-target="#delete_reminder{{ $reminder->document_id }}"
                                                title="Delete">
                                                <i
                                                    class="mdi mdi-delete-outline position-absolute top-50 start-50 translate-middle"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Modal --}}
                        @include('setting.reminder.delete')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
