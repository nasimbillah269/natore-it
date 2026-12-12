<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `catagories` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('catagories')) {
            return;
        }

        Schema::create('catagories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->string('slug', 300)->nullable();
            $table->integer('parent_id')->nullable();
            $table->text('description')->nullable();
            $table->string('image', 191)->nullable();
            $table->string('banner', 191)->nullable();
            $table->boolean('status')->default(0);
            $table->boolean('fetured')->nullable()->default(0);
            $table->integer('type')->default(0)->comment('0=categories,1=Product Catagory,2=Post Catagory,3=post Tag');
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
