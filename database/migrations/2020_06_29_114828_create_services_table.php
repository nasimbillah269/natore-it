<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `services` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('services')) {
            return;
        }

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->string('sub_title', 250)->nullable();
            $table->string('slug', 250)->nullable();
            $table->text('description')->nullable();
            $table->string('banner', 191)->nullable();
            $table->string('image', 191)->nullable();
            $table->integer('ctg_id')->nullable();
            $table->string('seo_title', 191)->nullable();
            $table->string('seo_desc', 191)->nullable();
            $table->string('seo_keyword', 300)->nullable();
            $table->integer('type')->nullable();
            $table->boolean('status')->default(0);
            $table->boolean('fetured')->default(0);
            $table->integer('author_id')->nullable();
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
