<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\Administrateur;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\AuthController;

class administrateurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listAdminstrateur()
    {
        $administrateur = Administrateur::orderBy('created_at', 'desc')->get();
        return response()->json($administrateur);
    }

    public function CountAdminstrateur()
    {
        $Countadministrateur = Administrateur::count();
        return response()->json($Countadministrateur);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createAdminstrateur(Request $request)
    {
        $request->validate([
            "nom"=>  "required",
            "prenom" => "required",
            "email" => "required | email | unique:administrateur",
            "password" => "required",
        ]);

        $administrateur = new Administrateur();
        $administrateur->nom = $request->nom;
        $administrateur->prenom = $request->prenom;
        $administrateur->email = $request->email;

        $administrateur->password =  Hash::make($request->password);
        $administrateur->statut = "Active";
        $authController = new AuthController();
        $authController->register($request,"admin",$administrateur->password);
        $administrateur -> save();


        return response()->json([
           'message' => 'Administrateur créé avec succès',
           'administrateur' => $administrateur
       ], 201);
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
    public function getAdminstrateur(string $id)
    {
        $administrateur = Administrateur::find($id);
        if (!$administrateur) {
            return response()->json(['message' => 'Administrateur non trouvé'], 404);
        }
        return response()->json($administrateur);
    }

    public function getAdminstrateurEmail(string $email)
    {
        $administrateur = Administrateur::where('email',$email)->first();
        if (!$administrateur) {
            return response()->json(['message' => 'Administrateur non trouvé'], 404);
        }
        return response()->json($administrateur);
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
    public function updateAdminstrateur(Request $request, string $id)
    {
        $administrateur = Administrateur::find($id);
        if (!$administrateur) {
            return response()->json(['message' => 'Administrateur non trouvé'], 404);
        }
        $request->validate([
            "nom"=>  "required",
            "prenom" => "required",
            "email" => "required | email | unique:administrateur,email," . $id,

        ]);
        $administrateur->nom = $request->nom;
        $administrateur->prenom = $request->prenom;
        $administrateur->email = $request->email;
        $administrateur->statut ='Active';
        $authController = new AuthController();
        $authController->Updateregister($request,"admin");
        $administrateur->save();

        return response()->json($administrateur);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function deleteAdminstrateur(string $id)
    {
        $administrateur = Administrateur::find($id);
        if (!$administrateur) {
            return response()->json(['message' => 'Administrateur non trouvé'], 404);
        }
        if($administrateur->statut ==="Inactive"){
            $administrateur->statut ="Active";
        }else if ($administrateur->statut ==="Active"){
            $administrateur->statut = "Inactive";
        }
        $administrateur->save();

        return response()->json(['message' => 'Administrateur supprimé avec succès']);
    }

    public function updateAdminstrateurStatut(Request $request, string $id)
    {
        $administrateur = Administrateur::find($id);
        if (!$administrateur) {
            return response()->json(['message' => 'Administrateur non trouvé'], 404);
        }
        $request->validate([
            "statut"=>  "required",
        ]);
        $administrateur->statut =$request->statut;
        $administrateur->save();
        return response()->json($administrateur);
    }
}
