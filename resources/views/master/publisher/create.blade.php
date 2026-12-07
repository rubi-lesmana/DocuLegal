<div class="modal fade" id="add_publisher" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel-2">Add Publisher</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="forms-sample" action="{{ route('publishers.store') }}" method="POST">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="id_publisher">Publisher ID</label>
                                <input type="text"
                                    class="form-control rounded-input @error('id_publisher') is-invalid @enderror"
                                    id="id_publisher" name="id_publisher" placeholder="Publisher ID"
                                    value="{{ old('id_publisher', $nextId) }}" readonly>
                                @error('id_publisher')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control rounded-input" id="name" name="name"
                                    placeholder="name"
                                    @error('name') is-invalid                              
                                         @enderror
                                    value="{{ old('name') }}">
                            </div>
                            <div class="form-group">
                                <label for="is_active">Status</label>
                                <select class="form-control form-control-sm rounded-input" id="is_active"
                                    name="is_active">
                                    <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive
                                    </option>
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
