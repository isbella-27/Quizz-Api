<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Enregistre un nouvel utilisateur en demandant seulement le nom.
     * L'email sera demandé au login.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    
    public function tokenLogin()
    {
        return [
            "message" => "Authentification requise pour avoir un token valide.",
        ];
    }

    public function register(Request $request)
    {
        // Valide la requête avec la règle pour le nom seulement
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
    
        // Crée l'utilisateur avec le nom. L'email est laissé vide initialement
        // pour être renseigné à la première connexion.
        $user = User::create([
            'name' => $request->name,
            'email' => null, // L'email est mis à null
            'password' => Hash::make('password_par_defaut'),
        ]);
    
        return response()->json([
            'message' => 'Inscription réussie. Veuillez maintenant vous connecter avec votre email.',
            'user' => $user,
        ], 201);
    }

    /**
     * Connecte un utilisateur. Si l'utilisateur n'existe pas, il est créé.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        // Valide seulement l'email.
        $request->validate([
            'email' => 'required|email',
        ]);
    
        // Cherche l'utilisateur par son email.
        $user = User::where('email', $request->email)->first();
    
        // Si l'utilisateur n'existe pas, on le crée avec l'email fourni.
        if (!$user) {
            $user = User::create([
                'email' => $request->email,
                'name' => 'Utilisateur', // Nom par défaut
                'password' => Hash::make('password_par_defaut'),
            ]);
            $message = 'Nouvel utilisateur créé et connecté.';
        } else {
            $message = 'Connexion réussie.';
        }
    
        // Supprime les jetons existants et en crée un nouveau.
        $user->tokens()->delete();
        $token = $user->createToken('api_token')->plainTextToken;
    
        return response()->json([
            'message' => $message,
            'user' => $user,
            'token' => $token,
        ]);
    }
    
    // La méthode logout reste inchangée
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnexion réussie.']);
    }
}