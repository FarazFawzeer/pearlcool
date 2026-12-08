<?php ($m = \App\Models\Document::TYPES[$doc->type]); ?>
<a href="<?php echo e(route('documents.show', $doc)); ?>" class="doc-row t-<?php echo e($doc->type); ?>">
    <span class="doc-ico"><i class="bx <?php echo e($m['icon']); ?>"></i></span>
    <span class="doc-main">
        <strong><?php echo e($doc->customer_name); ?></strong>
        <small><?php echo e($doc->number); ?> · <?php echo e($doc->issue_date->format('j M Y')); ?></small>
    </span>
    <span class="doc-amt">
        <?php if($doc->type === 'warranty'): ?>
            <strong class="until">Until <?php echo e($doc->compressor_warranty_until?->format('M Y')); ?></strong>
            <?php if($showType ?? false): ?><span class="type-pill"><?php echo e($m['label']); ?></span><?php else: ?><small><?php echo e($doc->compressor_warranty_years); ?> yr compressor</small><?php endif; ?>
        <?php else: ?>
            <strong><?php echo e(money($doc->total)); ?></strong>
            <?php if($showType ?? false): ?><span class="type-pill"><?php echo e($m['label']); ?></span><?php elseif($doc->advance > 0): ?><small>Balance <?php echo e(money_plain($doc->balance())); ?></small><?php endif; ?>
        <?php endif; ?>
    </span>
</a>
<?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/documents/_row.blade.php ENDPATH**/ ?>