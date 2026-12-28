<div class="modal fade" id="cancel_renewal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel-2"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel-2">Cancel Renewal</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="forms-sample" method="POST">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <p>Cancel this renewal process? The reminder will be reactivated.</p>
                            <div class="form-group">
                                <label for="cancel_notes" class="form-label">Reason <code>*Optional</code></label>
                                <textarea class="form-control rounded-input" id="cancel_notes" name="notes" rows="2"></textarea>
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
<div class="modal fade" id="cancel_renewal" tabindex="-1" role="dialog" aria-labelledby="cancelRenewalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelRenewalLabel">Cancel Renewal</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="forms-sample" method="POST">
                    @csrf
                    <div class="card">
                        <div class="card-body">
                            <p>
                                Cancel the renewal process for <b class="cancel-document"></b>?
                                The reminder will be reactivated.
                            </p>
                            <div class="form-group">
                                <label for="cancel_notes" class="form-label">Reason <code>*Optional</code></label>
                                <textarea class="form-control rounded-input" id="cancel_notes" name="notes" rows="2" maxlength="1000"></textarea>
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('cancel_renewal');

            modal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                if (!button) return;

                const form = modal.querySelector('form');
                form.action = button.dataset.action;
                form.querySelector('textarea[name=notes]').value = '';
                modal.querySelector('.cancel-document').textContent = button.dataset.document;
            });
        });
    </script>
@endpush
