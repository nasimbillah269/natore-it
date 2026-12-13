<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Home page software tabs: "ERP Software" is now "Garments ERP Software".
     * Only renames the row if it still has the old title (an admin edit is never overwritten).
     */
    public function up(): void
    {
        DB::table('software_tabs')->where('title', 'ERP Software')->update(['title' => 'Garments ERP Software']);
    }

    public function down(): void
    {
        DB::table('software_tabs')->where('title', 'Garments ERP Software')->update(['title' => 'ERP Software']);
    }
};
