<div class="modal fade" id="add_email_cc" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel-2">Add Employee</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('email-cc.store') }}" method="POST">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="employee_id" class="form-label">Employee</label>
                                <select name="employee_id" id="employee_id"
                                    class="form-select form-control rounded-input" required>
                                    <option value="">- Select employee -</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id_employee }}"
                                            {{ old('employee_id') === $employee->id_employee ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                            ({{ $employee->departement?->name ?? '-' }})
                                            - {{ $employee->email }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Only active employees that are not in the CC list
                                    yet.</small>
                            </div>
                            <div class="form-group">
                                <label for="is_active" class="form-label">Status</label>
                                <select name="is_active" id="is_active" class="form-select form-control rounded-input">
                                    <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                            <a href="{{ route('email-cc.index') }}" class="btn btn-light">Cancel</a>
                        </div>
                    </div>


                </form>
            </div>
        </div>
    </div>
</div>
