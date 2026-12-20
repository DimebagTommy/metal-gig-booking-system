<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up(): void
    {
            Schema::create('gigs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('venue_id')->constrained('venues');
                $table->string('name');
                $table->string('bands');
                $table->string('genre', 100);
                $table->dateTime('starts_at');
                $table->decimal('ticket_price', 8, 2);
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gigs');
    }
};
