<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('settings', ['s' => Setting::values(), 'user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:120'],
            'business_email' => ['nullable', 'email', 'max:120'],
            'business_phones' => ['nullable', 'string', 'max:120'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_account_name' => ['nullable', 'string', 'max:120'],
            'bank_account_no' => ['nullable', 'string', 'max:60'],
            'currency' => ['required', 'string', 'max:8'],
            'invoice_prefix' => ['nullable', 'string', 'max:10'],
            'invoice_next' => ['required', 'integer', 'min:1'],
            'quotation_prefix' => ['nullable', 'string', 'max:10'],
            'quotation_next' => ['required', 'integer', 'min:1'],
            'warranty_prefix' => ['nullable', 'string', 'max:10'],
            'warranty_next' => ['required', 'integer', 'min:1'],
            'quotation_valid_days' => ['required', 'integer', 'min:0', 'max:365'],
            'unit_warranty_years' => ['required', 'integer', 'min:0', 'max:30'],
            'compressor_warranty_years' => ['required', 'integer', 'min:0', 'max:30'],
        ]);

        Setting::put(array_map(fn ($v) => (string) ($v ?? ''), $data));

        return back()->with('success', 'Settings saved');
    }

    public function updateAccount(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.current_password' => 'Current password is not correct.',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return back()->with('success', 'Account updated');
    }
}
