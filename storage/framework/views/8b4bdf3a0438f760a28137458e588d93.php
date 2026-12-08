<?php $__env->startSection('actions'); ?>
    <button type="button" class="btn btn-primary" data-price-edit='{"id":null,"name":"","price":null,"unit":""}'>
        <i class="bx bx-plus"></i><span class="d-none d-sm-inline">Add item</span>
    </button>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <p class="text-muted mb-3">Common jobs and parts. Add them to an invoice or quotation in one tap.</p>

    <div class="card card-list">
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <button type="button" class="doc-row"
                    data-price-edit="<?php echo e(json_encode($item->only('id', 'name', 'price', 'unit'))); ?>">
                <span class="doc-ico"><i class="bx bx-purchase-tag-alt"></i></span>
                <span class="doc-main"><strong><?php echo e($item->name); ?></strong>
                    <small><?php echo e($item->unit ? 'per '.$item->unit : 'per job / piece'); ?></small></span>
                <span class="doc-amt"><strong><?php echo e($item->price !== null ? money($item->price) : 'Ask price'); ?></strong><small>Tap to edit</small></span>
            </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <div class="icon"><i class="bx bx-purchase-tag-alt"></i></div>
                <h5>Price list is empty</h5>
                <p class="mb-0">Add the jobs and parts you charge for most.</p>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<div class="modal fade sheet" id="priceEdit" tabindex="-1" aria-labelledby="priceEditTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" id="priceEditForm" data-store="<?php echo e(route('price-items.store')); ?>" data-update="<?php echo e(url('price-list')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="_method" value="POST">
            <div class="modal-header">
                <h5 class="modal-title" id="priceEditTitle">Price list item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="pe-name">Name</label>
                    <textarea class="form-control" id="pe-name" name="name" rows="2" required></textarea>
                </div>
                <div class="row g-2">
                    <div class="col-7">
                        <label class="form-label" for="pe-price">Price (<?php echo e(setting('currency')); ?>)</label>
                        <input type="number" class="form-control" id="pe-price" name="price" min="0" step="any" inputmode="decimal" placeholder="Leave empty to type later">
                    </div>
                    <div class="col-5">
                        <label class="form-label" for="pe-unit">Unit (opt.)</label>
                        <input class="form-control" id="pe-unit" name="unit" placeholder="Meter">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link text-danger me-auto" id="pe-delete" hidden><i class="bx bx-trash"></i> Delete</button>
                <button type="submit" class="btn btn-primary px-4"><i class="bx bx-check"></i> Save</button>
            </div>
        </form>
    </div>
</div>
<form method="POST" id="priceDeleteForm" hidden><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?></form>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Price List', 'subtitle' => 'Common jobs & parts'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/price-items/index.blade.php ENDPATH**/ ?>