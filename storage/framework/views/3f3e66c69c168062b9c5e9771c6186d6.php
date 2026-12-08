<?php
    $type = $document->type;
    $pdfUrl = route('documents.pdf', $document);
?>



<?php $__env->startSection('back', route('documents.index', $meta['slug'])); ?>

<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('documents.edit', $document)); ?>" class="btn btn-light d-none d-lg-inline-flex"><i class="bx bx-edit-alt"></i> Edit</a>
    <a href="<?php echo e($pdfUrl); ?>?download=1" class="btn btn-primary d-none d-lg-inline-flex"><i class="bx bx-download"></i> Download PDF</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="view-grid t-<?php echo e($type); ?>">
    <div>
        <div class="paper-wrap">
            <div class="paper-scaler" data-paper>
                <iframe class="paper-frame" src="<?php echo e(route('documents.preview', $document)); ?>" title="<?php echo e($meta['label']); ?> preview" loading="eager" tabindex="-1"></iframe>
            </div>
        </div>
    </div>

    <div class="view-aside">
        <div class="card">
            <div class="card-body">
                <div class="view-head">
                    <span class="doc-ico"><i class="bx <?php echo e($meta['icon']); ?>"></i></span>
                    <div class="min-w-0" style="min-width:0">
                        <span class="type-pill"><?php echo e($meta['label']); ?></span>
                        <h3 class="text-truncate"><?php echo e($document->customer_name); ?></h3>
                        <small class="text-muted"><?php echo e($document->issue_date->format('j M Y')); ?></small>
                    </div>
                    <?php if (! ($document->isWarranty())): ?>
                        <div class="amt"><strong><?php echo e(money($document->total)); ?></strong>
                            <?php if($document->advance > 0): ?><br><small class="text-muted">Balance <?php echo e(money_plain($document->balance())); ?></small><?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="action-grid">
                    <button type="button" class="btn btn-primary btn-wide" data-share-pdf="<?php echo e($pdfUrl); ?>" data-file-name="<?php echo e($document->fileName()); ?>" data-share-title="<?php echo e($meta['label']); ?> <?php echo e($document->number); ?>">
                        <i class="bx bxl-whatsapp"></i> Share PDF
                    </button>
                    <a href="<?php echo e($pdfUrl); ?>?download=1" class="btn btn-soft"><i class="bx bx-download"></i> Download</a>
                    <a href="<?php echo e($pdfUrl); ?>" target="_blank" rel="noopener" class="btn btn-soft"><i class="bx bx-printer"></i> Print</a>
                </div>

                <div class="action-list">
                    <a href="<?php echo e(route('documents.edit', $document)); ?>"><i class="bx bx-edit-alt"></i> Edit</a>
                    <?php if($type === 'quotation'): ?>
                        <a href="<?php echo e(route('documents.create', ['invoices', 'from' => $document->id])); ?>"><i class="bx bx-receipt"></i> Convert to invoice</a>
                    <?php endif; ?>
                    <?php if($type === 'invoice'): ?>
                        <a href="<?php echo e(route('documents.create', ['warranty', 'from' => $document->id])); ?>"><i class="bx bx-shield-quarter"></i> Create warranty card</a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('documents.create', [$meta['slug'], 'copy' => $document->id])); ?>"><i class="bx bx-copy"></i> Duplicate</a>
                    <?php if($document->customer_phone): ?>
                        <a href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $document->customer_phone)); ?>"><i class="bx bx-phone"></i> Call <?php echo e($document->customer_phone); ?></a>
                    <?php endif; ?>
                    <form method="POST" action="<?php echo e(route('documents.destroy', $document)); ?>" data-confirm="Delete <?php echo e($document->number); ?>? This cannot be undone.">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="danger"><i class="bx bx-trash"></i> Delete</button>
                    </form>
                </div>

                <?php if($document->source): ?>
                    <div class="link-note"><i class="bx bx-link-alt"></i><span>Made from <?php echo e($document->source->meta('label')); ?> <a href="<?php echo e(route('documents.show', $document->source)); ?>"><?php echo e($document->source->number); ?></a></span></div>
                <?php endif; ?>
                <?php $__currentLoopData = $document->derived; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="link-note"><i class="bx bx-link-alt"></i><span><?php echo e($child->meta('label')); ?> <a href="<?php echo e(route('documents.show', $child)); ?>"><?php echo e($child->number); ?></a> was made from this</span></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => $document->number, 'activeType' => $meta['slug']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/documents/show.blade.php ENDPATH**/ ?>