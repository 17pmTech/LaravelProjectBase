<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', 'business_id')) {
            if (! Schema::hasTable('legacy_orders_backup')) {
                Schema::rename('orders', 'legacy_orders_backup');
            } else {
                Schema::dropIfExists('orders_legacy_conflict');
                Schema::rename('orders', 'orders_legacy_conflict');
            }
        }

        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('business_id')->constrained()->cascadeOnDelete();
                $table->string('order_number', 50);
                $table->string('customer_name');
                $table->string('customer_mobile', 30);
                $table->string('customer_email')->nullable();
                $table->string('customer_company')->nullable();
                $table->text('customer_address')->nullable();
                $table->string('customer_city')->nullable();
                $table->string('customer_state')->nullable();
                $table->string('customer_pincode', 20)->nullable();
                $table->date('order_date');
                $table->date('expected_dispatch_date')->nullable();
                $table->text('notes')->nullable();
                $table->text('internal_notes')->nullable();
                $table->decimal('subtotal', 15, 2)->default(0);
                $table->decimal('discount_amount', 15, 2)->default(0);
                $table->decimal('tax_amount', 15, 2)->default(0);
                $table->decimal('total_amount', 15, 2)->default(0);
                $table->string('status', 30)->default('pending');
                $table->string('dispatch_status', 40)->default('not_dispatched');
                $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('last_edited_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->unique(['business_id', 'order_number']);
                $table->index(['business_id', 'order_date']);
                $table->index(['business_id', 'created_by']);
                $table->index(['business_id', 'assigned_to']);
                $table->index(['business_id', 'status', 'dispatch_status']);
                $table->index(['business_id', 'dispatch_status']);
            });
        }

        if (! Schema::hasTable('order_sequences')) {
            Schema::create('order_sequences', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('business_id')->unique()->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('last_number')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_sequences');
        Schema::dropIfExists('orders');
    }
};