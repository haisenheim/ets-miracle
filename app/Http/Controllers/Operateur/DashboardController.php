<?php

namespace App\Http\Controllers\Operateur;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\Client;
use App\Models\Devise;
use App\Models\Operation;
use App\Models\Pay;
use App\Models\Tarif;
use Carbon\Carbon;
use PDF;

class DashboardController extends Controller
{

	public function index()
	{
        $operations = Operation::where('user_id',auth()->user()->id)->whereDate('created_at',Carbon::today())->get();
        $retraits = Operation::where('received_by',auth()->user()->id)->whereDate('received_at',Carbon::today())->get();
        $phone = request()->phone;
        $pays = Pay::all();
        $devises = Devise::all();
       // dd(request()->phone);
        if(request('beneficiaire')){
            $agence = Agence::find(auth()->user()->agence_id);
            if(request()->client_id){
                $client = Client::find(request()->client_id);
            }else{
                $client = Client::create([
                    'name'=>request('name'),
                    'phone'=>request('phone'),
                    'user_id'=>auth()->user()->id,
                    'pay_id'=>$agence->pay_id,
                ]);
            }
            $tarifs = Tarif::where('start_id',auth()->user()->pay_id)->where('end_id',request()->pay_id)->get();
            if(!empty($tarifs)){
                $tarif = null;
                $montant = request('montant');
                foreach($tarifs as $t){
                    if($t->intervalle->min<$montant && $t->intervalle->max>$montant){
                        $tarif = $t;
                    }
                }
                if($tarif){
                    $op = Operation::create([
                        'name'=>date('ymdHis'). auth()->user()->id,
                        'montant'=>request()->montant,
                        'beneficiaire'=>request()->beneficiaire,
                        'phone'=>request()->ben_phone,
                        'user_id'=>auth()->user()->id,
                        'pay_id'=>request()->pay_id,
                        'agence_id'=>$agence->id,
                        'devise_id'=>request()->devise_id,
                        'ville_id'=>$agence->ville_id,
                        'mois'=>date('m'),
                        'annee'=>date('Y'),
                        'client_id'=>$client->id,
                        'token'=>sha1(date('ymdHis'). auth()->user()->id),
                        'tarif_id'=>$tarif->id,
                        'frais'=>$tarif->montant,
                    ]);
                    return view('Operateur/dashboard')->with(compact('operations','op','retraits'));
                }else{
                    return back();
                }

            }else{
                return back();
            }

        }
        if($phone){
           $client = Client::where('phone',request()->phone)->first();
           if($client){
            return view('Operateur/dashboard')->with(compact('operations','client','pays','devises','retraits'));
           }else{
            return view('Operateur/dashboard')->with(compact('operations','phone','pays','devises','retraits'));
           }
        }
		return view('Operateur/dashboard')->with(compact('operations','retraits'));
	}

    public function searchPhone(){
        //dd(request());
        $client = Client::where('phone',request()->phone)->first();
        $phone = request()->phone;
        $pays = Pay::all();
        $devises = Devise::all();
        $agence = Agence::find(auth()->user()->agence_id);
        if($client){
            //return redirect('/operateur/saisie/'.$client->id);
           return view('Operateur.saisie_client')->with(compact('client','pays','devises'));
        }else{
            return view('Operateur.saisie_phone')->with(compact('phone','pays','devises'));
        }
    }

    public function validerOperation($token){
        $operation = Operation::where('token',$token)->first();
        $operation->validated = 1;
        $operation->save();
        return redirect('/operateur/print/'.$operation->token);
    }

    public function save(){
        if(request('beneficiaire')){
            $agence = Agence::find(auth()->user()->agence_id);
            if(request()->client_id){
                $client = Client::find(request()->client_id);
            }else{
                $client = Client::create([
                    'name'=>request('name'),
                    'phone'=>request('phone'),
                    'user_id'=>auth()->user()->id,
                    'pay_id'=>$agence->pay_id,
                ]);
            }
            $tarifs = Tarif::where('start_id',auth()->user()->pay_id)->where('end_id',request()->pay_id)->get();
            if(!empty($tarifs)){
                $tarif = null;
                $montant = request('montant');
                foreach($tarifs as $t){
                    if($t->intervalle->min<$montant && $t->intervalle->max>$montant){
                        $tarif = $t;
                    }
                }
                if($tarif){
                    $op = Operation::create([
                        'name'=>date('ymdHis'). auth()->user()->id,
                        'montant'=>request()->montant,
                        'beneficiaire'=>request()->beneficiaire,
                        'phone'=>request()->ben_phone,
                        'user_id'=>auth()->user()->id,
                        'pay_id'=>request()->pay_id,
                        'agence_id'=>$agence->id,
                        'devise_id'=>request()->devise_id,
                        'ville_id'=>$agence->ville_id,
                        'mois'=>date('m'),
                        'annee'=>date('Y'),
                        'client_id'=>$client->id,
                        'token'=>sha1(date('ymdHis'). auth()->user()->id),
                        'tarif_id'=>$tarif->id,
                        'frais'=>$tarif->montant,
                    ]);
                    request()->session()->flash('success','Saisie terminee, Vous devez maintenant valider cette operation !!!');
                    return view('Operateur/after_saisie')->with(compact('op'));
                }else{
                    request()->session()->flash('danger','Pas de tarif pour ce montant !!!');
                    return back();
                }

            }else{
                request()->session()->flash('danger','Pas de tarif pour ce pays !!!');
                return back();
            }

        }
        else{
            request()->session()->flash('warning','Le beneficiaire n\'exite pas !!!');
            return back();
        }
    }

    public function export(){
        $operations = Operation::where('user_id',auth()->user()->id)->whereDate('created_at',Carbon::today())->get();
        $pdf = Pdf::loadView('operateur.pdf.operations', ['operations'=>$operations]);
        return $pdf->download('operation'.date('dmY').'.pdf');
    }

    public function imprimer($token){
        $operation = Operation::where('token',$token)->first();
        $pdf = Pdf::loadView('Operateur.pdf.operation', ['operation'=>$operation]);
        return $pdf->stream('operation-'.$operation->name.'.pdf');
    }
}
