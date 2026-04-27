<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasColumn('bookings', 'status')) {
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'approved', 'ongoing', 'completed', 'rejected', 'cancelled', 'confirmed') DEFAULT 'pending'");
        }

        if ($driver === 'sqlite' && Schema::hasColumn('bookings', 'status')) {
            $this->rebuildSqliteBookingsTable([
                'pending',
                'approved',
                'ongoing',
                'completed',
                'rejected',
                'cancelled',
                'confirmed',
            ]);
        }

        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'user_id')) {
                $table->foreignId('user_id')->after('id')->constrained()->cascadeOnDelete();
            }

            if (!Schema::hasColumn('reviews', 'property_id')) {
                $table->foreignId('property_id')->after('user_id')->constrained()->cascadeOnDelete();
            }

            if (!Schema::hasColumn('reviews', 'booking_id')) {
                $table->foreignId('booking_id')->unique()->after('property_id')->constrained()->cascadeOnDelete();
            }

            if (!Schema::hasColumn('reviews', 'rating')) {
                $table->unsignedTinyInteger('rating')->after('booking_id');
            }

            if (!Schema::hasColumn('reviews', 'comment')) {
                $table->text('comment')->nullable()->after('rating');
            }
        });

        Schema::table('properties', function (Blueprint $table) {
            if (!Schema::hasColumn('properties', 'rating_avg')) {
                $table->decimal('rating_avg', 3, 2)->default(0)->after('status');
            }

            if (!Schema::hasColumn('properties', 'rating_count')) {
                $table->unsignedInteger('rating_count')->default(0)->after('rating_avg');
            }
        });
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'booking_id')) {
                $table->dropConstrainedForeignId('booking_id');
            }

            if (Schema::hasColumn('reviews', 'property_id')) {
                $table->dropConstrainedForeignId('property_id');
            }

            if (Schema::hasColumn('reviews', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            $columns = array_values(array_filter([
                Schema::hasColumn('reviews', 'rating') ? 'rating' : null,
                Schema::hasColumn('reviews', 'comment') ? 'comment' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('properties', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('properties', 'rating_avg') ? 'rating_avg' : null,
                Schema::hasColumn('properties', 'rating_count') ? 'rating_count' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        if (in_array($driver, ['mysql', 'mariadb'], true) && Schema::hasColumn('bookings', 'status')) {
            DB::statement("ALTER TABLE bookings MODIFY status ENUM('pending', 'approved', 'rejected', 'cancelled', 'confirmed') DEFAULT 'pending'");
        }

        if ($driver === 'sqlite' && Schema::hasColumn('bookings', 'status')) {
            $this->rebuildSqliteBookingsTable([
                'pending',
                'approved',
                'rejected',
                'cancelled',
                'confirmed',
            ]);
        }
    }

    private function rebuildSqliteBookingsTable(array $allowedStatuses): void
    {
        $statusList = implode("', '", $allowedStatuses);

        DB::statement('PRAGMA foreign_keys = OFF');
        DB::statement('ALTER TABLE bookings RENAME TO bookings_old');
        DB::statement("
            CREATE TABLE bookings (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                created_at DATETIME NULL,
                updated_at DATETIME NULL,
                user_id INTEGER NOT NULL,
                property_id INTEGER NOT NULL,
                check_in DATE NOT NULL,
                check_out DATE NOT NULL,
                total_price NUMERIC NOT NULL,
                service_fee NUMERIC NOT NULL DEFAULT 0,
                owner_income NUMERIC NOT NULL DEFAULT 0,
                payment_proof VARCHAR NULL,
                status VARCHAR NOT NULL DEFAULT 'pending' CHECK (status IN ('{$statusList}')),
                subtotal NUMERIC NOT NULL DEFAULT 0,
                total_payment NUMERIC NOT NULL DEFAULT 0,
                payment_method VARCHAR NULL,
                FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY(property_id) REFERENCES properties(id) ON DELETE CASCADE
            )
        ");
        DB::statement('
            INSERT INTO bookings (
                id, created_at, updated_at, user_id, property_id, check_in, check_out,
                total_price, service_fee, owner_income, payment_proof, status,
                subtotal, total_payment, payment_method
            )
            SELECT
                id, created_at, updated_at, user_id, property_id, check_in, check_out,
                total_price, service_fee, owner_income, payment_proof, status,
                subtotal, total_payment, payment_method
            FROM bookings_old
        ');
        DB::statement('DROP TABLE bookings_old');
        DB::statement('CREATE INDEX bookings_user_id_index ON bookings (user_id)');
        DB::statement('CREATE INDEX bookings_property_id_index ON bookings (property_id)');
        DB::statement('PRAGMA foreign_keys = ON');
    }
};
