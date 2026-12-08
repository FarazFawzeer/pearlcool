@php
    $type = $document->type;
    $isWarranty = $type === 'warranty';
    $editing = $document->exists;
    $title = $editing ? 'Edit '.$document->number : 'New '.$meta['label'];
    $back = $editing ? route('documents.show', $document) : route('documents.index', $meta['slug']);
    $val = fn ($field, $default = null) => old($field, $document->{$field} ?? $default);
    $dateVal = fn ($field) => old($field, optional($document->{$field})->format('Y-m-d'));
@endphp

@extends('layouts.app', ['title' => $title, 'activeType' => $meta['slug']])

@section('back', $back)
@section('body-class', 'no-tabbar')

@section('content')
<form method="POST" id="docForm" class="t-{{ $type }}" novalidate
      action="{{ $editing ? route('documents.update', $document) : route('documents.store', $meta['slug']) }}"
      data-type="{{ $type }}" data-currency="{{ setting('currency', 'LKR') }}">
    @csrf
    @if ($editing) @method('PUT') @endif
    <input type="hidden" name="source_id" value="{{ old('source_id', $document->source_id) }}">

    @if ($source)
        <div class="link-note mb-3 mt-0">
            <i class="bx bx-link-alt"></i>
            <span>Filled from {{ $source->meta('label') }} <a href="{{ route('documents.show', $source) }}">{{ $source->number }}</a>. Check the details and save.</span>
        </div>
    @endif

    <div class="form-grid">
        <div>
            {{-- Customer --}}
            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bx-user"></i> Billed to</h5></div>
                <div class="card-body">
                    <div class="mb-3 customer-suggest">
                        <label class="form-label" for="customer_name">Customer name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name"
                               name="customer_name" value="{{ $val('customer_name') }}" placeholder="e.g. New Torington Bakery"
                               autocomplete="off" autocapitalize="words" required>
                        <div class="suggest-list" id="customerSuggest"></div>
                        @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-5">
                            <label class="form-label" for="customer_phone">Phone <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="tel" class="form-control" id="customer_phone" name="customer_phone" value="{{ $val('customer_phone') }}" inputmode="tel" placeholder="07X XXX XXXX">
                        </div>
                        <div class="col-sm-7">
                            <label class="form-label" for="customer_address">Address <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" class="form-control" id="customer_address" name="customer_address" value="{{ $val('customer_address') }}" placeholder="Town / address">
                        </div>
                    </div>
                    <div class="form-text mt-2">Only the name is printed on the document, like your current PDFs.</div>
                </div>
            </div>

            {{-- Items --}}
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5 class="section-title"><i class="bx bx-list-ul"></i> {{ $isWarranty ? 'Units covered' : 'Items & work' }}</h5>
                    <span class="ms-auto text-muted small" id="itemCount"></span>
                </div>
                <div class="card-body">
                    @error('items')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
                    <div id="items">
                        @foreach ($items as $i => $item)
                            @include('documents._item', ['i' => $i, 'item' => $item, 'isWarranty' => $isWarranty])
                        @endforeach
                    </div>
                    <div class="add-row">
                        <button type="button" class="btn btn-light" data-add-item><i class="bx bx-plus"></i> Add {{ $isWarranty ? 'unit' : 'item' }}</button>
                        @unless ($isWarranty)
                            <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#priceSheet"><i class="bx bx-purchase-tag-alt"></i> Price list</button>
                        @endunless
                    </div>
                </div>
            </div>

            @unless ($isWarranty)
                <div class="card">
                    <div class="card-header"><h5 class="section-title"><i class="bx bx-note"></i> Note <span class="text-muted fw-normal small">(optional, printed)</span></h5></div>
                    <div class="card-body">
                        <textarea class="form-control" name="notes" rows="2" placeholder="e.g. 3 months service warranty on repair">{{ $val('notes') }}</textarea>
                    </div>
                </div>
            @endunless
        </div>

        <div class="form-aside">
            {{-- Details --}}
            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bx-calendar"></i> Details</h5></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="number">{{ $meta['label'] }} no.</label>
                        @if ($editing)
                            <input type="text" class="form-control @error('number') is-invalid @enderror" id="number" name="number" value="{{ old('number', $document->number) }}" required>
                            @error('number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @else
                            <input type="text" class="form-control bg-light" id="number" value="{{ $nextNumber }}" readonly tabindex="-1">
                            <div class="form-text">Given automatically when you save.</div>
                        @endif
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="issue_date">{{ $isWarranty ? 'Installed / start date' : 'Date' }}</label>
                        <input type="date" class="form-control @error('issue_date') is-invalid @enderror" id="issue_date" name="issue_date" value="{{ $dateVal('issue_date') }}" required>
                        @error('issue_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @if ($type === 'quotation')
                        <div class="mb-1">
                            <label class="form-label" for="valid_until">Valid until <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="date" class="form-control @error('valid_until') is-invalid @enderror" id="valid_until" name="valid_until" value="{{ $dateVal('valid_until') }}">
                            @error('valid_until')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endif

                    @if ($isWarranty)
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label" for="unit_warranty_years">Unit (years)</label>
                                <input type="number" class="form-control" id="unit_warranty_years" name="unit_warranty_years" min="0" max="30" inputmode="numeric" value="{{ $val('unit_warranty_years', 1) }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="compressor_warranty_years">Compressor (years)</label>
                                <input type="number" class="form-control" id="compressor_warranty_years" name="compressor_warranty_years" min="0" max="30" inputmode="numeric" value="{{ $val('compressor_warranty_years', 5) }}" required>
                            </div>
                        </div>
                        <div class="warranty-preview" id="warrantyPreview"></div>
                    @endif
                </div>
            </div>

            {{-- Summary --}}
            @unless ($isWarranty)
                <div class="card">
                    <div class="card-header"><h5 class="section-title"><i class="bx bx-calculator"></i> Summary</h5></div>
                    <div class="card-body py-2">
                        <div class="summary-line"><span>Subtotal</span><strong id="sumSubtotal">0</strong></div>
                        <div class="summary-line">
                            <label for="discount" class="m-0 fw-normal">Discount</label>
                            <input type="number" class="form-control" id="discount" name="discount" min="0" step="any" inputmode="decimal" placeholder="0" value="{{ (float) $val('discount') ?: '' }}">
                        </div>
                        <div class="summary-line grand"><span>Total</span><span class="amt" id="sumTotal">0</span></div>
                        @if ($type === 'invoice')
                            <div class="summary-line">
                                <label for="advance" class="m-0 fw-normal">Advance paid</label>
                                <input type="number" class="form-control" id="advance" name="advance" min="0" step="any" inputmode="decimal" placeholder="0" value="{{ (float) $val('advance') ?: '' }}">
                            </div>
                            <div class="summary-line" id="balanceLine" hidden><span>Balance due</span><strong id="sumBalance">0</strong></div>
                        @endif
                        <div class="form-text mb-2">Discount and advance are printed only when filled.</div>
                    </div>
                </div>
            @endunless

            <div class="savebar">
                <div class="savebar-total">
                    @if ($isWarranty)
                        <small>{{ $meta['label'] }}</small><strong>{{ $editing ? $document->number : $nextNumber }}</strong>
                    @else
                        <small>Total</small><strong id="barTotal">0</strong>
                    @endif
                </div>
                <a href="{{ $back }}" class="btn btn-light btn-cancel">Cancel</a>
                <button type="submit" class="btn btn-primary" data-saving-text="Saving…"><i class="bx bx-check"></i> Save {{ $isWarranty ? 'Card' : $meta['label'] }}</button>
            </div>
        </div>
    </div>
</form>

<template id="itemTemplate">
    @include('documents._item', ['i' => '__i__', 'item' => ['description' => '', 'mode' => 'priced', 'unit_price' => null, 'quantity' => 1, 'unit' => null, 'amount' => null], 'isWarranty' => $isWarranty])
</template>

<datalist id="unitOptions">
    <option value="Meter"><option value="Feet"><option value="pcs"><option value="Kg"><option value="Units">
</datalist>

<script type="application/json" id="customersData">@json($customers)</script>
<script type="application/json" id="priceData">@json($priceItems)</script>
@endsection

@push('modals')
@unless ($isWarranty)
<div class="modal fade sheet" id="priceSheet" tabindex="-1" aria-labelledby="priceSheetTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="priceSheetTitle">Add from price list</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="list-toolbar mb-2">
                    <div class="search">
                        <i class="bx bx-search"></i>
                        <input type="search" class="form-control" id="priceSearch" placeholder="Search…" autocomplete="off">
                    </div>
                </div>
                <div class="pick-list" id="priceList"></div>
                <div class="text-center mt-3">
                    <a href="{{ route('price-items.index') }}" class="small fw-semibold">Edit price list</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endunless
@endpush
