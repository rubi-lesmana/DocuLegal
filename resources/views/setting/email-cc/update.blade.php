@foreach ($data as $emailCc)
    <div class="modal fade" id="edit_email_cc{{ $emailCc->id }}" tabindex="-1" role="dialog"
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
                    <div class="card">
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('email-cc.update', $emailCc) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label class="form-label">Employee</label>
                                    <input type="text" class="form-control rounded-input"
                                        value="{{ $emailCc->employee?->name }} ({{ $emailCc->employee?->departement?->id_departement ?? '-' }}) - {{ $emailCc->employee?->email }}"
                                        readonly>
                                    <small class="text-muted">The employee cannot be changed. Remove and add
                                        again to
                                        replace.</small>
                                </div>
                                <div class="form-group">
                                    <label for="is_active" class="form-label">Status</label>
                                    <select name="is_active" id="is_active"
                                        class="form-select form-control rounded-input">
                                        <option value="1"
                                            {{ (string) old('is_active', (int) $emailCc->is_active) === '1' ? 'selected' : '' }}>
                                            Active</option>
                                        <option value="0"
                                            {{ (string) old('is_active', (int) $emailCc->is_active) === '0' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-gradient-primary me-2">Update</button>
                                <a href="{{ route('email-cc.index') }}" class="btn btn-light">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
