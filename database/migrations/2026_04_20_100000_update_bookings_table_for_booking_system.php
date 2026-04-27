<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'user_id')) {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete()->after('id');
            }

            if (!Schema::hasColumn('bookings', 'property_id')) {
                $table->foreignId('property_id')->constrained()->cascadeOnDelete()->after('user_id');
            }

            if (!Schema::hasColumn('bookings', 'check_in')) {
                $table->date('check_in')->after('property_id');
            }

            if (!Schema::hasColumn('bookings', 'check_out')) {
                $table->date('check_out')->after('check_in');
            }

            if (!Schema::hasColumn('bookings', 'total_price')) {
                $table->decimal('total_price', 14, 2)->after('check_out');
            }

            if (!Schema::hasColumn('bookings', 'service_fee')) {
                $table->decimal('service_fee', 14, 2)->default(0)->after('total_price');
            }

            if (!Schema::hasColumn('bookings', 'owner_income')) {
                $table->decimal('owner_income', 14, 2)->default(0)->after('service_fee');
            }

            if (!Schema::hasColumn('bookings', 'payment_proof')) {
                $table->string('payment_proof')->nullable()->after('owner_income');
            }

            if (!Schema::hasColumn('bookings', 'status')) {
                $table->enum('status', ['pending', 'confirmed', 'rejected', 'cancelled'])
                    ->default('pending')
                    ->after('payment_proof');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('bookings', 'payment_proof')) {
                $table->dropColumn('payment_proof');
            }

            if (Schema::hasColumn('bookings', 'owner_income')) {
                $table->dropColumn('owner_income');
            }

            if (Schema::hasColumn('bookings', 'service_fee')) {
                $table->dropColumn('service_fee');
            }

            if (Schema::hasColumn('bookings', 'total_price')) {
                $table->dropColumn('total_price');
            }

            if (Schema::hasColumn('bookings', 'check_out')) {
                $table->dropColumn('check_out');
            }

            if (Schema::hasColumn('bookings', 'check_in')) {
                $table->dropColumn('check_in');
            }

            if (Schema::hasColumn('bookings', 'property_id')) {
                $table->dropConstrainedForeignId('property_id');
            }

            if (Schema::hasColumn('bookings', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
