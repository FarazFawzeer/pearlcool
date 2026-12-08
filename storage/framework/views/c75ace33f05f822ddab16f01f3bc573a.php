<?php
    $type = $document->type;
    $isWarranty = $type === 'warranty';
    $editing = $document->exists;
    $title = $editing ? 'Edit '.$document->number : 'New '.$meta['label'];
    $back = $editing ? route('documents.show', $document) : route('documents.index', $meta['slug']);
    $val = fn ($field, $default = null) => old($field, $document->{$field} ?? $default);
    $dateVal = fn ($field) => old($field, optional($document->{$field})->format('Y-m-d'));
?>



<?php $__env->startSection('back', $back); ?>
<?php $__env->startSection('body-class', 'no-tabbar'); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" id="docForm" class="t-<?php echo e($type); ?>" novalidate
      action="<?php echo e($editing ? route('documents.update', $document) : route('documents.store', $meta['slug'])); ?>"
      data-type="<?php echo e($type); ?>" data-currency="<?php echo e(setting('currency', 'LKR')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <input type="hidden" name="source_id" value="<?php echo e(old('source_id', $document->source_id)); ?>">

    <?php if($source): ?>
        <div class="link-note mb-3 mt-0">
            <i class="bx bx-link-alt"></i>
            <span>Filled from <?php echo e($source->meta('label')); ?> <a href="<?php echo e(route('documents.show', $source)); ?>"><?php echo e($source->number); ?></a>. Check the details and save.</span>
        </div>
    <?php endif; ?>

    <div class="form-grid">
        <div>
            
            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bx-user"></i> Billed to</h5></div>
                <div class="card-body">
                    <div class="mb-3 customer-suggest">
                        <label class="form-label" for="customer_name">Customer name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="customer_name"
                               name="customer_name" value="<?php echo e($val('customer_name')); ?>" placeholder="e.g. New Torington Bakery"
                               autocomplete="off" autocapitalize="words" required>
                        <div class="suggest-list" id="customerSuggest"></div>
                        <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-5">
                            <label class="form-label" for="customer_phone">Phone <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="tel" class="form-control" id="customer_phone" name="customer_phone" value="<?php echo e($val('customer_phone')); ?>" inputmode="tel" placeholder="07X XXX XXXX">
                        </div>
                        <div class="col-sm-7">
                            <label class="form-label" for="customer_address">Address <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" class="form-control" id="customer_address" name="customer_address" value="<?php echo e($val('customer_address')); ?>" placeholder="Town / address">
                        </div>
                    </div>
                    <div class="form-text mt-2">Only the name is printed on the document, like your current PDFs.</div>
                </div>
            </div>

            
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5 class="section-title"><i class="bx bx-list-ul"></i> <?php echo e($isWarranty ? 'Units covered' : 'Items & work'); ?></h5>
                    <span class="ms-auto text-muted small" id="itemCount"></span>
                </div>
                <div class="card-body">
                    <?php $__errorArgs = ['items'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="alert alert-danger py-2"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div id="items">
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('documents._item', ['i' => $i, 'item' => $item, 'isWarranty' => $isWarranty], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="add-row">
                        <button type="button" class="btn btn-light" data-add-item><i class="bx bx-plus"></i> Add <?php echo e($isWarranty ? 'unit' : 'item'); ?></button>
                        <?php if (! ($isWarranty)): ?>
                            <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#priceSheet"><i class="bx bx-purchase-tag-alt"></i> Price list</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if (! ($isWarranty)): ?>
                <div class="card">
                    <div class="card-header"><h5 class="section-title"><i class="bx bx-note"></i> Note <span class="text-muted fw-normal small">(optional, printed)</span></h5></div>
                    <div class="card-body">
                        <textarea class="form-control" name="notes" rows="2" placeholder="e.g. 3 months service warranty on repair"><?php echo e($val('notes')); ?></textarea>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-aside">
            
            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bx-calendar"></i> Details</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="number"><?php echo e($meta['label']); ?> no.</label>
                        <?php if($editing): ?>
                            <input type="text" class="form-control <?php $__errorArgs = ['number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="number" name="number" value="<?php echo e(old('number', $document->number)); ?>" required>
                            <?php $__errorArgs = ['number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php else: ?>
                            <input type="text" class="form-control bg-light" id="number" value="<?php echo e($nextNumber); ?>" readonly tabindex="-1">
                            <div class="form-text">Given automatically when you save.</div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="issue_date"><?php echo e($isWarranty ? 'Installed / start date' : 'Date'); ?></label>
                        <input type="date" class="form-control <?php $__errorArgs = ['issue_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="issue_date" name="issue_date" value="<?php echo e($dateVal('issue_date')); ?>" required>
                        <?php $__errorArgs = ['issue_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <?php if($type === 'quotation'): ?>
                        <div class="mb-1">
                            <label class="form-label" for="valid_until">Valid until <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="date" class="form-control <?php $__errorArgs = ['valid_until'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="valid_until" name="valid_until" value="<?php echo e($dateVal('valid_until')); ?>">
                            <?php $__errorArgs = ['valid_until'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    <?php endif; ?>

                    <?php if($isWarranty): ?>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label" for="unit_warranty_years">Unit (years)</label>
                                <input type="number" class="form-control" id="unit_warranty_years" name="unit_warranty_years" min="0" max="30" inputmode="numeric" value="<?php echo e($val('unit_warranty_years', 1)); ?>" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="compressor_warranty_years">Compressor (years)</label>
                                <input type="number" class="form-control" id="compressor_warranty_years" name="compressor_warranty_years" min="0" max="30" inputmode="numeric" value="<?php echo e($val('compressor_warranty_years', 5)); ?>" required>
                            </div>
                        </div>
                        <div class="warranty-preview" id="warrantyPreview"></div>
                    <?php endif; ?>
                </div>
            </div>

            
            <?php if (! ($isWarranty)): ?>
                <div class="card">
                    <div class="card-header"><h5 class="section-title"><i class="bx bx-calculator"></i> Summary</h5></div>
                    <div class="card-body py-2">
                        <div class="summary-line"><span>Subtotal</span><strong id="sumSubtotal">0</strong></div>
                        <div class="summary-line">
                            <label for="discount" class="m-0 fw-normal">Discount</label>
                            <input type="number" class="form-control" id="discount" name="discount" min="0" step="any" inputmode="decimal" placeholder="0" value="<?php echo e((float) $val('discount') ?: ''); ?>">
                        </div>
                        <div class="summary-line grand"><span>Total</span><span class="amt" id="sumTotal">0</span></div>
                        <?php if($type === 'invoice'): ?>
                            <div class="summary-line">
                                <label for="advance" class="m-0 fw-normal">Advance paid</label>
                                <input type="number" class="form-control" id="advance" name="advance" min="0" step="any" inputmode="decimal" placeholder="0" value="<?php echo e((float) $val('advance') ?: ''); ?>">
                            </div>
                            <div class="summary-line" id="balanceLine" hidden><span>Balance due</span><strong id="sumBalance">0</strong></div>
                        <?php endif; ?>
                        <div class="form-text mb-2">Discount and advance are printed only when filled.</div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="savebar">
                <div class="savebar-total">
                    <?php if($isWarranty): ?>
                        <small><?php echo e($meta['label']); ?></small><strong><?php echo e($editing ? $document->number : $nextNumber); ?></strong>
                    <?php else: ?>
                        <small>Total</small><strong id="barTotal">0</strong>
                    <?php endif; ?>
                </div>
                <a href="<?php echo e($back); ?>" class="btn btn-light btn-cancel">Cancel</a>
                <button type="submit" class="btn btn-primary" data-saving-text="Saving…"><i class="bx bx-check"></i> Save <?php echo e($isWarranty ? 'Card' : $meta['label']); ?></button>
            </div>
        </div>
    </div>
</form>

<template id="itemTemplate">
    <?php echo $__env->make('documents._item', ['i' => '__i__', 'item' => ['description' => '', 'mode' => 'priced', 'unit_price' => null, 'quantity' => 1, 'unit' => null, 'amount' => null], 'isWarranty' => $isWarranty], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</template>

<datalist id="unitOptions">
    <option value="Meter"><option value="Feet"><option value="pcs"><option value="Kg"><option value="Units">
</datalist>

<script type="application/json" id="customersData"><?php echo json_encode($customers, 15, 512) ?></script>
<script type="application/json" id="priceData"><?php echo json_encode($priceItems, 15, 512) ?></script>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('modals'); ?>
<?php if (! ($isWarranty)): ?>
<div class="modal fade sheet" id="priceSheet" tabindex="-1" aria-labelledby="priceSheetTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="priceSheetTitle">Add from price list</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="list-toolbar mb-2">
                    <div class="search">
                        <i class="bx bx-search"></i>
                        <input type="search" class="form-control" id="priceSearch" placeholder="Search…" autocomplete="off">
                    </div>
                </div>
                <div class="pick-list" id="priceList"></div>
                <div class="text-center mt-3">
                    <a href="<?php echo e(route('price-items.index')); ?>" class="small fw-semibold">Edit price list</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', ['title' => $title, 'activeType' => $meta['slug']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/documents/form.blade.php ENDPATH**/ ?>