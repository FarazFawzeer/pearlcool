@php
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
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.head')
</head>
<body class="@yield('body-class')">
    <aside class="app-sidebar" id="appSidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <img src="/images/logo-ui.png" alt="Pearlcool Solutions">
        </a>
        <button type="button" class="btn side-new" data-bs-toggle="modal" data-bs-target="#newSheet"><i class="bx bx-plus"></i> New document</button>
        <ul class="side-nav">
            <li class="nav-section">Documents</li>
            @foreach ($nav as $item)
                <li>
                    <a href="{{ route($item['route'], $item['params']) }}" class="side-link {{ $isActive($item) ? 'active' : '' }}">
                        <i class="bx {{ $item['icon'] }}"></i> {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
            <li class="nav-section">Manage</li>
            @foreach ($navMore as $item)
                <li>
                    <a href="{{ route($item['route'], $item['params']) }}" class="side-link {{ $isActive($item) ? 'active' : '' }}">
                        <i class="bx {{ $item['icon'] }}"></i> {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="side-footer">
            <div class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div class="who">
                <strong>{{ $user->name }}</strong>
                <small>Owner</small>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout" title="Log out" aria-label="Log out"><i class="bx bx-log-out"></i></button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <div class="app-main">
        @php($hasBack = trim($__env->yieldContent('back')) !== '')
        <header class="app-topbar {{ $hasBack ? 'has-back' : 'is-root' }}" id="appTopbar">
            @if ($hasBack)
                <a href="@yield('back')" class="topbar-back" aria-label="Back"><i class="bx bx-chevron-left"></i></a>
            @else
                <a href="{{ route('dashboard') }}" class="topbar-logo" aria-label="Pearlcool home"><img src="/images/logo-ui.png" alt="Pearlcool Solutions" width="360" height="140"></a>
            @endif
            <div class="topbar-title">
                @unless ($hasBack)
                    <p class="topbar-sub">{{ $subtitle ?? now()->format('l, j F') }}</p>
                @endunless
                <h1>{{ $hasBack ? ($title ?? 'Pearlcool') : ($headline ?? $title) }}</h1>
            </div>
            <div class="topbar-actions">
                @yield('actions')
            </div>
            <button type="button" class="topbar-menu" data-sidebar-open aria-label="Open menu"><span class="menu-lines" aria-hidden="true"><i></i><i></i></span></button>
        </header>

        @unless ($hasBack)
            {{-- Phones: page title under the logo bar, aligned with the content --}}
            <div class="page-head">
                <p>{{ $subtitle ?? now()->format('l, j F') }}</p>
                <h2>{{ $headline ?? $title }}</h2>
            </div>
        @endunless


        <main class="app-content">
            @yield('content')
        </main>
    </div>

    {{-- Bottom tab bar (phones) --}}
    <nav class="app-tabbar" aria-label="Main">
        <a href="{{ route('dashboard') }}" class="{{ $isActive($nav[0]) ? 'active' : '' }}"><i class="bx bx-home-alt-2"></i><span>Home</span></a>
        <a href="{{ route('documents.index', 'invoices') }}" class="{{ $isActive($nav[1]) ? 'active' : '' }}"><i class="bx bx-receipt"></i><span>Invoices</span></a>
        <button type="button" class="tab-new" data-bs-toggle="modal" data-bs-target="#newSheet" aria-label="New document"><i class="bx bx-plus"></i></button>
        <a href="{{ route('documents.index', 'quotations') }}" class="{{ $isActive($nav[2]) ? 'active' : '' }}"><i class="bx bx-file"></i><span>Quotes</span></a>
        <a href="{{ route('documents.index', 'warranty') }}" class="{{ $isActive($nav[3]) ? 'active' : '' }}"><i class="bx bx-shield-quarter"></i><span>Warranty</span></a>
    </nav>

    @include('partials.new-sheet')

    <div class="flash-stack" id="flashStack">
        @if (session('success'))
            <div class="flash" data-autohide><i class="bx bxs-check-circle"></i>{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash flash-error" data-autohide><i class="bx bxs-error-circle"></i>Please check the highlighted fields</div>
        @endif
    </div>

    @stack('modals')
    @stack('scripts')

    {{-- Prefetch pages on hover so taps feel instant (PDF and logout excluded) --}}
    <script type="speculationrules">
    {"prefetch": [{"where": {"and": [{"href_matches": "/*"}, {"not": {"href_matches": "/documents/*/pdf*"}}, {"not": {"href_matches": "/logout"}}]}, "eagerness": "moderate"}]}
    </script>
</body>
</html>
