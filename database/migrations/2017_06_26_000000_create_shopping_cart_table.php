<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `shopping_cart` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('shopping_cart')) {
            return;
        }

        Schema::create('shopping_cart', function (Blueprint $table) {
            $table->string('id', 255);
            $table->string('instance', 255);
            $table->longText('content');
            $table->timestamps();
            $table->primary(['id', 'instance']);
        });
    }

    /**
     * Intentionally empty: a rollback must never drop a table that holds live data.
     */
    public function down(): void
    {
    }
};
