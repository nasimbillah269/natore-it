<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `brands` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('brands')) {
            return;
        }

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191)->nullable();
            $table->string('slug', 350)->nullable();
            $table->text('description')->nullable();
            $table->string('logo', 191)->nullable();
            $table->string('link', 500)->nullable();
            $table->boolean('fetured')->nullable()->default(0);
            $table->boolean('status')->default(0);
            $table->integer('type')->default(0)->comment('0=brands,1=news & event,2comercial,press releace');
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
