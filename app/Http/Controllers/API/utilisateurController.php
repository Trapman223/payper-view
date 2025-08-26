<?php

namespace App\Http\Controllers\API;

use Carbon\Carbon;
use App\Models\Utilisateur;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\AuthController;

class utilisateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listUtilisateur()
    {
        $utilisateurs = Utilisateur::orderBy('created_at', 'desc')->get();
        return response()->json($utilisateurs);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createUtilisateur(Request $request)
    {

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:utilisateur',
            'password' => 'required|string|min:8',
            'contact' => 'required|string',
            'date' => 'required|date',
            'pays' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:204800' // Le champ photo est maintenant une chaîne base64
        ]);

        $utilisateur = new Utilisateur();
        $utilisateur->nom = $request->nom;
        $utilisateur->prenom = $request->prenom;
        $utilisateur->email = $request->email;
        $utilisateur->password =  Hash::make($request->password);
        $utilisateur->contact = $request->contact;
        $utilisateur->date = $request->date;
        $utilisateur->pays = $request->pays;
        $utilisateur->pathImage=$request->file('photo')->store('images','public');
        $utilisateur->statut = "Active";
        $authController = new AuthController();
        $authController->register($request, "visiteur", $utilisateur->password );
        $utilisateur->save();

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'utilisateur' => $utilisateur
        ], 201);
       //$2y$10$u09GZqsejOc4Rpu5oAVN5OAcILtgkrXJEe6TT.Qo/qeJPDT7Ro/ma
       //$2y$10$HqImWJa0w9Nyd9sBKNn0cu8EXT4SUJR.Mdwa4HzbyTvYnEa1LS.Ka

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function getUtilisateur(string $id)
    {
        $utilisateur = Utilisateur::find($id);
        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }
        return response()->json($utilisateur);
    }
    public function CountUtilisateur()
    {
        $CountUtilisateur = Utilisateur::count();
        return response()->json($CountUtilisateur);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function updatetUtilisateur(Request $request, string $id)
    {
        $utilisateur = Utilisateur::find($id);
        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $request->validate([
            "nom" => "required",
            "prenom" => "required",
            "email" => "required|email|unique:utilisateur,email," . $id,
            "contact" => "required",
            "date" => "required",
            "pays" => "required",

        ]);

        $utilisateur->nom = $request->nom;
        $utilisateur->prenom = $request->prenom;
        $utilisateur->email = $request->email;
        $utilisateur->contact = $request->contact;
        $utilisateur->date = $request->date;
        $utilisateur->pays = $request->pays;
        $utilisateur->save();

        return response()->json($utilisateur);
    }

    public function getUtilisateurEmail(string $email)
    {
        $utilisateur = Utilisateur::where('email',$email)->first();
        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }
        return response()->json($utilisateur);
    }


    public function updatetUtilisateurStatut(Request $request, string $id)
    {
        $utilisateur = Utilisateur::find($id);
        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        $request->validate([
            "statut" => "required"
        ]);

        $utilisateur->statut = "Inactive";
        $utilisateur->save();

        return response()->json($utilisateur);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function deleteUtilisateur(string $id)
    {
        $utilisateur = Utilisateur::find($id);
        if (!$utilisateur) {
            return response()->json(['message' => 'Utilisateur non trouvé'], 404);
        }

        if($utilisateur->statut === "Inactive"){
           $utilisateur->statut = "Active";
        }else if($utilisateur->statut === 'Active'){
            $utilisateur->statut = "Inactive";
        }
        $utilisateur->save();
        return response()->json(['message' => 'Utilisateur supprimé avec succès']);
    }

}
