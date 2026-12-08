<?php

namespace App\Http\Controllers;

use App\Models\PriceItem;
use Illuminate\Http\Request;

class PriceItemController extends Controller
{
    public function index(Request $request)
    {
        $items = PriceItem::orderBy('name')->get();

        return view('price-items.index', compact('items'));
    }

    public function store(Request $request)
    {
        PriceItem::create($this->validated($request));

        return back()->with('success', 'Item added to price list');
    }

    public function update(Request $request, PriceItem $priceItem)
    {
        $priceItem->update($this->validated($request));

        return back()->with('success', 'Price list updated');
    }

    public function destroy(PriceItem $priceItem)
    {
        $priceItem->delete();

        return back()->with('success', 'Item removed');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
