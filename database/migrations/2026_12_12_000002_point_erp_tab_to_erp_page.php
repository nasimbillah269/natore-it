<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Home page ERP tab: "View Details" now opens the new ERP Software page.
     */
    public function up(): void
    {
        DB::table('software_tabs')->where('title', 'ERP Software')->where('details_url', '/software-solution')
            ->update(['details_url' => '/erp-software', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('software_tabs')->where('title', 'ERP Software')->where('details_url', '/erp-software')
            ->update(['details_url' => '/software-solution']);
    }
};
