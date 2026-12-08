<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo e(isset($title) ? $title.' · ' : ''); ?>Pearlcool</title>
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="<?php echo e($themeColor ?? '#0b1f4b'); ?>">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Pearlcool">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="icon" type="image/png" href="/images/favicon.png">
<link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php echo app('Illuminate\Foundation\Vite')(['resources/scss/style.scss', 'resources/js/app.js']); ?>
<?php /**PATH F:\Personal Projects\Pearl Cool\pearl-be\resources\views/partials/head.blade.php ENDPATH**/ ?>