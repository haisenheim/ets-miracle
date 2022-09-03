<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\Ville;
use Illuminate\Http\Request;

class AgenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $agences = Agence::all();
        $villes = Ville::all();
        return view('/Admin/Agences/index')->with(compact('agences','villes'));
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
    public function store(Request $request)
    {
        //
        $data = $request->all();
        $ville = Ville::find($data['ville_id']);
        $data['pay_id'] = $ville->pay_id;

       $agence = Agence::create($data);
       $agence->code = str_pad($agence->id . $agence->ville_id . $agence->pay_id,6,'0',STR_PAD_LEFT);
       $agence->save();
        return back();
    }

    public function disable($id){
        $slide = Agence::where('id',$id)->first();
        $slide->active = 0;
        $slide->save();
        return back();

    }

    public function enable($id){
        $slide = Agence::where('id',$id)->first();
        $slide->active = 1;
        $slide->save();
        return back();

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
