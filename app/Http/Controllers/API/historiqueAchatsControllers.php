<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class historiqueAchatsControllers extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listHistorique_achats()
    {
        $historique_achats = historique_achats::all();
        return response()->json($historique_achats);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function createHistorique_achats(Request $request)
    {
        $request->validate([
            'utilisateur_id' => 'required|exists:utilisateur,id', // Vérifie que l'utilisateur existe
            'video_id' => 'required|exists:video,id', // Vérifie que la vidéo existe
            'statut' => 'required', // Exemple de validation du champ statut
        ]);

        $historiqueAchat = historique_achats::create([
            'utilisateur_id' => $request->utilisateur_id,
            'video_id' => $request->video_id,
            'statut' => $request->statut,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function getHistorique_achats(string $id)
    {
        $historique_achats = historique_achats::find($id);
        if (!$historique_achats) {
            return response()->json(['message' => 'Historique d\'achats non trouvé'], 404);
        }
        return response()->json($historique_achats);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateHistorique_achats(Request $request, string $id)
    {
        $historique_achats = historique_achats::find($id);
        if (!$historique_achats) {
            return response()->json(['message' => 'Historique d\'achats non trouvé'], 404);
        }
        $request->validate([
            'utilisateur_id' => 'required|exists:utilisateur,id', // Vérifie que l'utilisateur existe
            'video_id' => 'required|exists:video,id', // Vérifie que la vidéo existe
            'statut' => 'required', // Exemple de validation du champ statut
        ]);


        $historique_achats->utilisateur_id = $request->utilisateur_id;
        $historique_achats->video_id = $request->video_id;
        $historique_achats->statut = $request->statut;
        $historique_achats->save();
        return response()->json($administrateur);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function deleteHistorique_achats(string $id)
    {
        $historique_achats = historique_achats::find($id);
        if (!$historique_achats) {
            return response()->json(['message' => 'Historique d\'achats non trouvé'], 404);
        }

        $historique_achats ->delete();
        return response()->json(['message' => 'Historique d\'achats supprimé avec succès']);
    }
}
