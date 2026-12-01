<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique()->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Buyer
            $table->foreignId('store_id')->constrained()->cascadeOnDelete(); // Seller store
            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'ready_for_pickup',
                'shipped',
                'completed',
                'rejected',
                'cancelled'
            ])->default('pending');
            $table->enum('fulfillment_type', ['pickup', 'delivery'])->default('pickup');
            $table->string('pickup_location')->nullable();
            $table->text('delivery_address')->nullable();
            $table->decimal('total_amount', 12, 2)->default(0.00);
            $table->text('buyer_notes')->nullable();
            $table->text('seller_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->dateTime('estimated_ready_at')->nullable();
            $table->dateTime('pickup_time')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('subtotal', 12, 2);
            $table->text('notes')->nullable();
            $table->string('product_image')->nullable();
            $table->timestamps();
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('status');
            $table->text('notes')->nullable();
            $table->foreignId('changed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};

