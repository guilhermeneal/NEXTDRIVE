<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('email', 'admin@nextdrive.com')
            ->update([
                'is_admin' => true,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('email', 'admin@nextdrive.com')
            ->update([
                'is_admin' => false,
                'updated_at' => now(),
            ]);
    }
};
