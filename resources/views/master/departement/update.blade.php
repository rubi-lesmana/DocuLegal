@foreach ($data as $departement)
    <div class="modal fade" id="edit_departement{{ $departement->id_departement }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel-2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Update Departement</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="forms-sample" action="{{ route('departements.update', $departement->id_departement) }}"
                        method="POST">
                        @method('PUT')
                        @csrf

                        <div class="card">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="id_departement">Departement ID</label>
                                    <input type="text" class="form-control" id="id_departement" name="id_departement"
                                        placeholder="Departement ID" readonly
                                        @error('id_departement') is-invalid                              
                                     @enderror
                                        value="{{ old('id_departement', $departement->id_departement) }}">
                                </div>
                                <div class="form-group">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Name"
                                        @error('name') is-invalid                              
                                     @enderror
                                        value="{{ old('name', $departement->name) }}">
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
