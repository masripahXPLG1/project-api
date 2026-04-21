<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    function login(Request $request){
        $validator = validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if($validator->fails()){
            return response()->json($validator->messages(),422);
        }

        $validated = $validator->validated();

        if(Auth::attempt ($validated)){
            $payload = [
                'name' => 'administrator', // issuer of the token
                'role' => 'admin', // subject of the token
                'iat' => Carbon::now()->timestamp, // time when JWT was issued.
                'exp' => Carbon::now()->timestamp + 60*60*2, // time when JWT will expire
            ];

           // Gunakan env() dan pastikan di-cast ke string
            $token = JWT::encode($payload, (string) env('JWT_SECRET'), 'HS256');
            return response()->json([
                'msg' => 'Token Berhasil Dibuat',
                'token' => 'Bearer '.$token
            ], 200);
        } else {
            return response()->json([
                'msg' => 'Email atau Password Salah'
            ], 422);
        }
    }
}
