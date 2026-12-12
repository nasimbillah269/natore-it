<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `generals` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('generals')) {
            return;
        }

        Schema::create('generals', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->nullable();
            $table->string('subtitle', 200)->nullable();
            $table->text('meta_key')->nullable();
            $table->text('meta_dsc')->nullable();
            $table->string('logo', 100)->nullable();
            $table->string('favicon', 100)->nullable();
            $table->string('mobile', 200)->nullable();
            $table->string('email', 200)->nullable();
            $table->string('facebook_link', 300)->nullable();
            $table->string('twitter_link', 300)->nullable();
            $table->string('instagram_link', 300)->nullable();
            $table->string('linkdin_link', 300)->nullable();
            $table->string('youtube_link', 300)->nullable();
            $table->text('address')->nullable();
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
