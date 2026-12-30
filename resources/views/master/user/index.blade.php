@extends('partials.main')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <div class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-account-multiple"></i>
                </span> User Management
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">List Data Users</h4>
                <div class="table-responsive mt-4">
                    <table id="order-listing" class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->departement->name ?? 'N/A' }}</td>
                                    <td>{{ $user->role }}</td>
                                    <td>
                                        <span class="d-none">Edit</span>

                                        <a type="button"
                                            class="btn btn-gradient-success btn-rounded btn-icon position-relative"
                                            data-bs-toggle="modal" data-bs-target="#edit_user{{ $user->id }}"
                                            title="Edit">
                                            <i
                                                class="mdi mdi-pencil-outline position-absolute top-50 start-50 translate-middle"></i>
                                        </a>
                                        <span class="d-none">Delete</span>

                                        <a type="button"
                                            class="btn btn-gradient-danger btn-rounded btn-icon position-relative"
                                            data-bs-toggle="modal" data-bs-target="#delete_user{{ $user->id }}"
                                            title="Delete">
                                            <i
                                                class="mdi mdi-delete-outline position-absolute top-50 start-50 translate-middle"></i>
                                        </a>
                                        {{-- <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure?')">Delete</button>
                                        </form> --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @include('master.user.update')
                    @include('master.user.delete')
                </div>
            </div>
        </div>
    </div>
@endsection
