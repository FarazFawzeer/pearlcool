@php
    $mode = $item['mode'] ?? 'priced';
    $num = fn ($v) => ($v === null || $v === '') ? '' : (0 + $v);
@endphp
<div class="item-card" data-item>
    <div class="item-head">
        <span class="item-no" data-item-no>{{ is_numeric($i) ? $i + 1 : '' }}</span>
        @unless ($isWarranty)
            <div class="seg" role="radiogroup" aria-label="Pricing">
                <input type="radio" name="items[{{ $i }}][mode]" id="m-{{ $i }}-p" value="priced" data-mode {{ $mode !== 'fixed' ? 'checked' : '' }}>
                <label for="m-{{ $i }}-p">Price × Qty</label>
                <input type="radio" name="items[{{ $i }}][mode]" id="m-{{ $i }}-f" value="fixed" data-mode {{ $mode === 'fixed' ? 'checked' : '' }}>
                <label for="m-{{ $i }}-f">Fixed</label>
            </div>
        @endunless
        <button type="button" class="item-remove" data-remove-item aria-label="Remove item"><i class="bx bx-trash"></i></button>
    </div>

    <textarea class="form-control @if(is_numeric($i)) @error('items.'.$i.'.description') is-invalid @enderror @endif" name="items[{{ $i }}][description]" rows="2" data-autosize
              placeholder="{{ $isWarranty ? 'e.g. Daikin 12000btu inverter' : 'e.g. 24000btu Ac installation with service' }}" required>{{ $item['description'] ?? '' }}</textarea>
    @if (is_numeric($i))
        @error('items.'.$i.'.description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @endif

    @unless ($isWarranty)
        <div class="row g-2 mt-1" data-priced {{ $mode === 'fixed' ? 'hidden' : '' }}>
            <div class="col-5">
                <label class="form-label">Unit price</label>
                <input type="number" class="form-control" name="items[{{ $i }}][unit_price]" value="{{ $num($item['unit_price'] ?? null) }}" min="0" step="any" inputmode="decimal" placeholder="0" data-price>
            </div>
            <div class="col-3">
                <label class="form-label">Qty</label>
                <input type="number" class="form-control" name="items[{{ $i }}][quantity]" value="{{ $num($item['quantity'] ?? null) }}" min="0" step="any" inputmode="decimal" placeholder="1" data-qty>
            </div>
            <div class="col-4">
                <label class="form-label">Unit <span class="text-muted fw-normal">(opt.)</span></label>
                <input type="text" class="form-control" name="items[{{ $i }}][unit]" value="{{ $item['unit'] ?? '' }}" placeholder="Meter" list="unitOptions">
            </div>
        </div>
        <div class="mt-2" data-fixed {{ $mode === 'fixed' ? '' : 'hidden' }}>
            <label class="form-label">Amount</label>
            <input type="number" class="form-control" name="items[{{ $i }}][amount]" value="{{ $num($item['amount'] ?? null) }}" min="0" step="any" inputmode="decimal" placeholder="0" data-amount>
            <div class="form-text">Unit price and quantity print as “-”.</div>
        </div>
        <div class="item-total"><span>Line total</span><strong data-line-total>0</strong></div>
    @endunless
</div>
