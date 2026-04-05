<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaveController extends Controller
{
    //
    public function solde(){
        $user = auth('api')->user();
        return response()->json(['solde_conges'=>$user->solde_conges]);
    }
    public function request(Request $request){
        $data =$request->validate([
            'jours'=> 'required|integer|min:1',
        ]);
        $user = auth('api')->user();
        if($user->solde_conges < $data['jours']){
            return response()->json(['message'=>'solde de congés insuffisant'],422);
        }
        $user->solde_conges -= $data['jours'];
        $user->save();
        return response()->json(['message'=>'Demande acceptée',
        'solde_conges'=>$user->solde_conges]);
    }
}
