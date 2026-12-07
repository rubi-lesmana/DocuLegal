@foreach ($data as $publisher)
    <div class="modal fade" id="edit_publisher{{ $publisher->id_publisher }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel-2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Update Publisher</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="forms-sample" action="{{ route('publishers.update', $publisher->id_publisher) }}"
                        method="POST">
                        @method('PUT')
                        @csrf
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="form-group mb-3">
                                            <label for="id_publisher">Publisher ID</label>
                                            <input type="text"
                                                class="form-control @error('id_publisher') is-invalid @enderror"
                                                id="id_publisher" name="id_publisher" placeholder="Publisher ID"
                                                readonly value="{{ old('id_publisher', $publisher->id_publisher) }}">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group mb-3 ps-md-4">
                                            <label for="is_active" class="d-block">Status</label>
                                            <div class="form-check form-switch pt-2">
                                                <input type="hidden" name="is_active" value="0">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    name="is_active" id="is_active_publisher" value="1"
                                                    {{ old('is_active', $publisher->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active_publisher"
                                                    id="statusLabelPublisher">
                                                    {{ old('is_active', $publisher->is_active) ? 'Active' : 'Inactive' }}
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
                                        value="{{ old('name', $publisher->name) }}">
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
        document.getElementById('is_active_publisher').addEventListener('change', function() {
            document.getElementById('statusLabelPublisher').textContent = this.checked ? 'Active' : 'Inactive';
        });
    </script>
@endpush
