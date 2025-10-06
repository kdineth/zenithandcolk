<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OtpCode;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'                  => ['required','string','max:255'],
            'email'                 => ['required','string','email','max:255','unique:users,email'],
            'password'              => ['required', Password::min(8)->mixedCase()->numbers()->symbols()],
            'password_confirmation' => ['required','same:password'],
        ]);

        $user = User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => $data['password'], // casted to 'hashed' in User model
            'email_verified_at' => null,
            'role'              => $userRole ?? 'user', // optional; defaults to 'user'
        ]);

        $minutes = 10;
        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'user_id'    => $user->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes($minutes),
            'used'       => false,
        ]);

        try {
            Log::info('[OTP] about to send', ['email' => $user->email, 'code' => $code]);
            Mail::to($user->email)->send(new OtpMail($code, $minutes, null));
            Log::info('[OTP] sent call returned', ['email' => $user->email]);
        } catch (\Throwable $e) {
            Log::error('[OTP] send failed', ['email' => $user->email, 'error' => $e->getMessage()]);
            return response()->json(['ok'=>false,'message'=>'Email send failed','error'=>$e->getMessage()], 500);
        }

        return response()->json([
            'ok'      => true,
            'message' => 'Account created. We sent a one-time code to your email. Please verify to finish sign-up.',
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['ok'=>false,'message'=>'Invalid credentials'], 422);
        }

        if (is_null($user->email_verified_at)) {
            return response()->json(['ok'=>false,'message'=>'Email not verified. Please verify the OTP we sent.'], 403);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'ok'    => true,
            'token' => $token,
            'user'  => ['id'=>$user->id,'name'=>$user->name,'email'=>$user->email,'role'=>$user->role ?? 'user'],
        ]);
    }

    public function me(Request $request)
    {
        return response()->json(['ok'=>true,'user'=>$request->user()]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['ok'=>true,'message'=>'Logged out']);
    }

    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['ok'=>true,'message'=>'Logged out from all devices']);
    }

    
    

}
