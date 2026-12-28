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
        Schema::create('shelters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('area_id')->constrained('areas')->restrictOnDelete();
            $table->foreignId('shelter_type_id')->constrained('shelter_types')->restrictOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('address_details');
            $table->decimal('area_size', 8, 2)->nullable();
            $table->enum('offer_type', ['rent', 'sale', 'free_hosting']);
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('building_condition', ['intact', 'partially_damaged'])->default('intact');
            $table->enum('status', ['pending', 'available', 'occupied', 'sold', 'suspended'])->default('pending');
            $table->string('ownership_doc_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shelters');
    }
};
