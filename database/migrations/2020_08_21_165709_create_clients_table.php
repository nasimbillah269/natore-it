<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `clients` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('clients')) {
            return;
        }

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->string('slug', 350)->nullable();
            $table->text('description')->nullable();
            $table->string('logo', 191)->nullable();
            $table->string('banner', 191)->nullable();
            $table->integer('type')->nullable();
            $table->boolean('fetured')->default(0);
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
