<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agence;
use App\Models\Client;
use App\Models\Pay;
use App\Models\Role;
use App\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $users = User::all();
        $agences = Agence::all();
        return view('/Admin/Users/index')->with(compact('users','agences'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $data = request()->all();
        $user = User::create($data);

        return redirect()->back();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->all();
        $agence = Agence::find($request->agence_id);
        $data['pay_id'] = $agence->pay_id;
        $data['password'] = bcrypt($request->password);
        $data['token'] = sha1(date('Ymdsih'));
        $data['role_id'] = 2;
        User::create($data);

        return back();
    }

    public function disable($id){
        $slide = User::where('id',$id)->first();
        $slide->active = 0;
        $slide->save();
        return back();

    }

    public function enable($id){
        $slide = User::where('id',$id)->first();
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
	public function show($id)
	{
		$user = User::find($id);
		return view('/Admin/Users/show')->with(compact('user'));
	}


}
