<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index()
{
    $user = auth()->user();

    if ($user && $user->email === env('ADMIN_EMAIL')) {
        // If the logged-in user's email matches the .env value
        $users = User::all();
        return response()->json($users);
    }

    return response()->json(['error' => 'Unauthorized'], 403);
}
public function destroy($id)
    {
        $user = auth()->user();

        // Check if logged-in user is the admin defined in .env
        if ($user && $user->email === env('ADMIN_EMAIL')) {
            $targetUser = User::findOrFail($id);
            $targetUser->delete();

            return response()->json(['message' => 'User deleted successfully']);
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => $validatedData['password'],
        ]);

        return response()->json(['message' => 'User registered successfully'], 201);
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!auth()->attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return response()->json(['message' => 'Login successful'], 200);
}
    
    public function logout(Request $request)
    {
        auth()->logout();

        if ($request->hasSession()) {
            try {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            } catch (\Throwable $e) {
                \Log::warning('Session cleanup failed during logout.', ['exception' => $e->getMessage()]);
            }
        }

        return response()->json(['message' => 'Logout successful'], 200);
    }
}
