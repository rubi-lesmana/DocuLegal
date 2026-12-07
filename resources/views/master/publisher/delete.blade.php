@foreach ($data as $publisher)
    <div class="modal fade" id="delete_publisher{{ $publisher->id_publisher }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel-2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Delete Publisher</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="forms-sample" action="{{ route('publishers.destroy', $publisher->id_publisher) }}"
                        method="POST">
                        @method('DELETE')
                        @csrf

                        <div class="card">
                            <div class="card-body">
                                <p>Are you sure want to delete <b>Publisher {{ $publisher->id_publisher }} -
                                        {{ $publisher->name }}</button> ? </p>
                                <button type="submit" class="btn btn-gradient-primary me-2">Delete</button>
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
