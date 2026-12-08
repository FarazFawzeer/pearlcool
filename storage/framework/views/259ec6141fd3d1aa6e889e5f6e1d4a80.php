<?php
    $mode = $item['mode'] ?? 'priced';
    $num = fn ($v) => ($v === null || $v === '') ? '' : (0 + $v);
?>
<div class="item-card" data-item>
    <div class="item-head">
        <span class="item-no" data-item-no><?php echo e(is_numeric($i) ? $i + 1 : ''); ?></span>
        <?php if (! ($isWarranty)): ?>
            <div class="seg" role="radiogroup" aria-label="Pricing">
                <input type="radio" name="items[<?php echo e($i); ?>][mode]" id="m-<?php echo e($i); ?>-p" value="priced" data-mode <?php echo e($mode !== 'fixed' ? 'checked' : ''); ?>>
                <label for="m-<?php echo e($i); ?>-p">Price × Qty</label>
                <input type="radio" name="items[<?php echo e($i); ?>][mode]" id="m-<?php echo e($i); ?>-f" value="fixed" data-mode <?php echo e($mode === 'fixed' ? 'checked' : ''); ?>>
                <label for="m-<?php echo e($i); ?>-f">Fixed</label>
            </div>
        <?php endif; ?>
        <button type="button" class="item-remove" data-remove-item aria-label="Remove item"><i class="bx bx-trash"></i></button>
    </div>

    <textarea class="form-control <?php if(is_numeric($i)): ?> <?php $__errorArgs = ['items.'.$i.'.description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?>" name="items[<?php echo e($i); ?>][description]" rows="2" data-autosize
              placeholder="<?php echo e($isWarranty ? 'e.g. Daikin 12000btu inverter' : 'e.g. 24000btu Ac installation with service'); ?>" required><?php echo e($item['description'] ?? ''); ?></textarea>
    <?php if(is_numeric($i)): ?>
        <?php $__errorArgs = ['items.'.$i.'.description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php endif; ?>

    <?php if (! ($isWarranty)): ?>
        <div class="row g-2 mt-1" data-priced <?php echo e($mode === 'fixed' ? 'hidden' : ''); ?>>
            <div class="col-5">
                <label class="form-label">Unit price</label>
                <input type="number" class="form-control" name="items[<?php echo e($i); ?>][unit_price]" value="<?php echo e($num($item['unit_price'] ?? null)); ?>" min="0" step="any" inputmode="decimal" placeholder="0" data-price>
            </div>
            <div class="col-3">
                <label class="form-label">Qty</label>
                <input type="number" class="form-control" name="items[<?php echo e($i); ?>][quantity]" value="<?php echo e($num($item['quantity'] ?? null)); ?>" min="0" step="any" inputmode="decimal" placeholder="1" data-qty>
            </div>
            <div class="col-4">
                <label class="form-label">Unit <span class="text-muted fw-normal">(opt.)</span></label>
                <input type="text" class="form-control" name="items[<?php echo e($i); ?>][unit]" value="<?php echo e($item['unit'] ?? ''); ?>" placeholder="Meter" list="unitOptions">
            </div>
        </div>
        <div class="mt-2" data-fixed <?php echo e($mode === 'fixed' ? '' : 'hidden'); ?>>
            <label class="form-label">Amount</label>
            <input type="number" class="form-control" name="items[<?php echo e($i); ?>][amount]" value="<?php echo e($num($item['amount'] ?? null)); ?>" min="0" step="any" inputmode="decimal" placeholder="0" data-amount>
            <div class="form-text">Unit price and quantity print as “-”.</div>
        </div>
        <div class="item-total"><span>Line total</span><strong data-line-total>0</strong></div>
    <?php endif; ?>
</div>
<?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/documents/_item.blade.php ENDPATH**/ ?>