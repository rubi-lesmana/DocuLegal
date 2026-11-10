@foreach ($data as $departement)
    <div class="modal fade" id="delete_departement{{ $departement->id_departement }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel-2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Delete Departement</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="forms-sample"
                        action="{{ route('departements.destroy', $departement->id_departement) }}" method="POST">
                        @method('DELETE')
                        @csrf

                        <div class="card">
                            <div class="card-body">

                                @if ($departement->employees_count > 0)
                                    <p>Departement cannot be deleted because it is still used by employees.</p>
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                @else
                                    <p>Are you sure want to delete <b>Departement {{ $departement->id_departement }} -
                                            {{ $departement->name }}</button> ? </p>
                                    <button type="submit" class="btn btn-gradient-primary me-2">Delete</button>
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                @endif

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- End Modal --}}
@endforeach
