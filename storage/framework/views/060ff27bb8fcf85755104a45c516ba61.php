<div class="modal fade sheet" id="newSheet" tabindex="-1" aria-labelledby="newSheetTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newSheetTitle">Create new</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <a href="<?php echo e(route('documents.create', 'invoices')); ?>" class="new-choice t-invoice">
                    <span class="type-icon"><i class="bx bx-receipt"></i></span>
                    <span><strong>Invoice</strong><small>Bill the customer after the job</small></span>
                    <i class="bx bx-chevron-right chev"></i>
                </a>
                <a href="<?php echo e(route('documents.create', 'quotations')); ?>" class="new-choice t-quotation">
                    <span class="type-icon"><i class="bx bx-file"></i></span>
                    <span><strong>Quotation</strong><small>Price estimate before the job</small></span>
                    <i class="bx bx-chevron-right chev"></i>
                </a>
                <a href="<?php echo e(route('documents.create', 'warranty')); ?>" class="new-choice t-warranty mb-0">
                    <span class="type-icon"><i class="bx bx-shield-quarter"></i></span>
                    <span><strong>Warranty Card</strong><small>Unit &amp; compressor warranty</small></span>
                    <i class="bx bx-chevron-right chev"></i>
                </a>
            </div>
        </div>
    </div>
</div>
<?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/partials/new-sheet.blade.php ENDPATH**/ ?>