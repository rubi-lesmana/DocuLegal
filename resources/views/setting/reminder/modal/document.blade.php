<div class="modal fade" id="document" tabindex="-1" aria-labelledby="documentLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="documentLabel">Search Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="order-listing" class="table table-hover dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Document ID</th>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($documents as $document)
                                        <tr>
                                            <td data-label="Document ID">{{ $document->id_document }}</td>
                                            <td data-label="Name">{{ $document->name }}</td>
                                            <td data-label="Department">{{ $document->departement?->id_departement }}
                                            </td>
                                            <td data-label="Action">
                                                <button type="button"
                                                    class="btn btn-gradient-primary btn-sm btn-custom select-document"
                                                    data-id="{{ $document->id_document }}"
                                                    data-name="{{ $document->name }}" data-bs-dismiss="modal">
                                                    Select
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
