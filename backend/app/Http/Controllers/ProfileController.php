<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    /**
     * Get user profile details and reviews count.
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $reviewsCount = $user->reviews()->count();

        $averageRating = $user->reviews()->avg('rating');
        $averageRating = $averageRating !== null ? round((float) $averageRating, 1) : null;

        return response()->json([
            'user' => $user,
            'reviews_count' => $reviewsCount,
            'average_rating' => $averageRating,
        ]);
    }

    /**
     * Upload and save user profile picture to backend/public/profiles/{id}.png/jpg
     */
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $user = $request->user();
        $file = $request->file('image');

        $profilesDir = public_path('profiles');
        if (!File::exists($profilesDir)) {
            File::makeDirectory($profilesDir, 0777, true, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = "{$user->id}.{$extension}";

        // Remove any old image files for this user ID to prevent extension conflicts
        $supportedExtensions = ['png', 'jpg', 'jpeg', 'webp', 'gif'];
        foreach ($supportedExtensions as $ext) {
            $existingPath = public_path("profiles/{$user->id}.{$ext}");
            if (File::exists($existingPath)) {
                File::delete($existingPath);
            }
        }

        // Save file to public/profiles/{id}.{ext}
        $file->move($profilesDir, $filename);

        $relativePath = "profiles/{$filename}";
        $user->profile_picture = $relativePath;
        $user->save();

        $freshUser = $user->fresh();
        
        return response()->json([
            'message' => 'Profile picture updated successfully',
            'user' => $freshUser,
            'profile_picture_url' => '/' . $relativePath . '?t=' . time(),
        ]);
    }
}
