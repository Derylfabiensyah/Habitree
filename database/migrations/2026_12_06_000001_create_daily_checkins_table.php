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
        Schema::create('daily_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('checked_in_date');
            $table->boolean('sleep_ok')->default(false);
            $table->boolean('finance_ok')->default(false);
            $table->boolean('green_ok')->default(false);
            $table->string('note', 300)->nullable();
            $table->unsignedInteger('points_awarded')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'checked_in_date']);
        });

        Schema::table('submissions', function (Blueprint $table) {
            $table->boolean('shared_to_circle')->default(true)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn('shared_to_circle');
        });

        Schema::dropIfExists('daily_checkins');
    }
};
