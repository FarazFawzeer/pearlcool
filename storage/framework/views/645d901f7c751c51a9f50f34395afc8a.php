<?php
    $hour = now()->hour;
    $greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $first = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');
?>



<?php $__env->startSection('content'); ?>


    <div class="quick-row">
        <a href="<?php echo e(route('documents.create', 'invoices')); ?>" class="quick t-invoice">
            <span class="type-icon"><i class="bx bx-receipt"></i></span>
            <span class="q-text"><strong><span class="d-none d-md-inline">New </span>Invoice</strong><small>After the job</small></span>
        </a>
        <a href="<?php echo e(route('documents.create', 'quotations')); ?>" class="quick t-quotation">
            <span class="type-icon"><i class="bx bx-file"></i></span>
            <span class="q-text"><strong><span class="d-none d-md-inline">New </span>Quotation</strong><small>Before the job</small></span>
        </a>
        <a href="<?php echo e(route('documents.create', 'warranty')); ?>" class="quick t-warranty">
            <span class="type-icon"><i class="bx bx-shield-quarter"></i></span>
            <span class="q-text"><strong><span class="d-none d-md-inline">New </span>Warranty</strong><small>For an installation</small></span>
        </a>
    </div>

    <div class="dash-grid">
        <?php
            $cur = setting('currency') ?: 'LKR';
            $compact = fn ($v) => $v >= 1e6 ? round($v / 1e6, 1).'M' : ($v >= 1e3 ? round($v / 1e3, 1).'k' : (string) round($v));
            // Smooth area chart (viewBox 600 x 140; 12px top room for the line)
            $W = 600; $H = 140; $n = count($months);
            $pts = [];
            foreach ($months as $i => $m) {
                $pts[] = [$i * $W / ($n - 1), $H - ($m['total'] / $chartMax) * ($H - 16) - 2];
            }
            $line = 'M' . round($pts[0][0], 1) . ',' . round($pts[0][1], 1);
            for ($i = 1; $i < $n; $i++) {
                [$x0, $y0] = $pts[$i - 1]; [$x1, $y1] = $pts[$i]; $mx = ($x0 + $x1) / 2;
                $line .= sprintf(' C%.1f,%.1f %.1f,%.1f %.1f,%.1f', $mx, $y0, $mx, $y1, $x1, $y1);
            }
            $area = $line . " L{$W},{$H} L0,{$H} Z";
            $last = end($pts);
        ?>
        <section class="card revenue">
            <div class="rev-head">
                <div>
                    <p class="rev-label">Invoiced this month</p>
                    <div class="rev-amount num"><small><?php echo e($cur); ?></small><?php echo e(money_plain($stats['month_total'])); ?></div>
                </div>
                <span class="rev-chip"><i class="bx bx-calendar"></i><?php echo e(now()->format('M Y')); ?></span>
            </div>
            <div class="revenue-meta">
                <?php if($stats['change'] !== null): ?>
                    <span class="delta <?php echo e($stats['change'] >= 0 ? 'up' : 'down'); ?>"><i class="bx bx-right-arrow-alt"></i><?php echo e(abs($stats['change'])); ?>%</span>
                    <span>vs <?php echo e($stats['prev_name']); ?></span>
                <?php elseif($stats['month_total'] > 0): ?>
                    <span class="delta up"><i class="bx bx-trending-up"></i>New</span>
                    <span>Nothing invoiced in <?php echo e($stats['prev_name']); ?></span>
                <?php else: ?>
                    <span>No invoices yet this month</span>
                <?php endif; ?>
            </div>

            <div class="rev-chart" role="img" aria-label="Invoiced per month, last 6 months">
                <div class="plot">
                    <div class="grid-lines"><i></i><i></i><i></i></div>
                    <svg viewBox="0 0 <?php echo e($W); ?> <?php echo e($H); ?>" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="revFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#0a84c1" stop-opacity=".22"/>
                                <stop offset="100%" stop-color="#0a84c1" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <path d="<?php echo e($area); ?>" fill="url(#revFill)"/>
                        <path d="<?php echo e($line); ?>" fill="none" stroke="#0a84c1" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                    </svg>
                    <span class="point" style="left: 100%; top: <?php echo e(round($last[1] / $H * 100, 2)); ?>%"></span>
                    <span class="tip num" style="top: <?php echo e(round($last[1] / $H * 100, 2)); ?>%"><?php echo e($compact($stats['month_total'])); ?></span>
                </div>
                <div class="months">
                    <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="<?php echo e($loop->last ? 'current' : ''); ?>" title="<?php echo e($m['name']); ?>: <?php echo e(money($m['total'])); ?>"><?php echo e($m['label']); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="rev-metrics">
                <div><span>Invoices</span><strong class="num"><?php echo e($stats['month_count']); ?></strong></div>
                <div><span>Average</span><strong class="num"><?php echo e($compact($stats['average'])); ?></strong></div>
                <div><span>This year</span><strong class="num"><?php echo e($compact($stats['year_total'])); ?></strong></div>
            </div>
        </section>

        <div class="stat-stack">
            <a href="<?php echo e(route('customers.index')); ?>" class="stat">
                <span class="stat-ico"><i class="bx bx-group"></i></span>
                <div>
                    <p class="eyebrow">Customers</p>
                    <div class="stat-value num"><?php echo e($stats['customers']); ?> <small>saved</small></div>
                </div>
            </a>
            <a href="<?php echo e(route('documents.index', 'quotations')); ?>" class="stat t-quotation">
                <span class="stat-ico"><i class="bx bx-file"></i></span>
                <div>
                    <p class="eyebrow">Quotations</p>
                    <div class="stat-value num"><?php echo e($stats['quotations']); ?> <small>this month</small></div>
                </div>
            </a>
            <a href="<?php echo e(route('documents.index', 'warranty')); ?>" class="stat t-warranty">
                <span class="stat-ico"><i class="bx bx-shield-quarter"></i></span>
                <div>
                    <p class="eyebrow">Warranty cards</p>
                    <div class="stat-value num"><?php echo e($stats['warranties']); ?> <small>issued</small></div>
                </div>
            </a>
        </div>
    </div>

    <div class="card card-list">
        <div class="card-header">
            <h5 class="section-title">Recent activity</h5>
            <?php if($recent->isNotEmpty()): ?>
                <a href="<?php echo e(route('documents.index', 'invoices')); ?>" class="card-link-more">All invoices <i class="bx bx-chevron-right"></i></a>
            <?php endif; ?>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('documents._row', ['doc' => $doc, 'showType' => true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty-state">
                <div class="icon"><i class="bx bx-file-blank"></i></div>
                <h5>No documents yet</h5>
                <p class="mb-3">Create your first invoice, quotation or warranty card.</p>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newSheet"><i class="bx bx-plus"></i> Create now</button>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Dashboard', 'headline' => "{$greet}, {$first}"], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/dashboard.blade.php ENDPATH**/ ?>