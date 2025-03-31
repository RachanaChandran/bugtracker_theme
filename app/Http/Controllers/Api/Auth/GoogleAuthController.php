<?php
namespace App\Http\Controllers\Api\Auth;

use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleAuthController extends Controller
{
   // Redirect to Google Login
   public function redirectToGoogle()
   {
       return Socialite::driver('google')->stateless()->redirect();
   }

   // Handle Google Callback
   public function handleGoogleCallback()
   {
       try {
           $googleUser = Socialite::driver('google')->stateless()->user();

           // Check if user exists in the database
           $user = User::where('google_id', $googleUser->id)->orWhere('email', $googleUser->email)->first();

           if (!$user) {
               // Create new user
               $user = User::create([
                   'firstname' => $googleUser->user['given_name'] ?? '',
                   'lastname' => $googleUser->user['family_name'] ?? '',
                   'email' => $googleUser->email,
                   'google_id' => $googleUser->id,
                   'password' => bcrypt(Str::random(16)), // Random password
               ]);
           }

           // Generate API Token for authentication
           $token = $user->createToken('API Token')->accessToken;

           return response()->json([
               'message' => 'Google Login Successful',
               'token' => $token,
               'user' => $user
           ], 200);

       } catch (\Exception $e) {
           return response()->json(['error' => 'Google authentication failed', 'message' => $e->getMessage()], 500);
       }
   }
}

