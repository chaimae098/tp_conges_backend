<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminLeaveController extends Controller
{
    public function credit(Request $request, User $user)
    {
        $data = $request->validate([
            'jours' => 'required|integer|min:1',
        ]);

        $user->solde_conges += $data['jours'];
        $user->save();

        return response()->json([
            'message'      => 'Solde crédité',
            'solde_conges' => $user->solde_conges,
        ]);
    }

    public function debit(Request $request, User $user)
    {
        $data = $request->validate([
            'jours' => 'required|integer|min:1',
        ]);

        if ($user->solde_conges < $data['jours']) {
            return response()->json(
                ['message' => 'Solde insuffisant pour ce débit'],
                422
            );
        }

        $user->solde_conges -= $data['jours'];
        $user->save();

        return response()->json([
            'message'      => 'Solde débité',
            'solde_conges' => $user->solde_conges,
        ]);
    }
}
