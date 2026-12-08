<?php $__env->startSection('actions'); ?>
    <a href="<?php echo e(route('documents.create', $meta['slug'])); ?>" class="btn btn-primary">
        <i class="bx bx-plus"></i><span class="d-none d-sm-inline">New <?php echo e($meta['label']); ?></span>
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <form class="list-toolbar" method="GET" role="search">
        <div class="search">
            <i class="bx bx-search"></i>
            <input type="search" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Search customer, number or item…" autocomplete="off">
        </div>
    </form>

    <div class="card card-list">
        <?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('documents._row', ['doc' => $doc], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state t-<?php echo e($type); ?>">
                <div class="icon"><i class="bx <?php echo e($meta['icon']); ?>"></i></div>
                <?php if($q): ?>
                    <h5>Nothing found</h5>
                    <p class="mb-3">No <?php echo e(strtolower($meta['plural'])); ?> match “<?php echo e($q); ?>”.</p>
                    <a href="<?php echo e(route('documents.index', $meta['slug'])); ?>" class="btn btn-light">Clear search</a>
                <?php else: ?>
                    <h5>No <?php echo e(strtolower($meta['plural'])); ?> yet</h5>
                    <p class="mb-3">Your <?php echo e(strtolower($meta['plural'])); ?> will appear here.</p>
                    <a href="<?php echo e(route('documents.create', $meta['slug'])); ?>" class="btn btn-primary"><i class="bx bx-plus"></i> New <?php echo e($meta['label']); ?></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if($documents->hasPages()): ?>
        <div class="d-flex justify-content-center mt-3">
            <?php echo e($documents->onEachSide(1)->links('pagination::simple-bootstrap-5')); ?>

        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => $meta['plural'], 'activeType' => $meta['slug'], 'subtitle' => $documents->total().' '.str('document')->plural($documents->total())], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/documents/index.blade.php ENDPATH**/ ?>