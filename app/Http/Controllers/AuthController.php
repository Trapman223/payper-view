<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
     public function login(Request $request){
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Vous avez une erreur avec votre mail ou password',
            ], 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
             //$2y$10$cPMpjr8kB4ikZkrdl0Z7a.v.fi1iN7kjjtFwyUhqnKHGA86.J3ulS
             //$2y$10$cPMpjr8kB4ikZkrdl0Z7a.v.fi1iN7kjjtFwyUhqnKHGA86.J3ulS
     }

     public function register(Request $request, $role ,$password){
        $request->validate([
            'nom'=>'required',
            'email' => 'required|string|email|max:255|unique:users',
        ]);

        $user = new User();
        $user->name = $request->nom;
        $user->email = $request->email;
        $user->password =  $password;
        $user->role = $role;
        $user->save();

        $token = $user->createToken('auth_token')->plainTextToken;

     }

     public function Updateregister(Request $request, $role){

        $user = User::where('email',$request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'Administrateur non trouvé'], 404);
        }
        $request->validate([
            'nom'=>'required',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,

        ]);
        $user->name = $request->nom;
        $user->email = $request->email;
        $user->role = $role;
        $user->save();
     }


     public function logout(Request $request){
        if (!$request->user()) {
            return response()->json([
                'message' => 'Utilisateur non authentifié',
            ], 401);
        }
        $request->user()->tokens()->delete();
        return response()->json([
            'message' => 'Deconnecté avec success',
        ]);

     }

     public function sendResetLinkEmail(Request $request)
     {
         $request->validate(['email' => 'required|email']);

         $response = Password::sendResetLink(
             $request->only('email')
         );

         return $response === Password::RESET_LINK_SENT
             ? response()->json(['message' => 'Reset link sent to your email.'])
             : response()->json(['message' => 'Unable to send reset link.'], 500);
     }
}
//$2y$10$OQqNCPRImuv/xAmUv2y.MeKaWeTUXHdvXQA/bqlntePLWmy0rK5zO
//$2y$10$td4n2YKtuLoecHUPrK1DqeUDIGgw.aOH2kbTTmpMOLBFfmiZtDFqa
