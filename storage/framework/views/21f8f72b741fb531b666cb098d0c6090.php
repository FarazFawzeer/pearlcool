<?php
    $nav = [
        ['route' => 'dashboard', 'params' => [], 'icon' => 'bx-home-alt-2', 'label' => 'Dashboard', 'match' => 'dashboard'],
        ['route' => 'documents.index', 'params' => ['invoices'], 'icon' => 'bx-receipt', 'label' => 'Invoices', 'match' => 'invoices*'],
        ['route' => 'documents.index', 'params' => ['quotations'], 'icon' => 'bx-file', 'label' => 'Quotations', 'match' => 'quotations*'],
        ['route' => 'documents.index', 'params' => ['warranty'], 'icon' => 'bx-shield-quarter', 'label' => 'Warranty Cards', 'match' => 'warranty*'],
    ];
    $navMore = [
        ['route' => 'customers.index', 'params' => [], 'icon' => 'bx-group', 'label' => 'Customers', 'match' => 'customers*'],
        ['route' => 'price-items.index', 'params' => [], 'icon' => 'bx-purchase-tag-alt', 'label' => 'Price List', 'match' => 'price-list*'],
        ['route' => 'settings.edit', 'params' => [], 'icon' => 'bx-cog', 'label' => 'Settings', 'match' => 'settings*'],
    ];
    // A document page highlights its own type in the menu
    $activeType = $activeType ?? null;
    $isActive = function ($item) use ($activeType) {
        if ($activeType && $item['route'] === 'documents.index') {
            return ($item['params'][0] ?? null) === $activeType;
        }
        return $item['match'] === 'dashboard' ? request()->routeIs('dashboard') : request()->is($item['match']);
    };
    $user = auth()->user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php echo $__env->make('partials.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="<?php echo $__env->yieldContent('body-class'); ?>">
    <aside class="app-sidebar" id="appSidebar">
        <a href="<?php echo e(route('dashboard')); ?>" class="brand">
            <img src="/images/logo-ui.png" alt="Pearlcool Solutions">
        </a>
        <button type="button" class="btn side-new" data-bs-toggle="modal" data-bs-target="#newSheet"><i class="bx bx-plus"></i> New document</button>
        <ul class="side-nav">
            <li class="nav-section">Documents</li>
            <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a href="<?php echo e(route($item['route'], $item['params'])); ?>" class="side-link <?php echo e($isActive($item) ? 'active' : ''); ?>">
                        <i class="bx <?php echo e($item['icon']); ?>"></i> <?php echo e($item['label']); ?>

                    </a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <li class="nav-section">Manage</li>
            <?php $__currentLoopData = $navMore; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a href="<?php echo e(route($item['route'], $item['params'])); ?>" class="side-link <?php echo e($isActive($item) ? 'active' : ''); ?>">
                        <i class="bx <?php echo e($item['icon']); ?>"></i> <?php echo e($item['label']); ?>

                    </a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <div class="side-footer">
            <div class="avatar"><?php echo e(mb_strtoupper(mb_substr($user->name, 0, 1))); ?></div>
            <div class="who">
                <strong><?php echo e($user->name); ?></strong>
                <small>Owner</small>
            </div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-logout" title="Log out" aria-label="Log out"><i class="bx bx-log-out"></i></button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <div class="app-main">
        <?php ($hasBack = trim($__env->yieldContent('back')) !== ''); ?>
        <header class="app-topbar <?php echo e($hasBack ? 'has-back' : 'is-root'); ?>" id="appTopbar">
            <?php if($hasBack): ?>
                <a href="<?php echo $__env->yieldContent('back'); ?>" class="topbar-back" aria-label="Back"><i class="bx bx-chevron-left"></i></a>
            <?php else: ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="topbar-logo" aria-label="Pearlcool home"><img src="/images/logo-ui.png" alt="Pearlcool Solutions" width="360" height="140"></a>
            <?php endif; ?>
            <div class="topbar-title">
                <?php if (! ($hasBack)): ?>
                    <p class="topbar-sub"><?php echo e($subtitle ?? now()->format('l, j F')); ?></p>
                <?php endif; ?>
                <h1><?php echo e($hasBack ? ($title ?? 'Pearlcool') : ($headline ?? $title)); ?></h1>
            </div>
            <div class="topbar-actions">
                <?php echo $__env->yieldContent('actions'); ?>
            </div>
            <button type="button" class="topbar-menu" data-sidebar-open aria-label="Open menu"><span class="menu-lines" aria-hidden="true"><i></i><i></i></span></button>
        </header>

        <?php if (! ($hasBack)): ?>
            
            <div class="page-head">
                <p><?php echo e($subtitle ?? now()->format('l, j F')); ?></p>
                <h2><?php echo e($headline ?? $title); ?></h2>
            </div>
        <?php endif; ?>


        <main class="app-content">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    
    <nav class="app-tabbar" aria-label="Main">
        <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e($isActive($nav[0]) ? 'active' : ''); ?>"><i class="bx bx-home-alt-2"></i><span>Home</span></a>
        <a href="<?php echo e(route('documents.index', 'invoices')); ?>" class="<?php echo e($isActive($nav[1]) ? 'active' : ''); ?>"><i class="bx bx-receipt"></i><span>Invoices</span></a>
        <button type="button" class="tab-new" data-bs-toggle="modal" data-bs-target="#newSheet" aria-label="New document"><i class="bx bx-plus"></i></button>
        <a href="<?php echo e(route('documents.index', 'quotations')); ?>" class="<?php echo e($isActive($nav[2]) ? 'active' : ''); ?>"><i class="bx bx-file"></i><span>Quotes</span></a>
        <a href="<?php echo e(route('documents.index', 'warranty')); ?>" class="<?php echo e($isActive($nav[3]) ? 'active' : ''); ?>"><i class="bx bx-shield-quarter"></i><span>Warranty</span></a>
    </nav>

    <?php echo $__env->make('partials.new-sheet', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="flash-stack" id="flashStack">
        <?php if(session('success')): ?>
            <div class="flash" data-autohide><i class="bx bxs-check-circle"></i><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="flash flash-error" data-autohide><i class="bx bxs-error-circle"></i>Please check the highlighted fields</div>
        <?php endif; ?>
    </div>

    <?php echo $__env->yieldPushContent('modals'); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>

    
    <script type="speculationrules">
    {"prefetch": [{"where": {"and": [{"href_matches": "/*"}, {"not": {"href_matches": "/documents/*/pdf*"}}, {"not": {"href_matches": "/logout"}}]}, "eagerness": "moderate"}]}
    </script>
</body>
</html>
<?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/layouts/app.blade.php ENDPATH**/ ?>