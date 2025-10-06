<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OtpCode;
use App\Mail\OtpMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthOtpController extends Controller
{
    public function requestOtp(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email','exists:users,email'],
        ]);

        $user = User::where('email', $data['email'])->firstOrFail();

        $minutes = 10;
        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        OtpCode::create([
            'user_id'    => $user->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes($minutes),
            'used'       => false,
        ]);

        try {
            Log::info('[OTP-RESEND] about to send', ['email' => $user->email, 'code' => $code]);
            Mail::to($user->email)->send(new OtpMail($code, $minutes, null));
            Log::info('[OTP-RESEND] sent call returned', ['email' => $user->email]);
        } catch (\Throwable $e) {
            Log::error('[OTP-RESEND] send failed', ['email' => $user->email, 'error' => $e->getMessage()]);
            return response()->json(['ok'=>false,'message'=>'Email send failed','error'=>$e->getMessage()], 500);
        }

        return response()->json(['ok'=>true,'message'=>'A new code was sent to your email.']);
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email','exists:users,email'],
            'code'  => ['required','digits:6'],
        ]);

        $user = User::where('email', $data['email'])->firstOrFail();

        $otp = OtpCode::where('user_id', $user->id)
            ->where('code', $data['code'])
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (!$otp) {
            return response()->json(['ok'=>false,'message'=>'Invalid or expired code'], 422);
        }

        $otp->update(['used' => true]);
        if (is_null($user->email_verified_at)) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'ok'     => true,
            'message'=> 'Email verified successfully',
            'token'  => $token,
            'user'   => ['id'=>$user->id,'name'=>$user->name,'email'=>$user->email,'role'=>$user->role ?? 'user'],
        ]);
    }
}
