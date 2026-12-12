<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `pages` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('pages')) {
            return;
        }

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->string('slug', 250)->nullable();
            $table->longText('description')->nullable();
            $table->string('banner', 191)->nullable();
            $table->string('seo_title', 191)->nullable();
            $table->string('seo_desc', 191)->nullable();
            $table->string('seo_keyword', 300)->nullable();
            $table->boolean('status')->nullable()->default(0);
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
