@extends('layouts.app', ['title' => $meta['plural'], 'activeType' => $meta['slug'], 'subtitle' => $documents->total().' '.str('document')->plural($documents->total())])

@section('actions')
    <a href="{{ route('documents.create', $meta['slug']) }}" class="btn btn-primary">
        <i class="bx bx-plus"></i><span class="d-none d-sm-inline">New {{ $meta['label'] }}</span>
    </a>
@endsection

@section('content')
    <form class="list-toolbar" method="GET" role="search">
        <div class="search">
            <i class="bx bx-search"></i>
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Search customer, number or item…" autocomplete="off">
        </div>
    </form>

    <div class="card card-list">
        @forelse ($documents as $doc)
            @include('documents._row', ['doc' => $doc])
        @empty
            <div class="empty-state t-{{ $type }}">
                <div class="icon"><i class="bx {{ $meta['icon'] }}"></i></div>
                @if ($q)
                    <h5>Nothing found</h5>
                    <p class="mb-3">No {{ strtolower($meta['plural']) }} match “{{ $q }}”.</p>
                    <a href="{{ route('documents.index', $meta['slug']) }}" class="btn btn-light">Clear search</a>
                @else
                    <h5>No {{ strtolower($meta['plural']) }} yet</h5>
                    <p class="mb-3">Your {{ strtolower($meta['plural']) }} will appear here.</p>
                    <a href="{{ route('documents.create', $meta['slug']) }}" class="btn btn-primary"><i class="bx bx-plus"></i> New {{ $meta['label'] }}</a>
                @endif
            </div>
        @endforelse
    </div>

    @if ($documents->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $documents->onEachSide(1)->links('pagination::simple-bootstrap-5') }}
        </div>
    @endif
@endsection
