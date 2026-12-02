<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_item_id')->constrained()->cascadeOnDelete();
            $table->string('ticket_number', 40)->unique();
            $table->char('qr_token_hash', 64)->unique();
            $table->string('qr_image_path')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->date('visit_date')->index();
            $table->unsignedSmallInteger('sequence');
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();

            $table->unique(['booking_item_id', 'sequence']);
            $table->index(['booking_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
