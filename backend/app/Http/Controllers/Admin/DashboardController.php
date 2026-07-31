<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Review;
use App\Models\Car;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()?->email !== env('ADMIN_EMAIL')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Total users
        $usersCount = User::count();

        // Total confirmed reviews
        $reviewsCount = Review::whereNull('deleted_at')->where('status', 'confirmed')->count();

        // Active users (those who wrote at least one confirmed review)
        $activeUsersCount = User::whereHas('reviews', function ($q) {
            $q->whereNull('deleted_at')->where('status', 'confirmed');
        })->count();

        $activeUsersPercentage = $usersCount > 0 
        ? round(($activeUsersCount / $usersCount) * 100, 2) 
        : 0;

        // Ratings distribution (1–5)
        $ratingCounts = Review::selectRaw('rating, COUNT(*) as count')
        ->whereNull('deleted_at')
        ->where('status', 'confirmed')
        ->groupBy('rating')
        ->orderBy('rating')
        ->get();

        // Brands by reviews (using car_id foreign key)
        $brands = Car::select('make')
        ->join('reviews', 'cars.id', '=', 'reviews.car_id')
        ->whereNull('reviews.deleted_at')
        ->where('reviews.status', 'confirmed')
        ->groupBy('make')
        ->selectRaw('make, COUNT(reviews.id) as reviews_count')
        ->orderByDesc('reviews_count')
        ->get();


        return response()->json([
            'users' => $usersCount,
            'reviews' => $reviewsCount,
            'active_users_percentage' => $activeUsersPercentage,
            'ratings' => $ratingCounts,
            'brands' => $brands,
        ]);
    }

}
