<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `reviews` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('reviews')) {
            return;
        }

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->nullable();
            $table->string('name', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('website', 255)->nullable();
            $table->text('content')->nullable();
            $table->integer('post_id')->nullable();
            $table->integer('star')->nullable();
            $table->string('review_date', 191)->nullable();
            $table->integer('author_id')->nullable();
            $table->integer('type')->default(0)->comment('0=review,1=comment');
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
