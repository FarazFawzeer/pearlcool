<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Document;
use App\Models\PriceItem;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DocumentController extends Controller
{
    /** URL slug => type */
    public const SLUGS = ['invoices' => 'invoice', 'quotations' => 'quotation', 'warranty' => 'warranty'];

    public function index(Request $request, string $slug)
    {
        $type = self::SLUGS[$slug];

        $documents = Document::ofType($type)
            ->search($request->query('q'))
            ->latest('issue_date')->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('documents.index', [
            'type' => $type,
            'meta' => Document::TYPES[$type],
            'documents' => $documents,
            'q' => $request->query('q'),
        ]);
    }

    public function create(Request $request, string $slug)
    {
        $type = self::SLUGS[$slug];
        $document = new Document([
            'type' => $type,
            'issue_date' => now(),
            'unit_warranty_years' => (int) Setting::get('unit_warranty_years', 1),
            'compressor_warranty_years' => (int) Setting::get('compressor_warranty_years', 5),
        ]);

        if ($type === 'quotation' && ($days = (int) Setting::get('quotation_valid_days')) > 0) {
            $document->valid_until = now()->addDays($days);
        }

        $items = [];
        $source = null;

        // Prefill from another document: ?from= (convert) or ?copy= (duplicate)
        if ($id = $request->query('from') ?: $request->query('copy')) {
            $source = Document::with('items')->findOrFail($id);
            $document->fill($source->only(['customer_id', 'customer_name', 'customer_phone', 'customer_address']));
            if ($source->type !== 'warranty' && $type !== 'warranty') {
                $document->fill($source->only(['discount', 'notes']));
            }
            if ($request->query('from')) {
                $document->source_id = $source->id;
                if ($type === 'warranty') {
                    // Warranty starts on the job (invoice) date
                    $document->issue_date = $source->issue_date;
                }
            }
            $items = $source->items->map(fn ($i) => [
                'description' => $i->description,
                'mode' => $i->unit_price === null ? 'fixed' : 'priced',
                'unit_price' => $i->unit_price,
                'quantity' => $i->quantity,
                'unit' => $i->unit,
                'amount' => $i->amount,
            ])->all();
        }

        return $this->form($document, $items, $source);
    }

    public function store(Request $request, string $slug)
    {
        $type = self::SLUGS[$slug];
        $data = $this->validated($request, $type);

        $document = DB::transaction(function () use ($data, $type) {
            $document = new Document(['type' => $type]);
            $document->number = Document::nextNumber($type, true);

            return $this->persist($document, $data);
        });

        return redirect()->route('documents.show', $document)
            ->with('success', "{$document->meta('label')} {$document->number} saved");
    }

    public function show(Document $document)
    {
        $document->load('items', 'source', 'derived');

        return view('documents.show', ['document' => $document, 'meta' => Document::TYPES[$document->type]]);
    }

    public function edit(Document $document)
    {
        $document->load('items');
        $items = $document->items->map(fn ($i) => [
            'description' => $i->description,
            'mode' => $i->unit_price === null ? 'fixed' : 'priced',
            'unit_price' => $i->unit_price,
            'quantity' => $i->quantity,
            'unit' => $i->unit,
            'amount' => $i->amount,
        ])->all();

        return $this->form($document, $items, null);
    }

    public function update(Request $request, Document $document)
    {
        $data = $this->validated($request, $document->type, $document);

        DB::transaction(function () use ($document, $data) {
            $document->number = $data['number'] ?? $document->number;
            $this->persist($document, $data);
        });

        return redirect()->route('documents.show', $document)->with('success', 'Changes saved');
    }

    public function destroy(Document $document)
    {
        $slug = $document->meta('slug');
        $label = "{$document->meta('label')} {$document->number}";
        $document->delete();

        return redirect()->route('documents.index', $slug)->with('success', "{$label} deleted");
    }

    /** The printable page (also used inside the on-screen preview). */
    public function preview(Document $document)
    {
        return view('pdf.document', $this->pdfData($document, false));
    }

    public function pdf(Request $request, Document $document)
    {
        // dompdf caches font metrics here; make sure it exists on fresh installs
        if (! is_dir($fontDir = storage_path('fonts'))) {
            @mkdir($fontDir, 0775, true);
        }

        $pdf = Pdf::loadView('pdf.document', $this->pdfData($document, true))
            ->setPaper('a4')
            ->setOption(['defaultFont' => 'Ubuntu', 'isRemoteEnabled' => false, 'isFontSubsettingEnabled' => true, 'dpi' => 96]);

        return $request->boolean('download')
            ? $pdf->download($document->fileName())
            : $pdf->stream($document->fileName());
    }

    // ------------------------------------------------------------------

    private function form(Document $document, array $items, ?Document $source)
    {
        if (! $items) {
            $items = [['description' => '', 'mode' => 'priced', 'unit_price' => null, 'quantity' => 1, 'unit' => null, 'amount' => null]];
        }

        return view('documents.form', [
            'document' => $document,
            'meta' => Document::TYPES[$document->type],
            'items' => old('items', $items),
            'source' => $source,
            'nextNumber' => $document->exists ? $document->number : Document::nextNumber($document->type),
            'customers' => Customer::orderBy('name')->get(['id', 'name', 'phone', 'address']),
            'priceItems' => PriceItem::orderBy('name')->get(['id', 'name', 'price', 'unit']),
        ]);
    }

    private function validated(Request $request, string $type, ?Document $document = null): array
    {
        $isWarranty = $type === 'warranty';

        return $request->validate([
            'number' => [$document ? 'required' : 'nullable', 'string', 'max:30', Rule::unique('documents', 'number')->ignore($document?->id)],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'customer_address' => ['nullable', 'string', 'max:255'],
            'issue_date' => ['required', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'unit_warranty_years' => [$isWarranty ? 'required' : 'nullable', 'integer', 'min:0', 'max:30'],
            'compressor_warranty_years' => [$isWarranty ? 'required' : 'nullable', 'integer', 'min:0', 'max:30'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'advance' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'source_id' => ['nullable', 'integer', 'exists:documents,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:2000'],
            'items.*.mode' => ['nullable', 'in:priced,fixed'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.unit' => ['nullable', 'string', 'max:30'],
            'items.*.amount' => ['nullable', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Add at least one item.',
            'items.*.description.required' => 'Each item needs a description.',
            'customer_name.required' => 'Enter the customer name.',
        ]);
    }

    private function persist(Document $document, array $data): Document
    {
        $isWarranty = $document->type === 'warranty';
        $customer = Customer::remember($data['customer_name'], $data['customer_phone'] ?? null, $data['customer_address'] ?? null);

        $rows = [];
        $subtotal = 0;
        foreach (array_values($data['items']) as $i => $item) {
            $row = ['position' => $i, 'description' => trim($item['description']), 'unit_price' => null, 'quantity' => null, 'unit' => null, 'amount' => 0];

            if (! $isWarranty) {
                if (($item['mode'] ?? 'priced') === 'fixed') {
                    $row['amount'] = round((float) ($item['amount'] ?? 0), 2);
                } else {
                    $price = (float) ($item['unit_price'] ?? 0);
                    $qty = ($item['quantity'] ?? '') === '' || $item['quantity'] === null ? 1 : (float) $item['quantity'];
                    $row['unit_price'] = $price;
                    $row['quantity'] = $qty;
                    $row['unit'] = trim((string) ($item['unit'] ?? '')) ?: null;
                    $row['amount'] = round($price * $qty, 2);
                }
            }

            $subtotal += $row['amount'];
            $rows[] = $row;
        }

        $discount = $isWarranty ? 0 : min($subtotal, round((float) ($data['discount'] ?? 0), 2));
        $total = $subtotal - $discount;
        $issue = Carbon::parse($data['issue_date']);

        $document->fill([
            'customer_id' => $customer->id,
            'customer_name' => trim($data['customer_name']),
            'customer_phone' => $data['customer_phone'] ?? null,
            'customer_address' => $data['customer_address'] ?? null,
            'issue_date' => $issue,
            'valid_until' => $document->type === 'quotation' ? ($data['valid_until'] ?? null) : null,
            'unit_warranty_years' => $isWarranty ? $data['unit_warranty_years'] : null,
            'compressor_warranty_years' => $isWarranty ? $data['compressor_warranty_years'] : null,
            'unit_warranty_until' => $isWarranty ? $issue->copy()->addYears((int) $data['unit_warranty_years']) : null,
            'compressor_warranty_until' => $isWarranty ? $issue->copy()->addYears((int) $data['compressor_warranty_years']) : null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'advance' => $document->type === 'invoice' ? min($total, round((float) ($data['advance'] ?? 0), 2)) : 0,
            'total' => $total,
            'notes' => $data['notes'] ?? null,
        ]);

        if (! $document->exists && ! empty($data['source_id'])) {
            $document->source_id = $data['source_id'];
        }

        $document->save();
        $document->items()->delete();
        $document->items()->createMany($rows);

        return $document;
    }

    private function pdfData(Document $document, bool $forPdf): array
    {
        $document->load('items');

        return [
            'doc' => $document,
            'forPdf' => $forPdf,
            's' => Setting::values(),
            'asset' => fn (string $path) => $forPdf ? public_path($path) : asset($path),
        ];
    }
}
