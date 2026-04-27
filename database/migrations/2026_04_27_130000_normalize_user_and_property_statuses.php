<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (Schema::hasColumn('users', 'status')) {
            if ($driver === 'sqlite') {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('status', 20)->default('active')->change();
                });
            } else {
                DB::statement("ALTER TABLE users MODIFY status VARCHAR(20) NOT NULL DEFAULT 'active'");
            }

            DB::table('users')
                ->whereIn('status', ['approved', 'pending'])
                ->update(['status' => 'active']);

            DB::table('users')
                ->whereIn('status', ['rejected', 'inactive'])
                ->update(['status' => 'inactive']);
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('status', 20)->default('active')->after('email')->index();
            });
        }

        if (Schema::hasColumn('properties', 'status')) {
            DB::table('properties')
                ->whereIn('status', ['approved', 'active'])
                ->update(['status' => 'active']);

            DB::table('properties')
                ->whereIn('status', ['rejected', 'draft', 'inactive'])
                ->update(['status' => 'inactive']);

            DB::table('properties')
                ->whereIn('status', ['submitted', 'pending'])
                ->update(['status' => 'pending']);

            if ($driver === 'sqlite') {
                Schema::table('properties', function (Blueprint $table) {
                    $table->string('status', 20)->default('pending')->change();
                });
            } else {
                DB::statement("ALTER TABLE properties MODIFY status VARCHAR(20) NOT NULL DEFAULT 'pending'");
            }
        } else {
            Schema::table('properties', function (Blueprint $table) {
                $table->string('status', 20)->default('pending')->after('rules')->index();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        DB::table('users')
            ->where('status', 'active')
            ->update(['status' => 'approved']);

        DB::table('users')
            ->where('status', 'inactive')
            ->update(['status' => 'rejected']);

        if ($driver === 'sqlite') {
            Schema::table('users', function (Blueprint $table) {
                $table->string('status', 20)->default('pending')->change();
            });
        } else {
            DB::statement("ALTER TABLE users MODIFY status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending'");
        }

        DB::table('properties')
            ->where('status', 'active')
            ->update(['status' => 'approved']);

        DB::table('properties')
            ->where('status', 'inactive')
            ->update(['status' => 'rejected']);

        DB::table('properties')
            ->where('status', 'pending')
            ->update(['status' => 'submitted']);

        if ($driver === 'sqlite') {
            Schema::table('properties', function (Blueprint $table) {
                $table->string('status', 30)->default('draft')->change();
            });
        } else {
            DB::statement("ALTER TABLE properties MODIFY status VARCHAR(30) NOT NULL DEFAULT 'draft'");
        }
    }
};
