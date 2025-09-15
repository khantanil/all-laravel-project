<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // public function register(Request $request)
    // {
    //     $request->validate(
    //         [
    //             'username' => 'required|string|max:255',
    //             'email' => 'required|string|email|max:255|unique:users',
    //             'password' => [
    //                 'required',
    //                 'string',
    //                 'min:8',
    //                 'confirmed',
    //                 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
    //             ],
    //         ],
    //         [
    //             'password.regex' => 'Password must contain at least one uppercase, one lowercase, one number, and one special character.',
    //         ]
    //     );

    //     $user = new User();
    //     $user->name = $request->username; // ⚠️ mapped to DB field 'name'
    //     $user->email = $request->email;
    //     $user->password = Hash::make($request->password);
    //     $user->save();

    //     if ($user) {
    //         return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    //     } else {
    //         return redirect()->back()->with('error', 'Registration failed. Please try again.');
    //     }
    // }

    public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'username' => 'required|string|max:255',
        'email'    => 'required|string|email|max:255|unique:users,email',
        'g-recaptcha-response' => ['required', 'captcha'], 

        'password' => [
            'required', 'string', 'min:8', 'confirmed',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
        ],
    ], [
        'password.regex' => 'Password must contain at least one uppercase, one lowercase, one number, and one special character.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors'  => $validator->errors(),
        ], 422);
    }

    $data = $validator->validated();

    $user = User::create([
        'name'     => $data['username'],
        'email'    => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Registration successful. Please login.',
        'redirect_url' => route('login'),
    ], 201);
}



    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',

            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // Authentication passed...
            return redirect()->route('dashboard')->with('success', 'Login successful.');
        } else {
            return redirect()->back()->with('error', 'Invalid credentials. Please try again.');
        }
    }

    public function dashboard()
    {
        if (Auth::check()) {
            return view('auth.dashboard');
        } else {
            return redirect()->route('login')->with('error', 'You must be login to access the dashboard.');
        }
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }


    public function showForgetPasswordForm()
    {
        return view('forgetpassword.forgetpassword');
    }


    public function submitForgetPasswordForm(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $token,
                'created_at' => now()
            ]
        );

        Mail::to($request->email)->send(new ResetPasswordMail($token, $request->email));

        return back()->with('status', 'Password reset link sent to your email.');
    }


    public function showResetForm($token, Request $request)
    {
        $email = $request->query('email');
        return view('forgetpassword.resetpassword', [
            'token' => $token,
            'email' => $email 
        ]);
    }


        public function submitResetForm(Request $request)
    {
        $request->validate([
            // 'email' => 'required|email|exists:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
            ],
        ], [
            'password.regex' => 'Password must contain at least one uppercase, one lowercase, one number, and one special character.',
        ]);

        // Check token validity
        $tokenData = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$tokenData) {
            return back()->with('error', 'Invalid or expired token.');
        }

        // Update password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Your password has been reset. You can now log in.');
    }

}
