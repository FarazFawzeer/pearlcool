@extends('layouts.app', ['title' => 'Customers', 'subtitle' => $customers->total().' saved'])

@section('content')
    <form class="list-toolbar" method="GET" role="search">
        <div class="search">
            <i class="bx bx-search"></i>
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Search name or phone…" autocomplete="off">
        </div>
    </form>

    <div class="card card-list">
        @forelse ($customers as $c)
            <a href="{{ route('customers.show', $c) }}" class="doc-row">
                <span class="avatar-circle">{{ $c->initials }}</span>
                <span class="doc-main">
                    <strong>{{ $c->name }}</strong>
                    <small>{{ $c->phone ?: 'No phone' }}{{ $c->address ? ' · '.$c->address : '' }}</small>
                </span>
                <span class="doc-amt">
                    <strong>{{ money($c->invoiced ?? 0) }}</strong>
                    <small>{{ $c->documents_count }} {{ \Illuminate\Support\Str::plural('document', $c->documents_count) }}</small>
                </span>
            </a>
        @empty
            <div class="empty-state">
                <div class="icon"><i class="bx bx-group"></i></div>
                <h5>{{ $q ? 'Nothing found' : 'No customers yet' }}</h5>
                <p class="mb-0">Customers are saved automatically when you create a document.</p>
            </div>
        @endforelse
    </div>

    @if ($customers->hasPages())
        <div class="d-flex justify-content-center mt-3">{{ $customers->links('pagination::simple-bootstrap-5') }}</div>
    @endif
@endsection
