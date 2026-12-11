<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('dispatch_items')) {
            Schema::create('dispatch_items', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('dispatch_id')->constrained('dispatches')->cascadeOnDelete();
                $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
                $table->decimal('quantity', 15, 3);
                $table->string('unit', 50)->nullable();
                $table->string('product_name_snapshot');
                $table->decimal('unit_price_snapshot', 15, 2)->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->index(['dispatch_id']);
                $table->index(['order_item_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dispatch_items');
    }
};