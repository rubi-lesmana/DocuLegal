<div class="modal fade" id="publisher" tabindex="-1" aria-labelledby="publisherLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="publisherLabel">Search Publisher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="order-listing" class="table table-hover dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Publisher ID</th>
                                        <th>Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($publishers as $publisher)
                                        <tr>
                                            <td data-label="Publisher ID">{{ $publisher->id_publisher }}</td>
                                            <td class="text-wrap" data-label="Name">{{ $publisher->name }}</td>
                                            <td data-label="Action">
                                                <button type="button"
                                                    class="btn btn-gradient-primary btn-sm btn-custom select-publisher"
                                                    data-id="{{ $publisher->id_publisher }}"
                                                    data-name="{{ $publisher->name }}" data-bs-dismiss="modal">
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
