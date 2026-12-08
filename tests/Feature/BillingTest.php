<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::create(['name' => 'Owner', 'email' => 'owner@test.local', 'password' => 'secret123']);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Sign in');
    }

    public function test_quotation_totals_numbering_and_pdf(): void
    {
        $this->actingAs($this->owner());

        $this->post('/quotations', [
            'customer_name' => 'B MART',
            'issue_date' => '2026-12-05',
            'items' => [
                ['description' => '24000btu Ac installation with service', 'mode' => 'priced', 'unit_price' => 15000, 'quantity' => 2],
                ['description' => "Ac 1, 24000btu.\nExtra copper pipe", 'mode' => 'priced', 'unit_price' => 6000, 'quantity' => 12, 'unit' => 'Meter'],
                ['description' => 'Casing and drain pipe', 'mode' => 'fixed', 'amount' => 10000],
                ['description' => 'Outdoor bracket', 'mode' => 'priced', 'unit_price' => 2500, 'quantity' => ''],
            ],
        ])->assertRedirect();

        $doc = Document::with('items')->firstOrFail();
        $this->assertSame('QT-0005', $doc->number);
        $this->assertEquals(30000 + 72000 + 10000 + 2500, $doc->total);
        $this->assertNull($doc->items[2]->unit_price);           // fixed amount prints "-"
        $this->assertSame('-', $doc->items[2]->quantityLabel());
        $this->assertSame('12 Meter', $doc->items[1]->quantityLabel());
        $this->assertEquals(1, $doc->items[3]->quantity);        // empty qty = 1
        $this->assertSame('6', Setting::get('quotation_next'));  // counter advanced

        $this->get("/documents/{$doc->id}")->assertOk()->assertSee('B MART');
        $this->get("/documents/{$doc->id}/preview")->assertOk()->assertSee('LKR 114,500')->assertSee('QT-0005')->assertDontSee('No. QT-0005');
        $this->get("/documents/{$doc->id}/pdf")->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_invoice_discount_advance_and_warranty_dates(): void
    {
        $this->actingAs($this->owner());

        $this->post('/invoices', [
            'customer_name' => 'Sujith',
            'customer_phone' => '0771234567',
            'issue_date' => '2026-12-01',
            'discount' => 1000,
            'advance' => 5000,
            'items' => [['description' => 'Daikin 12000btu inverter installation', 'mode' => 'priced', 'unit_price' => 12000, 'quantity' => 1]],
        ])->assertRedirect();

        $invoice = Document::firstOrFail();
        $this->assertSame('INV-0013', $invoice->number);
        $this->assertEquals(11000, $invoice->total);
        $this->assertEquals(6000, $invoice->balance());
        $this->assertSame('0771234567', $invoice->customer->phone);

        $this->get("/warranty/new?from={$invoice->id}")->assertOk()->assertSee('Sujith');

        $this->post('/warranty', [
            'customer_name' => 'Sujith',
            'issue_date' => '2026-12-01',
            'unit_warranty_years' => 1,
            'compressor_warranty_years' => 5,
            'source_id' => $invoice->id,
            'items' => [['description' => 'Daikin 12000btu inverter']],
        ])->assertRedirect();

        $card = Document::ofType('warranty')->firstOrFail();
        $this->assertSame('WC-0003', $card->number);
        $this->assertSame('2027-12-01', $card->unit_warranty_until->toDateString());
        $this->assertSame('2031-12-01', $card->compressor_warranty_until->toDateString());
        $this->assertSame($invoice->id, $card->source_id);
        $this->assertSame(1, \App\Models\Customer::count()); // same customer reused

        $this->get("/documents/{$card->id}/preview")->assertOk()->assertSee('01/12/2026 to 01/12/2031');
    }

    public function test_validation_keeps_the_user_on_the_form(): void
    {
        $this->actingAs($this->owner());

        $this->from('/invoices/new')->post('/invoices', ['customer_name' => '', 'issue_date' => '2026-12-01', 'items' => [['description' => '']]])
            ->assertRedirect('/invoices/new')
            ->assertSessionHasErrors(['customer_name', 'items.0.description']);

        $this->assertSame(0, Document::count());
        $this->assertSame('13', Setting::get('invoice_next')); // no number wasted
    }

    public function test_pages_render(): void
    {
        $this->actingAs($this->owner());

        foreach (['/', '/invoices', '/quotations', '/warranty', '/invoices/new', '/quotations/new', '/warranty/new', '/customers', '/price-list', '/settings'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
