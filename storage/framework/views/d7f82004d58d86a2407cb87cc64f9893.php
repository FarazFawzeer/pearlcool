<?php
    $f = fn ($k) => old($k, $s[$k] ?? '');
    $input = function ($name, $label, $type = 'text', $attrs = '') use ($f, $errors) {
        $invalid = $errors->has($name) ? ' is-invalid' : '';
        $err = $errors->first($name) ? '<div class="invalid-feedback">'.e($errors->first($name)).'</div>' : '';
        return '<label class="form-label" for="'.$name.'">'.e($label).'</label>'
            .'<input type="'.$type.'" class="form-control'.$invalid.'" id="'.$name.'" name="'.$name.'" value="'.e($f($name)).'" '.$attrs.'>'.$err;
    };
?>

<?php $__env->startSection('content'); ?>
<div class="row g-3">
    <div class="col-lg-8">
        <form method="POST" action="<?php echo e(route('settings.update')); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bx-store-alt"></i> Business (printed in the footer)</h5></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6"><?php echo $input('business_name', 'Business name', 'text', 'required'); ?></div>
                        <div class="col-sm-6"><?php echo $input('business_email', 'Email', 'email', 'inputmode="email"'); ?></div>
                        <div class="col-sm-8"><?php echo $input('business_phones', 'Phone numbers', 'text', 'placeholder="0768003174 | 0771673748"'); ?></div>
                        <div class="col-sm-4"><?php echo $input('currency', 'Currency', 'text', 'required maxlength="8"'); ?></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bxs-bank"></i> Bank details (“For payment”)</h5></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-4"><?php echo $input('bank_name', 'Bank'); ?></div>
                        <div class="col-sm-4"><?php echo $input('bank_account_name', 'Account name'); ?></div>
                        <div class="col-sm-4"><?php echo $input('bank_account_no', 'Account no.', 'text', 'inputmode="numeric"'); ?></div>
                    </div>
                    <div class="form-text mt-2">Leave bank and account no. empty to hide the “For payment” block.</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bx-hash"></i> Numbering &amp; defaults</h5></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6 col-sm-3"><?php echo $input('invoice_prefix', 'Invoice prefix'); ?></div>
                        <div class="col-6 col-sm-3"><?php echo $input('invoice_next', 'Next invoice no.', 'number', 'min="1" required inputmode="numeric"'); ?></div>
                        <div class="col-6 col-sm-3"><?php echo $input('quotation_prefix', 'Quotation prefix'); ?></div>
                        <div class="col-6 col-sm-3"><?php echo $input('quotation_next', 'Next quotation no.', 'number', 'min="1" required inputmode="numeric"'); ?></div>
                        <div class="col-6 col-sm-3"><?php echo $input('warranty_prefix', 'Warranty prefix'); ?></div>
                        <div class="col-6 col-sm-3"><?php echo $input('warranty_next', 'Next warranty no.', 'number', 'min="1" required inputmode="numeric"'); ?></div>
                        <div class="col-12 col-sm-6"><?php echo $input('quotation_valid_days', 'Quotation valid for (days, 0 = not shown)', 'number', 'min="0" required inputmode="numeric"'); ?></div>
                        <div class="col-6"><?php echo $input('unit_warranty_years', 'Unit warranty (years)', 'number', 'min="0" required inputmode="numeric"'); ?></div>
                        <div class="col-6"><?php echo $input('compressor_warranty_years', 'Compressor warranty (years)', 'number', 'min="0" required inputmode="numeric"'); ?></div>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary btn-lg w-100 mb-3" type="submit"><i class="bx bx-check"></i> Save settings</button>
        </form>
    </div>

    <div class="col-lg-4">
        <form method="POST" action="<?php echo e(route('settings.account')); ?>" class="card">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="card-header"><h5 class="section-title"><i class="bx bx-lock-alt"></i> Login &amp; password</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="acc-name">Your name</label>
                    <input class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="acc-name" name="name" value="<?php echo e(old('name', $user->name)); ?>" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="acc-email">Login email</label>
                    <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="acc-email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <hr class="my-3">
                <p class="small text-muted mb-2">Change password (leave empty to keep it)</p>
                <div class="mb-2">
                    <input type="password" class="form-control <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="current_password" placeholder="Current password" autocomplete="current-password">
                    <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-2">
                    <input type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="password" placeholder="New password" autocomplete="new-password">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="password_confirmation" placeholder="Repeat new password" autocomplete="new-password">
                </div>
                <button class="btn btn-primary w-100" type="submit">Update login</button>
            </div>
        </form>

        <div class="card">
            <div class="card-body">
                <h5 class="section-title mb-2"><i class="bx bx-mobile-alt"></i> Use it like an app</h5>
                <p class="small text-muted mb-2">On Android Chrome: menu <b>⋮</b> → <b>Add to Home screen</b>. On iPhone Safari: <b>Share</b> → <b>Add to Home Screen</b>.</p>
                <button type="button" class="btn btn-soft w-100" id="installBtn" hidden><i class="bx bx-download"></i> Install app</button>
            </div>
        </div>

        <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-lg-none">
            <?php echo csrf_field(); ?>
            <button class="btn btn-light w-100 text-danger" type="submit"><i class="bx bx-log-out"></i> Log out</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', ['title' => 'Settings', 'subtitle' => 'Business & account'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/settings.blade.php ENDPATH**/ ?>