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
        Schema::table('teams', function (Blueprint $table) {
            $table->string('primary_color')->default('#4f46e5')->nullable(); // Default: Indigo 600
            $table->string('secondary_color')->default('#ffffff')->nullable();
            $table->string('button_color')->default('#4f46e5')->nullable();
            $table->string('text_color')->default('#111827')->nullable(); // Default: Gray 900
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn(['primary_color', 'secondary_color', 'button_color', 'text_color']);
        });
    }
};
