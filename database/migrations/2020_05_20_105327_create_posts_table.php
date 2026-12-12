<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `posts` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('posts')) {
            return;
        }

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->string('slug', 250)->nullable();
            $table->text('excerpt')->nullable();
            $table->integer('view')->nullable()->default(0);
            $table->longText('description')->nullable();
            $table->string('seo_title', 191)->nullable();
            $table->string('seo_desc', 191)->nullable();
            $table->string('seo_keyword', 300)->nullable();
            $table->string('image', 191)->nullable();
            $table->string('banner', 191)->nullable();
            $table->boolean('status')->default(0);
            $table->boolean('fetured')->nullable()->default(0);
            $table->integer('type')->default(0)->comment('0=Post,1=Page');
            $table->integer('author_id');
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
