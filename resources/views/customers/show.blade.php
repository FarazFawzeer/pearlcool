@extends('layouts.app', ['title' => $customer->name])

@section('back', route('customers.index'))

@section('content')
<div class="view-grid">
    <div>
        <div class="card card-list">
            <div class="card-header"><h5 class="section-title"><i class="bx bx-folder"></i> Documents</h5></div>
            @forelse ($customer->documents as $doc)
                @include('documents._row', ['doc' => $doc, 'showType' => true])
            @empty
                <div class="empty-state"><div class="icon"><i class="bx bx-file-blank"></i></div><h5>No documents</h5></div>
            @endforelse
        </div>
    </div>

    <div class="view-aside">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="avatar-circle" style="width:52px;height:52px;font-size:1.1rem">{{ $customer->initials }}</span>
                    <div style="min-width:0">
                        <h3 class="h5 fw-bold mb-0 text-truncate">{{ $customer->name }}</h3>
                        <small class="text-muted">Invoiced {{ money($invoiced) }}</small>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-3" style="grid-template-columns:1fr 1fr">
                    @if ($customer->phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $customer->phone) }}" class="btn btn-soft"><i class="bx bx-phone"></i> Call</a>
                        <a href="https://wa.me/{{ preg_replace('/^0/', '94', preg_replace('/[^0-9]/', '', $customer->phone)) }}" target="_blank" rel="noopener" class="btn btn-soft"><i class="bx bxl-whatsapp"></i> WhatsApp</a>
                    @endif
                </div>

                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="name">Name</label>
                        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $customer->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" inputmode="tel">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="address">Address</label>
                        <input class="form-control" id="address" name="address" value="{{ old('address', $customer->address) }}">
                    </div>
                    <button class="btn btn-primary w-100" type="submit"><i class="bx bx-check"></i> Save</button>
                </form>

                <form method="POST" action="{{ route('customers.destroy', $customer) }}" class="mt-2" data-confirm="Remove {{ $customer->name }} from customers? Their documents are kept.">
                    @csrf @method('DELETE')
                    <button class="btn btn-link text-danger w-100" type="submit"><i class="bx bx-trash"></i> Remove customer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
