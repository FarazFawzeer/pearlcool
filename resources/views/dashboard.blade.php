@php
    $hour = now()->hour;
    $greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $first = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');
@endphp

@extends('layouts.app', ['title' => 'Dashboard', 'headline' => "{$greet}, {$first}"])

@section('content')


    <div class="quick-row">
        <a href="{{ route('documents.create', 'invoices') }}" class="quick t-invoice">
            <span class="type-icon"><i class="bx bx-receipt"></i></span>
            <span class="q-text"><strong><span class="d-none d-md-inline">New </span>Invoice</strong><small>After the job</small></span>
        </a>
        <a href="{{ route('documents.create', 'quotations') }}" class="quick t-quotation">
            <span class="type-icon"><i class="bx bx-file"></i></span>
            <span class="q-text"><strong><span class="d-none d-md-inline">New </span>Quotation</strong><small>Before the job</small></span>
        </a>
        <a href="{{ route('documents.create', 'warranty') }}" class="quick t-warranty">
            <span class="type-icon"><i class="bx bx-shield-quarter"></i></span>
            <span class="q-text"><strong><span class="d-none d-md-inline">New </span>Warranty</strong><small>For an installation</small></span>
        </a>
    </div>

    <div class="dash-grid">
        @php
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
        @endphp
        <section class="card revenue">
            <div class="rev-head">
                <div>
                    <p class="rev-label">Invoiced this month</p>
                    <div class="rev-amount num"><small>{{ $cur }}</small>{{ money_plain($stats['month_total']) }}</div>
                </div>
                <span class="rev-chip"><i class="bx bx-calendar"></i>{{ now()->format('M Y') }}</span>
            </div>
            <div class="revenue-meta">
                @if ($stats['change'] !== null)
                    <span class="delta {{ $stats['change'] >= 0 ? 'up' : 'down' }}"><i class="bx bx-right-arrow-alt"></i>{{ abs($stats['change']) }}%</span>
                    <span>vs {{ $stats['prev_name'] }}</span>
                @elseif ($stats['month_total'] > 0)
                    <span class="delta up"><i class="bx bx-trending-up"></i>New</span>
                    <span>Nothing invoiced in {{ $stats['prev_name'] }}</span>
                @else
                    <span>No invoices yet this month</span>
                @endif
            </div>

            <div class="rev-chart" role="img" aria-label="Invoiced per month, last 6 months">
                <div class="plot">
                    <div class="grid-lines"><i></i><i></i><i></i></div>
                    <svg viewBox="0 0 {{ $W }} {{ $H }}" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="revFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#0a84c1" stop-opacity=".22"/>
                                <stop offset="100%" stop-color="#0a84c1" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <path d="{{ $area }}" fill="url(#revFill)"/>
                        <path d="{{ $line }}" fill="none" stroke="#0a84c1" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                    </svg>
                    <span class="point" style="left: 100%; top: {{ round($last[1] / $H * 100, 2) }}%"></span>
                    <span class="tip num" style="top: {{ round($last[1] / $H * 100, 2) }}%">{{ $compact($stats['month_total']) }}</span>
                </div>
                <div class="months">
                    @foreach ($months as $m)
                        <span class="{{ $loop->last ? 'current' : '' }}" title="{{ $m['name'] }}: {{ money($m['total']) }}">{{ $m['label'] }}</span>
                    @endforeach
                </div>
            </div>

            <div class="rev-metrics">
                <div><span>Invoices</span><strong class="num">{{ $stats['month_count'] }}</strong></div>
                <div><span>Average</span><strong class="num">{{ $compact($stats['average']) }}</strong></div>
                <div><span>This year</span><strong class="num">{{ $compact($stats['year_total']) }}</strong></div>
            </div>
        </section>

        <div class="stat-stack">
            <a href="{{ route('customers.index') }}" class="stat">
                <span class="stat-ico"><i class="bx bx-group"></i></span>
                <div>
                    <p class="eyebrow">Customers</p>
                    <div class="stat-value num">{{ $stats['customers'] }} <small>saved</small></div>
                </div>
            </a>
            <a href="{{ route('documents.index', 'quotations') }}" class="stat t-quotation">
                <span class="stat-ico"><i class="bx bx-file"></i></span>
                <div>
                    <p class="eyebrow">Quotations</p>
                    <div class="stat-value num">{{ $stats['quotations'] }} <small>this month</small></div>
                </div>
            </a>
            <a href="{{ route('documents.index', 'warranty') }}" class="stat t-warranty">
                <span class="stat-ico"><i class="bx bx-shield-quarter"></i></span>
                <div>
                    <p class="eyebrow">Warranty cards</p>
                    <div class="stat-value num">{{ $stats['warranties'] }} <small>issued</small></div>
                </div>
            </a>
        </div>
    </div>

    <div class="card card-list">
        <div class="card-header">
            <h5 class="section-title">Recent activity</h5>
            @if ($recent->isNotEmpty())
                <a href="{{ route('documents.index', 'invoices') }}" class="card-link-more">All invoices <i class="bx bx-chevron-right"></i></a>
            @endif
        </div>
        @forelse ($recent as $doc)
            @include('documents._row', ['doc' => $doc, 'showType' => true])
        @empty
            <div class="empty-state">
                <div class="icon"><i class="bx bx-file-blank"></i></div>
                <h5>No documents yet</h5>
                <p class="mb-3">Create your first invoice, quotation or warranty card.</p>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newSheet"><i class="bx bx-plus"></i> Create now</button>
            </div>
        @endforelse
    </div>
@endsection
