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
        Schema::create('rent_requests', function (Blueprint $table) {
            $table->foreignId('request_id')->primary()->constrained('requests')->cascadeOnDelete();
            $table->date('start_date');
            $table->integer('duration_months');
            $table->integer('people_count');
            $table->enum('applicant_type', ['family', 'individuals']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rent_requests');
    }
};
