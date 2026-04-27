<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'subtotal')) {
                $table->decimal('subtotal', 14, 2)->default(0)->after('check_out');
            }

            if (! Schema::hasColumn('bookings', 'total_payment')) {
                $table->decimal('total_payment', 14, 2)->default(0)->after('service_fee');
            }
        });

        DB::table('bookings')
            ->where(function ($query) {
                $query->whereNull('subtotal')->orWhere('subtotal', 0);
            })
            ->update([
                'subtotal' => DB::raw('COALESCE(owner_income, 0)'),
            ]);

        DB::table('bookings')
            ->where(function ($query) {
                $query->whereNull('total_payment')->orWhere('total_payment', 0);
            })
            ->update([
                'total_payment' => DB::raw('COALESCE(total_price, 0)'),
            ]);

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasColumn('bookings', 'status')) {
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'confirmed', 'approved', 'rejected', 'cancelled') DEFAULT 'pending'");
        }

        DB::table('bookings')
            ->where('status', 'confirmed')
            ->update(['status' => 'approved']);

        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasColumn('bookings', 'status')) {
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'approved', 'rejected', 'cancelled') DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasColumn('bookings', 'status')) {
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'confirmed', 'approved', 'rejected', 'cancelled') DEFAULT 'pending'");
        }

        DB::table('bookings')
            ->where('status', 'approved')
            ->update(['status' => 'confirmed']);

        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasColumn('bookings', 'status')) {
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'confirmed', 'rejected', 'cancelled') DEFAULT 'pending'");
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'total_payment')) {
                $table->dropColumn('total_payment');
            }

            if (Schema::hasColumn('bookings', 'subtotal')) {
                $table->dropColumn('subtotal');
            }
        });
    }
};
