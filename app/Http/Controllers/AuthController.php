<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //Regisztráció User táblába felvesz egy rekordot

    public function register (Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|string|unique:users,email',
            'password'=>'required|min:6'
        ]);

        $user= User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=> Hash::make($request->password)
        ]);

        return response()-> json(['message'=>'User regisztrációja sikeres','user'=>$user],201);



    }


    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|string|email',
            'password'=>'required|string'
        ]);

        $user= User::where('email',$request->email)->first();

        if(!$user || !Hash::check($request->password,$user->password)){
            return response()->json(['message'=>'Hibás email vagy jelszó'],401);
        }

        $token= $user->createToken('API Token')->plainTextToken;
        return response()->json(['access_token'=>$token,'token_type'=>'Bearer'],200);
    }

    //Kijelentkezés : personal_access táblából töröl egy rekordot
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message'=>'Sikeres kijelentkezés'],200);
    }

}
