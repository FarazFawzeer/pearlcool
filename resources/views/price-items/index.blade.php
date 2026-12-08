@extends('layouts.app', ['title' => 'Price List', 'subtitle' => 'Common jobs & parts'])

@section('actions')
    <button type="button" class="btn btn-primary" data-price-edit='{"id":null,"name":"","price":null,"unit":""}'>
        <i class="bx bx-plus"></i><span class="d-none d-sm-inline">Add item</span>
    </button>
@endsection

@section('content')
    <p class="text-muted mb-3">Common jobs and parts. Add them to an invoice or quotation in one tap.</p>

    <div class="card card-list">
        @forelse ($items as $item)
            <button type="button" class="doc-row"
                    data-price-edit="{{ json_encode($item->only('id', 'name', 'price', 'unit')) }}">
                <span class="doc-ico"><i class="bx bx-purchase-tag-alt"></i></span>
                <span class="doc-main"><strong>{{ $item->name }}</strong>
                    <small>{{ $item->unit ? 'per '.$item->unit : 'per job / piece' }}</small></span>
                <span class="doc-amt"><strong>{{ $item->price !== null ? money($item->price) : 'Ask price' }}</strong><small>Tap to edit</small></span>
            </button>
        @empty
            <div class="empty-state">
                <div class="icon"><i class="bx bx-purchase-tag-alt"></i></div>
                <h5>Price list is empty</h5>
                <p class="mb-0">Add the jobs and parts you charge for most.</p>
            </div>
        @endforelse
    </div>
@endsection

@push('modals')
<div class="modal fade sheet" id="priceEdit" tabindex="-1" aria-labelledby="priceEditTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" id="priceEditForm" data-store="{{ route('price-items.store') }}" data-update="{{ url('price-list') }}">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <div class="modal-header">
                <h5 class="modal-title" id="priceEditTitle">Price list item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="pe-name">Name</label>
                    <textarea class="form-control" id="pe-name" name="name" rows="2" required></textarea>
                </div>
                <div class="row g-2">
                    <div class="col-7">
                        <label class="form-label" for="pe-price">Price ({{ setting('currency') }})</label>
                        <input type="number" class="form-control" id="pe-price" name="price" min="0" step="any" inputmode="decimal" placeholder="Leave empty to type later">
                    </div>
                    <div class="col-5">
                        <label class="form-label" for="pe-unit">Unit (opt.)</label>
                        <input class="form-control" id="pe-unit" name="unit" placeholder="Meter">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link text-danger me-auto" id="pe-delete" hidden><i class="bx bx-trash"></i> Delete</button>
                <button type="submit" class="btn btn-primary px-4"><i class="bx bx-check"></i> Save</button>
            </div>
        </form>
    </div>
</div>
<form method="POST" id="priceDeleteForm" hidden>@csrf @method('DELETE')</form>
@endpush
