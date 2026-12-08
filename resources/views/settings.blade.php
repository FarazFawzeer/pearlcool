@extends('layouts.app', ['title' => 'Settings', 'subtitle' => 'Business & account'])

@php
    $f = fn ($k) => old($k, $s[$k] ?? '');
    $input = function ($name, $label, $type = 'text', $attrs = '') use ($f, $errors) {
        $invalid = $errors->has($name) ? ' is-invalid' : '';
        $err = $errors->first($name) ? '<div class="invalid-feedback">'.e($errors->first($name)).'</div>' : '';
        return '<label class="form-label" for="'.$name.'">'.e($label).'</label>'
            .'<input type="'.$type.'" class="form-control'.$invalid.'" id="'.$name.'" name="'.$name.'" value="'.e($f($name)).'" '.$attrs.'>'.$err;
    };
@endphp

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf @method('PUT')

            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bx-store-alt"></i> Business (printed in the footer)</h5></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">{!! $input('business_name', 'Business name', 'text', 'required') !!}</div>
                        <div class="col-sm-6">{!! $input('business_email', 'Email', 'email', 'inputmode="email"') !!}</div>
                        <div class="col-sm-8">{!! $input('business_phones', 'Phone numbers', 'text', 'placeholder="0768003174 | 0771673748"') !!}</div>
                        <div class="col-sm-4">{!! $input('currency', 'Currency', 'text', 'required maxlength="8"') !!}</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bxs-bank"></i> Bank details (“For payment”)</h5></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-4">{!! $input('bank_name', 'Bank') !!}</div>
                        <div class="col-sm-4">{!! $input('bank_account_name', 'Account name') !!}</div>
                        <div class="col-sm-4">{!! $input('bank_account_no', 'Account no.', 'text', 'inputmode="numeric"') !!}</div>
                    </div>
                    <div class="form-text mt-2">Leave bank and account no. empty to hide the “For payment” block.</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="section-title"><i class="bx bx-hash"></i> Numbering &amp; defaults</h5></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6 col-sm-3">{!! $input('invoice_prefix', 'Invoice prefix') !!}</div>
                        <div class="col-6 col-sm-3">{!! $input('invoice_next', 'Next invoice no.', 'number', 'min="1" required inputmode="numeric"') !!}</div>
                        <div class="col-6 col-sm-3">{!! $input('quotation_prefix', 'Quotation prefix') !!}</div>
                        <div class="col-6 col-sm-3">{!! $input('quotation_next', 'Next quotation no.', 'number', 'min="1" required inputmode="numeric"') !!}</div>
                        <div class="col-6 col-sm-3">{!! $input('warranty_prefix', 'Warranty prefix') !!}</div>
                        <div class="col-6 col-sm-3">{!! $input('warranty_next', 'Next warranty no.', 'number', 'min="1" required inputmode="numeric"') !!}</div>
                        <div class="col-12 col-sm-6">{!! $input('quotation_valid_days', 'Quotation valid for (days, 0 = not shown)', 'number', 'min="0" required inputmode="numeric"') !!}</div>
                        <div class="col-6">{!! $input('unit_warranty_years', 'Unit warranty (years)', 'number', 'min="0" required inputmode="numeric"') !!}</div>
                        <div class="col-6">{!! $input('compressor_warranty_years', 'Compressor warranty (years)', 'number', 'min="0" required inputmode="numeric"') !!}</div>
                    </div>
                </div>
            </div>

            <button class="btn btn-primary btn-lg w-100 mb-3" type="submit"><i class="bx bx-check"></i> Save settings</button>
        </form>
    </div>

    <div class="col-lg-4">
        <form method="POST" action="{{ route('settings.account') }}" class="card">
            @csrf @method('PUT')
            <div class="card-header"><h5 class="section-title"><i class="bx bx-lock-alt"></i> Login &amp; password</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="acc-name">Your name</label>
                    <input class="form-control @error('name') is-invalid @enderror" id="acc-name" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="acc-email">Login email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="acc-email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <hr class="my-3">
                <p class="small text-muted mb-2">Change password (leave empty to keep it)</p>
                <div class="mb-2">
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" name="current_password" placeholder="Current password" autocomplete="current-password">
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-2">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="New password" autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="password_confirmation" placeholder="Repeat new password" autocomplete="new-password">
                </div>
                <button class="btn btn-primary w-100" type="submit">Update login</button>
            </div>
        </form>

        <div class="card">
            <div class="card-body">
                <h5 class="section-title mb-2"><i class="bx bx-mobile-alt"></i> Use it like an app</h5>
                <p class="small text-muted mb-2">On Android Chrome: menu <b>⋮</b> → <b>Add to Home screen</b>. On iPhone Safari: <b>Share</b> → <b>Add to Home Screen</b>.</p>
                <button type="button" class="btn btn-soft w-100" id="installBtn" hidden><i class="bx bx-download"></i> Install app</button>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="d-lg-none">
            @csrf
            <button class="btn btn-light w-100 text-danger" type="submit"><i class="bx bx-log-out"></i> Log out</button>
        </form>
    </div>
</div>
@endsection
