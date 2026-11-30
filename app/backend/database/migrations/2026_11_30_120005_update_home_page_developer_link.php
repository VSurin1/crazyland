<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('home_links')
            ->where('code', 'developer')
            ->where('title', 'Onix Systems')
            ->where('href', 'https://onix-systems.com/')
            ->update([
                'title' => 'Surin Viktor',
                'href' => 'https://www.linkedin.com/in/vsurin/',
            ]);
    }

    public function down(): void
    {
        DB::table('home_links')
            ->where('code', 'developer')
            ->where('title', 'Surin Viktor')
            ->where('href', 'https://www.linkedin.com/in/vsurin/')
            ->update([
                'title' => 'Onix Systems',
                'href' => 'https://onix-systems.com/',
            ]);
    }
};
