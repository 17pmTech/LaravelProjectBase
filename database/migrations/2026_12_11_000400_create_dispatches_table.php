<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('dispatches')) {
            Schema::create('dispatches', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('business_id')->constrained()->cascadeOnDelete();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->string('dispatch_number', 50);
                $table->date('dispatch_date');
                $table->string('dispatch_type', 20);
                $table->string('status', 20)->default('confirmed');
                $table->string('reference_number')->nullable();
                $table->string('transport_name')->nullable();
                $table->string('vehicle_number')->nullable();
                $table->string('driver_name')->nullable();
                $table->string('driver_mobile', 30)->nullable();
                $table->string('lr_number')->nullable();
                $table->string('eway_bill_number')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('dispatched_by')->constrained('users')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['business_id', 'dispatch_number']);
                $table->index(['business_id', 'dispatch_date']);
                $table->index(['business_id', 'order_id']);
                $table->index(['order_id', 'dispatch_date']);
            });
        }

        if (! Schema::hasTable('dispatch_sequences')) {
            Schema::create('dispatch_sequences', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('business_id')->unique()->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('last_number')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('dispatch_sequences');
        Schema::dropIfExists('dispatches');
    }
};