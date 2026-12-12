<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Home page "Our Software Solutions": add an E-commerce tab after POS Software.
     */
    public function up(): void
    {
        if (DB::table('software_tabs')->where('title', 'E-commerce')->exists()) return;

        $after = (int) DB::table('software_tabs')->where('title', 'POS Software')->value('sort_order');
        $now = now();
        DB::table('software_tabs')->insert([
            'title'        => 'E-commerce',
            'icon'         => 'fa-shopping-cart',
            'image'        => 'images/software/ecommerce-1.jpg',
            'gallery'      => json_encode(['images/software/ecommerce-2.png']),
            'address_text' => 'www.yourshop.com',
            'description'  => 'Online shop with categories, offers, cart, wishlist and easy ordering.',
            'button_text'  => 'View Details',
            'details_url'  => '/multi-vendor-ecommerce',
            'ask_phone'    => true,
            'sort_order'   => max($after, (int) DB::table('software_tabs')->max('sort_order')) + 1,
            'status'       => true,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('software_tabs')->where('title', 'E-commerce')->where('image', 'images/software/ecommerce-1.jpg')->delete();
    }
};
