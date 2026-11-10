@foreach ($data as $employee)
    <div class="modal fade" id="delete_employee{{ $employee->id_employee }}" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel-2" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel-2">Delete Employee</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="forms-sample" action="{{ route('employees.destroy', $employee->id_employee) }}"
                        method="POST">
                        @method('DELETE')
                        @csrf

                        <div class="card">
                            <div class="card-body">
                                <p>Are you sure want to delete <b>Employee {{ $employee->id_employee }} -
                                        {{ $employee->name }}</button> ? </p>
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
