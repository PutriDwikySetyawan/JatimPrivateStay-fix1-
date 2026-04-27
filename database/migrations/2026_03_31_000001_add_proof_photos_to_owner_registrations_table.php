<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('owner_registrations', function (Blueprint $table) {
            $table->string('proof_photo_1')->nullable()->after('status');
            $table->string('proof_photo_2')->nullable()->after('proof_photo_1');
        });
    }

    public function down(): void
    {
        Schema::table('owner_registrations', function (Blueprint $table) {
            $table->dropColumn(['proof_photo_1', 'proof_photo_2']);
        });
    }
};
