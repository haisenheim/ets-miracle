<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Operation;
use Illuminate\Http\Request;

class OperationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $operations = Operation::orderBy('created_at','DESC')->where('user_id',auth()->user()->id)->paginate();
        $clients = Client::where('pay_id',auth()->user()->pay_id)->get();
        return view('/Operateur/Operations/index')->with(compact('operations','clients'));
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
        $data = request()->all();
        $data['token'] = sha1(date('Ymdhis').auth()->user()->id);
        Operation::create($data);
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
        $operation = Operation::where('token',$token)->first();
		return view('/Operateur/Operation/show')->with(compact('operation'));
	}


}
