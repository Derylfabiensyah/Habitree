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
        Schema::create('nodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_tree_id')->constrained('skill_trees')->cascadeOnDelete();
            $table->unsignedTinyInteger('node_number');
            $table->string('title');
            $table->text('description');
            $table->text('quest_prompt');
            $table->unsignedInteger('xp_reward')->default(100);
            $table->timestamps();

            $table->unique(['skill_tree_id', 'node_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nodes');
    }
};
