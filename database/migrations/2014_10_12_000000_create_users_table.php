<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Same structure as the live `users` table. If the table already exists
     * (live or imported database) nothing is touched, so its data is kept.
     */
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            return;
        }

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->integer('role_id')->default(2);
            $table->integer('permission_id')->nullable()->default(0);
            $table->string('name', 191);
            $table->string('slug', 250)->nullable();
            $table->string('mobile', 250)->nullable();
            $table->string('email', 191)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('image', 191)->nullable();
            $table->text('about')->nullable();
            $table->string('designation', 191)->nullable();
            $table->text('address')->nullable();
            $table->string('password', 191);
            $table->string('show_password', 191)->nullable();
            $table->string('reset_code', 250)->nullable();
            $table->string('reset_url', 250)->nullable();
            $table->integer('serial')->nullable();
            $table->rememberToken();
            $table->boolean('status')->default(1);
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
