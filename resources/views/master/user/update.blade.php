@foreach ($data as $user)
    <div class="modal fade" id="edit_user{{ $user->id }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel-2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Update User</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="forms-sample" action="{{ route('users.update', $user->id) }}" method="POST">
                        @method('PUT')
                        @csrf
                        <div class="card">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Name"
                                        @error('name') is-invalid                              
                                     @enderror
                                        value="{{ old('name', $user->name) }}">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control" id="email" name="email"
                                        placeholder="Email"
                                        @error('email') is-invalid                              
                                     @enderror
                                        value="{{ old('email', $user->email) }}">
                                </div>

                                <div class="form-group">
                                    <label for="departement_id">Departement</label>
                                    <select class="form-control form-control-sm" name="departement_id"
                                        id="departement_id">
                                        <option value="">-- Select Departement --</option>
                                        @foreach ($departements as $id => $name)
                                            <option value="{{ $id }}"
                                                {{ old('departement_id', $user->departement_id) == $id ? 'selected' : '' }}>
                                                {{ $id . ' - ' . $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="role">Role</label>
                                    <select class="form-control form-control-sm" name="role" id="role">
                                        <option value="">-- Select Role --</option>
                                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                                        <option value="user" @selected(old('role', $user->role) === 'user')>User</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- End Modal --}}
@endforeach
