@php($m = \App\Models\Document::TYPES[$doc->type])
<a href="{{ route('documents.show', $doc) }}" class="doc-row t-{{ $doc->type }}">
    <span class="doc-ico"><i class="bx {{ $m['icon'] }}"></i></span>
    <span class="doc-main">
        <strong>{{ $doc->customer_name }}</strong>
        <small>{{ $doc->number }} · {{ $doc->issue_date->format('j M Y') }}</small>
    </span>
    <span class="doc-amt">
        @if ($doc->type === 'warranty')
            <strong class="until">Until {{ $doc->compressor_warranty_until?->format('M Y') }}</strong>
            @if ($showType ?? false)<span class="type-pill">{{ $m['label'] }}</span>@else<small>{{ $doc->compressor_warranty_years }} yr compressor</small>@endif
        @else
            <strong>{{ money($doc->total) }}</strong>
            @if ($showType ?? false)<span class="type-pill">{{ $m['label'] }}</span>@elseif ($doc->advance > 0)<small>Balance {{ money_plain($doc->balance()) }}</small>@endif
        @endif
    </span>
</a>
