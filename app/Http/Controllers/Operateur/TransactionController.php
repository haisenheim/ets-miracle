<?php

namespace App\Http\Controllers\Operateur;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\Client;
use App\Models\Operation;
use App\Models\Tarif;
use Illuminate\Http\Request;
use Matrix\Operators\Operator;
use PDF;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('/Marchand/Ventes/index');
    }


    public function getByName(){
        $op = Operation::where('name',request('name'))->first();
        if($op){
            return view('Operateur/before_retrait')->with(compact('op'));
        }else{
            request()->session()->flash('danger','Oouuppp!!! Cette operation n\'existe pas !');
            return redirect('/operateur/dashboard');
        }
    }

    public function confirmRetrait($token){
        $operation = Operation::where('token',$token)->first();
        $operation->received_at = new \DateTime();
        $operation->received_by = auth()->user()->id;
        $operation->received_agence_id = auth()->user()->agence_id;
        $operation->save();
        $pdf = Pdf::loadView('Operateur.pdf.retrait', ['operation'=>$operation]);
        return $pdf->stream('retrait-'.$operation->name.'.pdf');
       // return view('Operateur.pdf.retrait')->with(compact('operation'));
    }








    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store__(Request $request)
    {
        //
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
                    if($t->intervalle->min<$montant && $t->intervalle->max>=$montant){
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
                    die('pas de tarif');
                    request()->session()->flash('danger','Pas de tarif pour ce montant !!!');
                    return redirect('/operateur/dashboard');
                }

            }else{
                die('Pas de payes');
                request()->session()->flash('danger','Pas de tarif pour ce pays !!!');
                return redirect('/operateur/dashboard');
            }

        }
        else{
            die('pas de ben');
            request()->session()->flash('warning','Le beneficiaire n\'exite pas !!!');
            return redirect('/operateur/dashboard');
        }
    }


    public function store(Request $request)
    {
        //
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
                    if($t->intervalle->min<$montant && $t->intervalle->max>=$montant){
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
                    die('pas de tarif');
                    request()->session()->flash('danger','Pas de tarif pour ce montant !!!');
                    return redirect('/operateur/dashboard');
                }

            }else{
                die('Pas de payes');
                request()->session()->flash('danger','Pas de tarif pour ce pays !!!');
                return redirect('/operateur/dashboard');
            }

        }
        else{
            die('pas de ben');
            request()->session()->flash('warning','Le beneficiaire n\'exite pas !!!');
            return redirect('/operateur/dashboard');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Projet  $projet
     * @return \Illuminate\Http\Response
     */
	public function show($token)
	{
		//$projet = Creance::where('token',$token)->first();


		return view('/Consultant/Creances/show')->with(compact('projet'));
	}


}
