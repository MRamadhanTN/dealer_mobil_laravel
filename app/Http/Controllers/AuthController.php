<?php

namespace App\Http\Controllers;

use App\Mail\ResetPassword;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function loginProcess(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        if ($user = Auth::attempt($credentials)) {
            return redirect()->route('admin.app');
        } else {
            return back()->with('error', 'Email atau password salah');
        }
    }

    public function logout(Request $request) {
        Auth::logout();

        return redirect()->route('admin.login');
    }

    public function forgotProcess(Request $request) {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (RateLimiter::tooManyAttempts($user->email, 3)) {
            $seconds = RateLimiter::availableIn($user->email);
            $second  = $seconds <= 60 ? $seconds . ' second' : ceil($seconds / 60) . ' minute';

            return back()->with('error', 'You have tried 3 times, please wait ' . $second . ' and try again');
        }

        $lastToken = DB::table("password_reset_tokens")->where("email", $user->email)->first();
        if ($lastToken) {
            DB::table("password_reset_tokens")->where("email", $user->email)->delete();
        }

        $otp = mt_rand(100000, 999999); // Generate random OTP
        $token = $this->EncryptDecrypt('encrypt', $otp);
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
        $this->sendVerifyEmail($user->email, $token);

        return redirect()->route('forgot.success');
    }


    public function forgotSuccess(Request $request) {
        return view('admin.pages.auth.forgot_pass_success');
    }

    public function reset(Request $request, $token) {
        $data['token'] = $token;
        return view('admin.pages.auth.reset_pass', $data);
    }

    public function resetProcess(Request $request) {
        try {
            $request->validate([
                'token' => 'required',
                "password" => "required|confirmed|min:8",
            ]);
            $token           = $request->token;
            $db_token        = DB::table('password_reset_tokens')->where("token", $request->token)->first();

            if (empty($db_token)) {
                return back()->with('error', 'invalid token');
            }

            $diff_hour = Carbon::create($db_token->created_at)->diffInMinutes(Carbon::now());
            if ($diff_hour >= 15) {
                DB::table("password_reset_tokens")->where("token", $token)->delete();
                return back()->with('error', 'Your token has expired');
            }

            $is_exzist_user = User::where("email", $db_token->email)->first();
            if (empty($is_exzist_user)) {
                return back()->with('error', 'user not found');
            }

            $is_exzist_user->update(["password" => bcrypt($request->password)]);
            DB::table("password_reset_tokens")->where("token", $token)->delete();

            return redirect()->route('admin.login')->with('success', 'Berhasil mereset password');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public static function EncryptDecrypt($action, $string)
    {
        $output = false;
        $encrypt_method = "AES-256-CBC";
        $key = env("key");
        $iv = '123456789ABCDEFG';

        if ($action == 'encrypt') {
            $output = base64_encode(openssl_encrypt($string, $encrypt_method, $key, 0, $iv));
        } else if( $action == 'decrypt' ) {
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        }

        return $output;
    }

    public function sendVerifyEmail($email, $token)
    {
        $is_exist = User::where("email", $email)->first();
        if (empty($is_exist)) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found',
            ], 404);
        }

        Mail::to($email)->send(new ResetPassword($token));
    }
}