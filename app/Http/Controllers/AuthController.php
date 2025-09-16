<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = JWTAuth::fromUser($user);

        return response()->json(compact('user','token'));
    }

    public function login(Request $request)
    {
        $field = filter_var($request->input("login"), FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        $credentials = [
            $field => $request->input("login"),
            "password" => $request->input("password")
        ];

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return response()->json([
            "message" => "Successfully logged in",
            "token" => $token
        ]);
    }

    public function profile()
    {
        return response()->json(auth()->user());

        // $ip = '8.8.8.8'; // Example public IP (Google DNS)
        // $location = file_get_contents("https://ipinfo.io/{$ip}/json");
        // $data = json_decode($location, true);

        // $userLat = $data['loc'] ? explode(',', $data['loc'])[0] : null;
        // $userLng = $data['loc'] ? explode(',', $data['loc'])[1] : null;

        // echo "Approximate location: $userLat, $userLng";
    }

    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }
}
