<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Admin > Mail Setting: SMTP details and the address that receives
 * contact form messages. Only adds columns, existing data is untouched.
 */
return new class extends Migration {
    private array $columns = [
        'contact_mail', 'mail_from_address', 'mail_from_name', 'mail_driver', 'mail_host',
        'mail_port', 'mail_encryption', 'mail_username', 'mail_password', 'mail_status',
    ];

    public function up(): void
    {
        if (Schema::hasColumn('generals', 'contact_mail')) {
            return;
        }
        Schema::table('generals', function (Blueprint $table) {
            $table->string('contact_mail', 191)->nullable();
            $table->string('mail_from_address', 191)->nullable();
            $table->string('mail_from_name', 191)->nullable();
            $table->string('mail_driver', 20)->default('smtp');
            $table->string('mail_host', 191)->nullable();
            $table->unsignedSmallInteger('mail_port')->nullable()->default(587);
            $table->string('mail_encryption', 10)->nullable()->default('tls');
            $table->string('mail_username', 191)->nullable();
            $table->text('mail_password')->nullable(); // stored encrypted
            $table->boolean('mail_status')->default(false);
        });
    }

    public function down(): void
    {
        $existing = array_filter($this->columns, fn ($c) => Schema::hasColumn('generals', $c));
        if ($existing) {
            Schema::table('generals', fn (Blueprint $table) => $table->dropColumn($existing));
        }
    }
};
