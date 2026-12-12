<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Home page "Our Software Solutions" tabs, editable from Admin > Software Tabs.
     */
    public function up(): void
    {
        Schema::create('software_tabs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('icon', 60)->default('fa-cogs');
            $table->string('image', 255)->nullable();          // path inside public/, e.g. images/software/x.jpg
            $table->string('address_text', 150)->nullable();   // text shown in the fake browser address bar
            $table->string('description', 255)->nullable();
            $table->string('button_text', 50)->default('View Details');
            $table->string('details_url', 255)->nullable();    // "/crm-software" or a full https:// link
            $table->boolean('ask_phone')->default(true);       // show the phone-number popup before opening the link
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // section heading (kicker / title / subtitle) lives with the other site settings
        Schema::table('generals', function (Blueprint $table) {
            $table->string('soft_kicker', 150)->nullable();
            $table->string('soft_title', 200)->nullable();
            $table->string('soft_subtitle', 255)->nullable();
        });

        // leads now store the tab title (e.g. "CRM Software"), not a 3-letter code
        Schema::table('software_leads', function (Blueprint $table) {
            $table->string('software', 100)->change();
        });

        // start with the content that was on the page
        $now = now();
        DB::table('software_tabs')->insert([
            ['title' => 'ERP Software', 'icon' => 'fa-cogs', 'image' => 'images/Admin-Panel.jpg', 'address_text' => 'admin.natoreit.com / erp / dashboard',
             'description' => 'Orders, sales, vendors, products and reports in one admin panel.', 'button_text' => 'View Details',
             'details_url' => '/software-solution', 'ask_phone' => true, 'sort_order' => 1, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'CRM Software', 'icon' => 'fa-users', 'image' => 'images/crm.webp', 'address_text' => 'admin.natoreit.com / crm / dashboard',
             'description' => 'Leads, customers, follow-ups and team performance at a glance.', 'button_text' => 'View Details',
             'details_url' => '/crm-software', 'ask_phone' => true, 'sort_order' => 2, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'POS Software', 'icon' => 'fa-shopping-basket', 'image' => 'images/pos.webp', 'address_text' => 'admin.natoreit.com / pos / sale',
             'description' => 'Fast billing, stock, purchases and customer due in one screen.', 'button_text' => 'View Details',
             'details_url' => '/pos-software', 'ask_phone' => true, 'sort_order' => 3, 'status' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('generals')->update([
            'soft_kicker'   => 'Our Software Solutions',
            'soft_title'    => 'Smart Software to Run Your Business',
            'soft_subtitle' => 'Explore a live look at the admin panels of our ERP, CRM and POS software.',
        ]);

        // old leads stored ERP / CRM / POS: show them with the full tab title
        DB::table('software_leads')->where('software', 'ERP')->update(['software' => 'ERP Software']);
        DB::table('software_leads')->where('software', 'CRM')->update(['software' => 'CRM Software']);
        DB::table('software_leads')->where('software', 'POS')->update(['software' => 'POS Software']);
    }

    public function down(): void
    {
        Schema::dropIfExists('software_tabs');
        Schema::table('generals', function (Blueprint $table) {
            $table->dropColumn(['soft_kicker', 'soft_title', 'soft_subtitle']);
        });
    }
};
