<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
  public function login(Request $request) {
    $validated = $request->validate([
      "email" => ['required', 'email'],
      "password" => ['required']
    ]);
    $user = User::where('email', $validated['email'])->first();
    if(!$user || Hash::check($validated["password"], $user->password)) {
      return response()->json(['message' => 'Invalid credentials'], 401);
    } 
    $token = $user->createToken('web')->plainTextToken;

    return response()->json([
      'token' => $token,
      'user' => $user->only(['id', 'name', 'email']),
    ]);
  }
}
?>