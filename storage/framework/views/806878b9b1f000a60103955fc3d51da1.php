<?php
    /** @var \App\Models\Document $doc */
    $isWarranty = $doc->isWarranty();
    $isQuote = $doc->type === 'quotation';
    $currency = $s['currency'] ?? 'LKR';
    $hasBank = ! $isWarranty && (! empty($s['bank_name']) || ! empty($s['bank_account_no']));
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo e($forPdf ? 'is-pdf' : 'is-screen'); ?>">
<head>
<meta charset="utf-8">
<title><?php echo e($doc->meta('label')); ?> <?php echo e($doc->number); ?></title>
<style>
    @font-face { font-family: 'Ubuntu'; font-weight: normal; font-style: normal; src: url("<?php echo e($asset('fonts/Ubuntu-Regular.ttf')); ?>") format('truetype'); }
    @font-face { font-family: 'Ubuntu'; font-weight: bold; font-style: normal; src: url("<?php echo e($asset('fonts/Ubuntu-Bold.ttf')); ?>") format('truetype'); }
    @font-face { font-family: 'UbuntuMedium'; font-weight: normal; font-style: normal; src: url("<?php echo e($asset('fonts/Ubuntu-Medium.ttf')); ?>") format('truetype'); }

    /* Bottom margin leaves room for the thank-you footer, pinned to every page */
    @page { margin: 40px 0 150px 0; }

    * { box-sizing: border-box; }
    body { margin: 0; padding: 0; font-family: 'Ubuntu', sans-serif; color: #1e293b; font-size: 13px; line-height: 1.45; background: #fff; }
    .medium { font-family: 'UbuntuMedium', 'Ubuntu', sans-serif; font-weight: normal; }
    table { border-collapse: collapse; width: 100%; }
    td, th { vertical-align: top; padding: 0; }

    /* On-screen preview: one A4 page, footer at its bottom */
    .is-screen body { position: relative; width: 794px; height: 1123px; padding-top: 40px; overflow: hidden; }

    .wrap { padding: 0 60px; }

    /* ---------- Header: logo centred on a small navy badge ---------- */
    .logo { width: 236px; margin: 0 auto 32px; padding: 14px 0; text-align: center; background: #0b1b3f; border-radius: 14px; }
    .logo img { height: 68px; }

    .title { font-size: 32px; line-height: 1; color: #0f5fb8; letter-spacing: .5px; }
    .sub-line { margin-top: 8px; font-size: 13px; color: #334155; }
    .sub-line .no { color: #64748b; }
    .lbl { font-size: 10.5px; letter-spacing: 1.4px; text-transform: uppercase; color: #0f5fb8; }

    /* Invoice / quotation head row */
    .head td.right { text-align: right; width: 50%; }
    .head .cust { margin-top: 6px; font-size: 15px; color: #1e293b; }
    .head .valid { margin-top: 6px; font-size: 12px; color: #64748b; }

    /* ---------- Items table ---------- */
    .items { margin-top: 28px; }
    .items th { background: #e8f2fc; color: #0d3f7a; font-size: 10.5px; letter-spacing: 1px; text-transform: uppercase; font-weight: normal; padding: 13px 16px; text-align: left; }
    .items td { padding: 13px 16px; border-bottom: 1px solid #e3eaf2; font-size: 13px; }
    .items .r { text-align: right; white-space: nowrap; }
    .items .c { text-align: center; white-space: nowrap; }
    .items .w-price { width: 128px; }
    .items .w-qty { width: 84px; }
    .items .w-amt { width: 132px; }
    .items .bullet { width: 30px; padding-right: 0; color: #0f5fb8; }
    .items th.bullet { padding-right: 0; }
    .items .desc { white-space: pre-line; padding-left: 0; }
    .items th.desc { padding-left: 0; }
    .items .dash { color: #94a3b8; }

    /* ---------- Totals ---------- */
    .totals-wrap { margin-top: 16px; page-break-inside: avoid; }
    .totals { width: 300px; margin-left: auto; }
    .totals td { padding: 5px 16px; font-size: 13px; color: #475569; }
    .totals td.v { text-align: right; white-space: nowrap; color: #1e293b; }
    .totals tr.grand td { background: #e8f2fc; color: #0f5fb8; font-size: 16px; padding: 13px 16px; }
    .totals tr.grand td.v { color: #0f5fb8; }
    .totals tr.gap td { padding: 4px 0; }
    .totals tr.bal td { color: #0f5fb8; font-size: 14px; padding-top: 8px; }
    .totals tr.bal td.v { color: #0f5fb8; }

    /* ---------- Payment + notes ---------- */
    .pay { margin-top: 28px; page-break-inside: avoid; }
    .pay .lbl { font-size: 12px; letter-spacing: 1px; margin-bottom: 10px; }
    .bar { border-left: 3px solid #1a7bd8; padding: 1px 0 1px 16px; font-size: 13px; color: #1e293b; line-height: 1.7; }
    .bar .k { color: #64748b; }

    .notes { margin-top: 28px; page-break-inside: avoid; }
    .notes .lbl { font-size: 12px; letter-spacing: 1px; margin-bottom: 10px; }
    .notes .bar { white-space: pre-line; line-height: 1.55; }

    /* ---------- Warranty card: one table, product + its cover ---------- */
    .items .w-cover { width: 190px; }
    .items .yrs { font-size: 14px; color: #0f5fb8; }
    .items .range { margin-top: 3px; font-size: 11.5px; color: #64748b; white-space: nowrap; }
    .w-note { margin-top: 28px; font-size: 12.5px; color: #64748b; }

    /* ---------- Footer: always at the bottom of the page ---------- */
    .foot { position: fixed; left: 0; right: 0; bottom: -128px; height: 112px; text-align: center; }
    .is-screen .foot { position: absolute; bottom: 24px; }
    .foot .line { height: 1px; background: #dce6f1; margin: 0 60px 22px; }
    .foot .thanks { font-size: 30px; letter-spacing: .5px; color: #0f5fb8; line-height: 1; }
    .foot .contact { margin-top: 14px; font-size: 12.5px; color: #334155; }
</style>
</head>
<body>
    
    <div class="foot">
        <div class="line"></div>
        <div class="thanks medium">THANK YOU!</div>
        <div class="contact">
            Reach out to <?php echo e(strtolower($s['business_email'])); ?><?php if(! empty($s['business_phones'])): ?> or <?php echo e($s['business_phones']); ?><?php endif; ?>
        </div>
    </div>

    <div class="wrap">
        <div class="logo"><img src="<?php echo e($asset('images/logo-pdf.png')); ?>" alt="Pearlcool Solutions"></div>

        <?php if($isWarranty): ?>
            
            <table class="head">
                <tr>
                    <td>
                        <div class="title medium">WARRANTY CARD</div>
                        <div class="sub-line">Installed on <?php echo e($doc->issue_date->format('j F Y')); ?></div>
                        <div class="sub-line no" style="margin-top: 3px"><?php echo e($doc->number); ?></div>
                    </td>
                    <td class="right">
                        <div class="lbl medium">Issued to</div>
                        <div class="cust"><?php echo e($doc->customer_name); ?></div>
                    </td>
                </tr>
            </table>

            
            <table class="items">
                <thead>
                    <tr>
                        <th class="bullet"></th>
                        <th class="desc medium">Product</th>
                        <th class="w-cover medium">Unit warranty</th>
                        <th class="w-cover medium">Compressor warranty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $doc->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="bullet">&bull;</td>
                            <td class="desc"><?php echo e($item->description); ?></td>
                            <?php $__currentLoopData = [[$doc->unit_warranty_years, $doc->unit_warranty_until], [$doc->compressor_warranty_years, $doc->compressor_warranty_until]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n, $until]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td>
                                    <div class="yrs medium"><?php echo e($n); ?> <?php echo e($n == 1 ? 'Year' : 'Years'); ?></div>
                                    <div class="range"><?php echo e($doc->issue_date->format('d/m/Y')); ?> to <?php echo e($until->format('d/m/Y')); ?></div>
                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <div class="w-note">Please keep this card safe and show it when you need warranty service.</div>
        <?php else: ?>
            
            <table class="head">
                <tr>
                    <td>
                        <div class="title medium"><?php echo e($doc->meta('title')); ?></div>
                        <div class="sub-line"><?php echo e($doc->issue_date->format('j F Y')); ?></div>
                        <div class="sub-line no" style="margin-top: 3px"><?php echo e($doc->number); ?></div>
                    </td>
                    <td class="right">
                        <div class="lbl medium">Billed to</div>
                        <div class="cust"><?php echo e($doc->customer_name); ?></div>
                        <?php if($isQuote && $doc->valid_until): ?>
                            <div class="valid">Valid until <?php echo e($doc->valid_until->format('j F Y')); ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

            <table class="items">
                <thead>
                    <tr>
                        <th class="bullet"></th>
                        <th class="desc medium">Item</th>
                        <th class="r w-price medium">Unit price</th>
                        <th class="c w-qty medium">Quantity</th>
                        <th class="r w-amt medium">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $doc->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="bullet">&bull;</td>
                            <td class="desc"><?php echo e($item->description); ?></td>
                            <td class="r"><?php echo $item->isFixed() ? '<span class="dash">–</span>' : e($currency.' '.money_plain($item->unit_price)); ?></td>
                            <td class="c"><?php echo $item->isFixed() ? '<span class="dash">–</span>' : e($item->quantityLabel()); ?></td>
                            <td class="r"><?php echo e($currency); ?> <?php echo e(money_plain($item->amount)); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <div class="totals-wrap">
                <table class="totals">
                    <?php if($doc->discount > 0): ?>
                        <tr><td>Subtotal</td><td class="v"><?php echo e($currency); ?> <?php echo e(money_plain($doc->subtotal)); ?></td></tr>
                        <tr><td>Discount</td><td class="v">- <?php echo e($currency); ?> <?php echo e(money_plain($doc->discount)); ?></td></tr>
                        <tr class="gap"><td colspan="2"></td></tr>
                    <?php endif; ?>
                    <tr class="grand"><td class="medium">Total :</td><td class="v medium"><?php echo e($currency); ?> <?php echo e(money_plain($doc->total)); ?></td></tr>
                    <?php if($doc->advance > 0): ?>
                        <tr class="gap"><td colspan="2"></td></tr>
                        <tr><td>Advance paid</td><td class="v">- <?php echo e($currency); ?> <?php echo e(money_plain($doc->advance)); ?></td></tr>
                        <tr class="bal"><td class="medium">Balance due</td><td class="v medium"><?php echo e($currency); ?> <?php echo e(money_plain($doc->balance())); ?></td></tr>
                    <?php endif; ?>
                </table>
            </div>

            <?php if($hasBank): ?>
                <div class="pay">
                    <div class="lbl medium">For payment</div>
                    <div class="bar">
                        <?php if(! empty($s['bank_name'])): ?><?php echo e($s['bank_name']); ?><br><?php endif; ?>
                        <?php if(! empty($s['bank_account_name'])): ?><span class="k">Account Name:</span> <?php echo e($s['bank_account_name']); ?><br><?php endif; ?>
                        <?php if(! empty($s['bank_account_no'])): ?><span class="k">Account No.:</span> <?php echo e($s['bank_account_no']); ?><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($doc->notes): ?>
                <div class="notes">
                    <div class="lbl medium">Note</div>
                    <div class="bar"><?php echo e($doc->notes); ?></div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
<?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/pdf/document.blade.php ENDPATH**/ ?>