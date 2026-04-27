<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'admin')
            ->where('status', 'pending')
            ->update(['status' => 'approved']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('role', 'admin')
            ->where('status', 'approved')
            ->update(['status' => 'pending']);
    }
};
