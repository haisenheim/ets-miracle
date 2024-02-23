<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\Devise;
use App\Models\DevisePay;
use App\Models\Intervalle;
use App\Models\Pay;
use App\Models\Tarif;
use App\Models\Ville;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $pays = Pay::all();
        return view('/Admin/Tarifs/index')->with(compact('pays'));
    }

    public function generate(Request $request){
        $intervalles =  Intervalle::all()->where('active',1);
        foreach($intervalles as $intervalle){
            Tarif::create([
                'intervalle_id'=>$intervalle->id,
                'start_id'=>$request->start_id,
                'end_id'=>$request->end_id,
                'montant'=>0
            ]);
        }

        return redirect('/admin/tarifs/load?start_id='.$request->start_id.'&end_id='.$request->end_id);
    }

    public function save(Request $request){
        $tarifs = $request->tarifs;
        for($i=0;$i<count($tarifs);$i++){
            $tarif = Tarif::find($tarifs[$i]['id']);
            $tarif->montant = $tarifs[$i]['montant'];
            $tarif->save();
        }
        return response()->json('ok');
    }

    public function load(Request $request){
        $pays = Pay::all();
        $tarifs = Tarif::where('start_id',$request->start_id)->where('end_id',$request->end_id)->get();
        return view('Admin.Tarifs.index')->with(compact('tarifs','pays'));
    }

    public function getDevises__(){
        $devises = Devise::all();
        return view('Admin.Tarifs.devises')->with(compact('devises'));
    }

    public function getDevises(){
        $devpays = DevisePay::all();
        $devises = Devise::all();
        $pays = Pay::all();
        return view('Admin.Tarifs.devises')->with(compact('devises','devpays','pays'));
    }

    public function saveDevises__(){
        $devise = Devise::find(request()->id);
        $devise->valeur = request()->valeur;
        $devise->save();
        return back();
    }

    public function saveDevises(){
        $devise = DevisePay::find(request()->id);
        $devise->change = request()->valeur;
        $devise->save();
        return back();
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
