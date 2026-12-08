@php
    $type = $document->type;
    $pdfUrl = route('documents.pdf', $document);
@endphp

@extends('layouts.app', ['title' => $document->number, 'activeType' => $meta['slug']])

@section('back', route('documents.index', $meta['slug']))

@section('actions')
    <a href="{{ route('documents.edit', $document) }}" class="btn btn-light d-none d-lg-inline-flex"><i class="bx bx-edit-alt"></i> Edit</a>
    <a href="{{ $pdfUrl }}?download=1" class="btn btn-primary d-none d-lg-inline-flex"><i class="bx bx-download"></i> Download PDF</a>
@endsection

@section('content')
<div class="view-grid t-{{ $type }}">
    <div>
        <div class="paper-wrap">
            <div class="paper-scaler" data-paper>
                <iframe class="paper-frame" src="{{ route('documents.preview', $document) }}" title="{{ $meta['label'] }} preview" loading="eager" tabindex="-1"></iframe>
            </div>
        </div>
    </div>

    <div class="view-aside">
        <div class="card">
            <div class="card-body">
                <div class="view-head">
                    <span class="doc-ico"><i class="bx {{ $meta['icon'] }}"></i></span>
                    <div class="min-w-0" style="min-width:0">
                        <span class="type-pill">{{ $meta['label'] }}</span>
                        <h3 class="text-truncate">{{ $document->customer_name }}</h3>
                        <small class="text-muted">{{ $document->issue_date->format('j M Y') }}</small>
                    </div>
                    @unless ($document->isWarranty())
                        <div class="amt"><strong>{{ money($document->total) }}</strong>
                            @if ($document->advance > 0)<br><small class="text-muted">Balance {{ money_plain($document->balance()) }}</small>@endif
                        </div>
                    @endunless
                </div>

                <div class="action-grid">
                    <button type="button" class="btn btn-primary btn-wide" data-share-pdf="{{ $pdfUrl }}" data-file-name="{{ $document->fileName() }}" data-share-title="{{ $meta['label'] }} {{ $document->number }}">
                        <i class="bx bxl-whatsapp"></i> Share PDF
                    </button>
                    <a href="{{ $pdfUrl }}?download=1" class="btn btn-soft"><i class="bx bx-download"></i> Download</a>
                    <a href="{{ $pdfUrl }}" target="_blank" rel="noopener" class="btn btn-soft"><i class="bx bx-printer"></i> Print</a>
                </div>

                <div class="action-list">
                    <a href="{{ route('documents.edit', $document) }}"><i class="bx bx-edit-alt"></i> Edit</a>
                    @if ($type === 'quotation')
                        <a href="{{ route('documents.create', ['invoices', 'from' => $document->id]) }}"><i class="bx bx-receipt"></i> Convert to invoice</a>
                    @endif
                    @if ($type === 'invoice')
                        <a href="{{ route('documents.create', ['warranty', 'from' => $document->id]) }}"><i class="bx bx-shield-quarter"></i> Create warranty card</a>
                    @endif
                    <a href="{{ route('documents.create', [$meta['slug'], 'copy' => $document->id]) }}"><i class="bx bx-copy"></i> Duplicate</a>
                    @if ($document->customer_phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $document->customer_phone) }}"><i class="bx bx-phone"></i> Call {{ $document->customer_phone }}</a>
                    @endif
                    <form method="POST" action="{{ route('documents.destroy', $document) }}" data-confirm="Delete {{ $document->number }}? This cannot be undone.">
                        @csrf @method('DELETE')
                        <button type="submit" class="danger"><i class="bx bx-trash"></i> Delete</button>
                    </form>
                </div>

                @if ($document->source)
                    <div class="link-note"><i class="bx bx-link-alt"></i><span>Made from {{ $document->source->meta('label') }} <a href="{{ route('documents.show', $document->source) }}">{{ $document->source->number }}</a></span></div>
                @endif
                @foreach ($document->derived as $child)
                    <div class="link-note"><i class="bx bx-link-alt"></i><span>{{ $child->meta('label') }} <a href="{{ route('documents.show', $child) }}">{{ $child->number }}</a> was made from this</span></div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
