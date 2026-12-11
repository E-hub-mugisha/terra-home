{{-- One shared confirmation dialog; forms opt in with data-confirm="message". See resources/js/admin.js. --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body p-4 text-center">
                <span class="icon-circle icon-circle-danger mb-3"><i class="bi bi-trash3"></i></span>
                <h2 class="h5 mb-2" id="confirmModalTitle">Are you sure?</h2>
                <p class="text-body-secondary small mb-0" data-confirm-text></p>
            </div>
            <div class="modal-footer border-0 pt-0 px-4 pb-4 d-grid gap-2" style="grid-template-columns: 1fr 1fr">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" data-confirm-ok>Delete</button>
            </div>
        </div>
    </div>
</div>
