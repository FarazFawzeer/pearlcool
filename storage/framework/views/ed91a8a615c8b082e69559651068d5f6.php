<?php $__env->startSection('content'); ?>
    <form class="list-toolbar" method="GET" role="search">
        <div class="search">
            <i class="bx bx-search"></i>
            <input type="search" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Search name or phone…" autocomplete="off">
        </div>
    </form>

    <div class="card card-list">
        <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('customers.show', $c)); ?>" class="doc-row">
                <span class="avatar-circle"><?php echo e($c->initials); ?></span>
                <span class="doc-main">
                    <strong><?php echo e($c->name); ?></strong>
                    <small><?php echo e($c->phone ?: 'No phone'); ?><?php echo e($c->address ? ' · '.$c->address : ''); ?></small>
                </span>
                <span class="doc-amt">
                    <strong><?php echo e(money($c->invoiced ?? 0)); ?></strong>
                    <small><?php echo e($c->documents_count); ?> <?php echo e(\Illuminate\Support\Str::plural('document', $c->documents_count)); ?></small>
                </span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <div class="icon"><i class="bx bx-group"></i></div>
                <h5><?php echo e($q ? 'Nothing found' : 'No customers yet'); ?></h5>
                <p class="mb-0">Customers are saved automatically when you create a document.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if($customers->hasPages()): ?>
        <div class="d-flex justify-content-center mt-3"><?php echo e($customers->links('pagination::simple-bootstrap-5')); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Customers', 'subtitle' => $customers->total().' saved'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/customers/index.blade.php ENDPATH**/ ?>