@foreach ($data as $document)
    <div class="modal fade" id="delete_document{{ $document->id_document }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel-2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Delete Document</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="forms-sample" action="{{ route('documents.destroy', $document->id_document) }}"
                        method="POST">
                        @method('DELETE')
                        @csrf

                        <div class="card">
                            <div class="card-body">
                                <p>Are you sure want to delete <b>Document {{ $document->id_document }} -
                                        {{ $document->name }}</button> ? </p>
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
