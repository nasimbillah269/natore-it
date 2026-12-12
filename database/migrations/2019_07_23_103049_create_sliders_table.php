<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `sliders` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('sliders')) {
            return;
        }

        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('image', 191)->default('slider.png');
            $table->string('title', 300)->nullable();
            $table->string('subtitle', 255)->nullable();
            $table->text('texts')->nullable();
            $table->string('link', 500)->nullable();
            $table->string('button_text', 191)->nullable();
            $table->integer('type')->default(0)->comment('0=home slider');
            $table->boolean('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Intentionally empty: a rollback must never drop a table that holds live data.
     */
    public function down(): void
    {
    }
};
