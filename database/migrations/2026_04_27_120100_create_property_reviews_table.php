<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        if (Schema::hasTable('reviews')) {
            DB::table('reviews')
                ->select(['user_id', 'booking_id', 'property_id', 'rating', 'comment', 'created_at', 'updated_at'])
                ->whereNotNull('booking_id')
                ->orderBy('id')
                ->chunk(100, function ($reviews): void {
                    foreach ($reviews as $review) {
                        DB::table('property_reviews')->updateOrInsert(
                            ['booking_id' => $review->booking_id],
                            [
                                'user_id' => $review->user_id,
                                'property_id' => $review->property_id,
                                'rating' => $review->rating,
                                'comment' => $review->comment,
                                'created_at' => $review->created_at,
                                'updated_at' => $review->updated_at,
                            ]
                        );
                    }
                });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('property_reviews');
    }
};
