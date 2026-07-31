<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Car;
use App\Mail\AdminEmail;
use App\Mail\UserEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function divider(Request $request)
    {
        $reviews = Review::with(['user','car'])
            ->where('status', 'confirmed')
            ->whereHas('car', function ($query) use ($request) {
                if ($request->has('make')) {
                    $query->where('make',$request->make);
                }
                if ($request->has('model')) {
                    $query->where('model', $request->model);
                }
                if ($request->has('year')) {
                    $query->where('year', $request->year);
                }
            })
            ->get();

        return response()->json($reviews);
    }

    public function filter(Request $request)
    {
        $userId = auth()->id();
        $query = Review::with(['user', 'car']);

        if ($request->has('car_id')) {
            $query->where('car_id', $request->car_id);
        }

        $query->where(function ($q) use ($userId) {
            $q->where('status', 'confirmed');
            if ($userId) {
                $q->orWhere(function ($userQ) use ($userId) {
                    $userQ->where('user_id', $userId)->where('status', 'pending');
                });
            }
        });

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function select(Request $request)
    {
        $userId = auth()->id();
        if (!$userId) {
            return response()->json([]);
        }

        $query = Review::with(['user', 'car'])
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'confirmed']);

        if ($request->has('car_id')) {
            $query->where('car_id', $request->car_id);
        }

        return $query->get();
    }

    public function index()
    {
        $userId = auth()->id();

        return Review::with(['user', 'car'])
            ->where(function ($query) use ($userId) {
                $query->where('status', 'confirmed');
                if ($userId) {
                    $query->orWhere(function ($q) use ($userId) {
                        $q->where('user_id', $userId)->where('status', 'pending');
                    });
                }
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $review = Review::create([
            'user_id' => $user->id,
            'car_id'  => $request->car_id,
            'rating'  => $request->rating,
            'comment' => $request->comment,
            'status'  => 'pending',
        ]);

        $car = Car::find($request->car_id);
        $adminEmail = env('ADMIN_EMAIL');

        if ($adminEmail && $user && $car) {
            try {
                Mail::to($adminEmail)->send(new AdminEmail($user->name, $car->make, $car->model, $car->year));
            } catch (\Exception $e) {
                Log::error('Failed to send admin notification email: ' . $e->getMessage());
            }
        }

        return response()->json(['message' => 'Review created successfully and is pending confirmation'], 201);
    }

    // getting the user reviews only
    public function myreviews()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([]);
        }
        return Review::with(['user', 'car'])
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return Review::with(['user', 'car'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string'
        ]);

        $review->update($validated);

        return response()->json(['message' => 'Review updated successfully']);
    }

    public function averageRatingByCar(Request $request)
    {
        $carId = $request->input('car_id');

        $averageRating = Review::where('car_id', $carId)
            ->where('status', 'confirmed')
            ->avg('rating');

        $averageRating = $averageRating !== null ? round($averageRating, 2) : "nothing yet";

        return response()->json([
            'car_id' => $carId,
            'average_rating' => $averageRating,
        ]);
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();
        return response()->json([null, 204]);
    }

    public function restore($id)
    {
        $review = Review::withTrashed()->findOrFail($id);
        $review->restore();
        return response()->json(['message' => 'Review restored']);
    }

    public function adminPending()
    {
        if (auth()->user()?->email !== env('ADMIN_EMAIL')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return Review::with(['user', 'car'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function confirm($id)
    {
        if (auth()->user()?->email !== env('ADMIN_EMAIL')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $review = Review::with(['user', 'car'])->findOrFail($id);
        $review->update(['status' => 'confirmed']);

        if ($review->user && $review->user->email && $review->car) {
            try {
                Mail::to($review->user->email)->send(new UserEmail('confirmed', $review->car->make, $review->car->model, $review->car->year));
            } catch (\Exception $e) {
                Log::error('Failed to send review confirmation email: ' . $e->getMessage());
            }
        }

        return response()->json(['message' => 'Review confirmed successfully']);
    }

    public function refuse($id)
    {
        if (auth()->user()?->email !== env('ADMIN_EMAIL')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $review = Review::with(['user', 'car'])->findOrFail($id);
        $review->update(['status' => 'refused']);

        if ($review->user && $review->user->email && $review->car) {
            try {
                Mail::to($review->user->email)->send(new UserEmail('refused', $review->car->make, $review->car->model, $review->car->year));
            } catch (\Exception $e) {
                Log::error('Failed to send review refusal email: ' . $e->getMessage());
            }
        }

        return response()->json(['message' => 'Review refused successfully']);
    }
}
