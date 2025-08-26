<?php

namespace App\Http\Controllers\API;

use App\Models\transaction;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class transactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function listTransaction()
    {
        $transaction = transaction::orderBy('created_at', 'desc')->get();
        return response()->json($transaction);
    }
    public function getTransaction(string $id)
    {
        $transaction = $transaction::find($id);
        if (!$transaction) {
            return response()->json(['message' => 'Transaction non trouvé'], 404);
        }
        return response()->json($transaction);
    }
    public function fetchTransaction(string $idUser, string $idVideo )
    {
        $transaction = transaction::where('utilisateur_id',$idUser)
                                    ->where('video_id',$idVideo)
                                    ->exists();

        return  response()->json([
            'exists' => $transaction
        ]);

    }
    public function listUserTransaction(string $id)
        {
        $transaction = transaction::where('utilisateur_id',$id)->get();
        if (!$transaction) {
            return response()->json(['message' => 'Transaction non trouvé'], 404);
        }
        return response()->json($transaction);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createTransaction(Request $request)
    {
        $request->validate([
            "montant"=>  "required",
            "utilisateur_id" => "required",
            "video_id" => "required",

        ]);

        $transaction = new transaction();
        $transaction->montant = $request->montant;
        $transaction->utilisateur_id = $request->utilisateur_id;
        $transaction->video_id = $request->video_id;
        $transaction->statut = "Active";
        $transaction -> save();
        return response()->json([
           'message' => 'Transaction créé avec succès',
           'Transaction' => $transaction
       ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function SommeTransaction(Request $request)
    {
        $ventesParCategorieEtMois = transaction::sommeVentesParCategorieEtMois();
        return response()->json($ventesParCategorieEtMois);
    }



    /**
     * Display the specified resource.
     */
    public function countTransactionVideo(string $id)
    {
        $countTransaction = transaction::where('video_id', $id)->count();
        if ($countTransaction < 10) {
            $val = "5%";
        } elseif ($countTransaction >= 10 && $countTransaction <= 30) {
            $val = "15%";
        } elseif ($countTransaction > 30 && $countTransaction <= 70) {
            $val = "45%";
        } elseif ($countTransaction > 70 && $countTransaction <= 100) {
            $val = "75%";
        } else {
            $val = "85%";
        }

        return response()->json($val);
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
