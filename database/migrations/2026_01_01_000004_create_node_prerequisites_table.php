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
        Schema::create('node_prerequisites', function (Blueprint $table) {
            $table->foreignId('node_id')->constrained('nodes')->cascadeOnDelete();
            $table->foreignId('required_node_id')->constrained('nodes')->cascadeOnDelete();

            $table->primary(['node_id', 'required_node_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('node_prerequisites');
    }
};
