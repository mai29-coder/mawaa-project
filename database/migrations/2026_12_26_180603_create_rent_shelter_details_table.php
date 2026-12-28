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
        Schema::create('rent_shelter_details', function (Blueprint $table) {
            $table->foreignId('shelter_id')->primary()->constrained('shelters')->cascadeOnDelete();
            $table->integer('min_duration_months')->default(1);
            $table->integer('max_people');
            $table->enum('allowed_tenant_type', ['families', 'individuals', 'all'])->default('all');
            $table->text('terms_text')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rent_shelter_details');
    }
};
