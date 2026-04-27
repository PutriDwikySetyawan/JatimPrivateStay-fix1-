<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('property_type', 30);
            $table->string('address', 190);
            $table->string('city', 100);
            $table->string('province', 100);
            $table->string('postal_code', 12)->nullable();
            $table->string('maps_link', 255)->nullable();
            $table->unsignedBigInteger('price_per_night')->nullable();
            $table->unsignedInteger('guest_capacity')->nullable();
            $table->unsignedInteger('room_count')->nullable();
            $table->unsignedInteger('bed_count')->nullable();
            $table->unsignedInteger('bath_count')->nullable();
            $table->json('facilities')->nullable();
            $table->text('rules')->nullable();
            $table->string('status', 30)->default('draft');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropColumn([
                'owner_id',
                'name',
                'description',
                'property_type',
                'address',
                'city',
                'province',
                'postal_code',
                'maps_link',
                'price_per_night',
                'guest_capacity',
                'room_count',
                'bed_count',
                'bath_count',
                'facilities',
                'rules',
                'status',
            ]);
        });
    }
};
