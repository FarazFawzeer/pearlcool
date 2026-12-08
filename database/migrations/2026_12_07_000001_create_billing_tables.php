<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 50)->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
            $table->index('name');
        });

        Schema::create('price_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 12, 2)->nullable();
            $table->string('unit', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('type', 16);                 // invoice | quotation | warranty
            $table->string('number', 30)->unique();     // INV-0013
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone', 50)->nullable();
            $table->string('customer_address')->nullable();
            $table->date('issue_date');
            $table->date('valid_until')->nullable();    // quotation
            $table->unsignedTinyInteger('unit_warranty_years')->nullable();
            $table->unsignedTinyInteger('compressor_warranty_years')->nullable();
            $table->date('unit_warranty_until')->nullable();
            $table->date('compressor_warranty_until')->nullable();
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('advance', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('source_id')->nullable()->constrained('documents')->nullOnDelete();
            $table->timestamps();
            $table->index(['type', 'issue_date']);
        });

        Schema::create('document_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            $table->text('description');
            $table->decimal('unit_price', 12, 2)->nullable(); // null = fixed amount (prints "-")
            $table->decimal('quantity', 10, 2)->nullable();
            $table->string('unit', 30)->nullable();           // e.g. Meter
            $table->decimal('amount', 14, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_items');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('price_items');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('settings');
    }
};
