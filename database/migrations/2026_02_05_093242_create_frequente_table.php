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
        Schema::create('frequente', function (Blueprint $table) {
            $table->foreignId('employe_id')->constrained();
			$table->foreignId('campuse_id')->constrained();
            $table->primary(['employe_id', 'campuse_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frequente');
    }
};
