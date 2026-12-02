<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('veiculos')
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->where('marca', 'Fiat')->where('modelo', '500');
                })->orWhere(function ($query) {
                    $query->where('marca', 'Toyota')->where('modelo', 'Yaris');
                });
            })
            ->delete();
    }

    public function down(): void
    {
    }
};
