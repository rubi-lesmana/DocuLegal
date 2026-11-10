@foreach ($data as $employee)
    <div class="modal fade" id="edit_employee{{ $employee->id_employee }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel-2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Update Employee</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="forms-sample" action="{{ route('employees.update', $employee->id_employee) }}"
                        method="POST">
                        @method('PUT')
                        @csrf
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group mb-3">
                                            <label for="id_employee">Employee ID</label>
                                            <input type="text"
                                                class="form-control @error('id_employee') is-invalid @enderror"
                                                id="id_employee" name="id_employee" placeholder="Employee ID" readonly
                                                value="{{ old('id_employee', $employee->id_employee) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group mb-3 ps-md-4">
                                            <label for="is_active" class="d-block">Status</label>
                                            <div class="form-check form-switch pt-2">
                                                <input type="hidden" name="is_active" value="0">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    name="is_active" id="is_active" value="1"
                                                    {{ old('is_active', $employee->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active" id="statusLabel">
                                                    {{ old('is_active', $employee->is_active) ? 'Active' : 'Inactive' }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Name"
                                        @error('name') is-invalid                              
                                     @enderror
                                        value="{{ old('name', $employee->name) }}">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control" id="email" name="email"
                                        placeholder="Email"
                                        @error('email') is-invalid                              
                                     @enderror
                                        value="{{ old('email', $employee->email) }}">
                                </div>

                                <div class="form-group">
                                    <label for="departement_id">Departement</label>
                                    <select class="form-control form-control-sm" name="departement_id"
                                        id="departement_id">
                                        <option value="">-- Select Departement --</option>
                                        @foreach ($departements as $id => $name)
                                            <option value="{{ $id }}"
                                                {{ old('departement_id', $employee->departement_id) == $id ? 'selected' : '' }}>
                                                {{ $id . ' - ' . $name }}
                                            </option>
                                        @endforeach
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

@push('scripts')
    <script>
        document.getElementById('is_active').addEventListener('change', function() {
            document.getElementById('statusLabel').textContent = this.checked ? 'Active' : 'Inactive';
        });
    </script>
@endpush
