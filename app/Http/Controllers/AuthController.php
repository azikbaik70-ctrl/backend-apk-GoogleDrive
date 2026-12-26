<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
            
        ]);

        $user = User::where('email', $request->email)
        ->orWhere('name', $request->email)
        ->first();

        if(!$user) {
            return response()->json([
                'status' => 'not_registered',
                'message' =>'Akun Anda belum di buat ,Silahkan mengklik tombol Register'

            ],404);
        }
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'wrong_password',
                'message'=> 'Password yang Anda masukkan salah.'
            ],401);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil!',
            'user' => $user,
            'token' => $user->createToken('flutter')->plainTextToken,
        ], 200);
       
    }
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' =>'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/',
            ],
        ], [
             'password.regex' => 'Password tidak aman, silakan tambahkan huruf kapital dan angka.',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first('password'),
                'errors' => $validator->errors(), 
            ], 422);
        }
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return response() ->json([
            'status' => 'success',
            'mesasge' => 'Registrasi berhasil dan password aman!',
            'user' => $user
        ],201);
    }

}