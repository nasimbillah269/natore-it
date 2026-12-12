<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `media` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('media')) {
            return;
        }

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->integer('page_id')->nullable();
            $table->string('image', 191)->nullable();
            $table->string('title', 250)->nullable();
            $table->boolean('type')->nullable()->default(0)->comment('0=image,1=portfolio');
            $table->integer('ctg_id')->nullable();
            $table->string('link', 300)->nullable();
            $table->string('status', 20)->nullable()->comment('temp,active,inactive');
            $table->integer('addedby_id')->nullable();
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
