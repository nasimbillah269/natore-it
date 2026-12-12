<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `menu_items` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('menu_items')) {
            return;
        }

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->integer('menu_id')->nullable();
            $table->integer('menu_lavel_id')->nullable();
            $table->integer('serialized')->default(0);
            $table->string('name', 191)->nullable();
            $table->string('link', 300)->nullable();
            $table->integer('item_type')->nullable()->comment('1=page,2=catagory');
            $table->string('icon', 191)->nullable();
            $table->string('icon_image', 191)->nullable();
            $table->boolean('target')->default(0);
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
