<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewLikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $reviews = Review::all();

        if ($users->isEmpty() || $reviews->isEmpty()) {
            return;
        }

        foreach ($reviews as $review) {
            $eligibleUsers = $users->where('id', '!=', $review->user_id);

            if ($eligibleUsers->isEmpty()) {
                continue;
            }

            $likeCount = min(rand(0, 3), $eligibleUsers->count());

            if ($likeCount === 0) {
                continue;
            }

            $likerIds = $eligibleUsers->random($likeCount)->pluck('id');

            $review->likedByUsers()->syncWithoutDetaching($likerIds);
        }
    }
}
