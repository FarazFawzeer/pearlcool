<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $customers = Customer::query()
            ->withCount('documents')
            ->withSum(['documents as invoiced' => fn ($d) => $d->where('type', 'invoice')], 'total')
            ->when($q, fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('customers.index', compact('customers', 'q'));
    }

    public function show(Customer $customer)
    {
        $customer->load('documents');
        $invoiced = $customer->documents->where('type', 'invoice')->sum('total');

        return view('customers.show', compact('customer', 'invoiced'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $customer->update($data);

        return back()->with('success', 'Customer updated');
    }

    public function destroy(Customer $customer)
    {
        // Documents keep their own copy of the customer name, so nothing is lost.
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer removed');
    }
}
