<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Extra slider images for a software tab. The main `image` is the first slide,
     * `gallery` (JSON list of paths inside public/) holds the rest.
     */
    public function up(): void
    {
        Schema::table('software_tabs', function (Blueprint $table) {
            $table->text('gallery')->nullable()->after('image');
        });

        // ERP tab: replace the old single screenshot with the new 4-slide dashboard set
        DB::table('software_tabs')->where('title', 'ERP Software')->update([
            'image'   => 'images/software/erp-dashboard-1.png',
            'gallery' => json_encode(['images/software/erp-dashboard-2.png', 'images/software/erp-dashboard-3.png', 'images/software/erp-dashboard-4.png']),
        ]);
    }

    public function down(): void
    {
        DB::table('software_tabs')->where('title', 'ERP Software')->update(['image' => 'images/Admin-Panel.jpg']);
        Schema::table('software_tabs', function (Blueprint $table) {
            $table->dropColumn('gallery');
        });
    }
};
