<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->integer('stock')->default(0);
            $table->boolean('is_unlimited_stock')->default(false);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_preorder')->default(true);
            $table->unsignedInteger('min_order')->default(1);
            $table->unsignedInteger('max_order')->nullable();
            $table->string('image')->nullable();
            $table->string('po_lead_time')->nullable()->default('1 hari sebelumnya');
            $table->date('po_delivery_date')->nullable();
            $table->unsignedInteger('total_sold')->default(0);
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->timestamps();

            $table->unique(['store_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

