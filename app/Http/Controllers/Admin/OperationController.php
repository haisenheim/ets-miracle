<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Operation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PDF;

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
        $operations = Operation::orderBy('created_at','DESC')->paginate(30);
        return view('/Admin/Operations/index')->with(compact('operations'));
    }

    public function search(){
        $from = request()->from;
        $to = request()->to;
        $operations = Operation::whereBetween('created_at',[$from,$to])->get();
        $pdf = Pdf::loadView('Admin.pdf.listing', ['operations'=>$operations,'from'=>Carbon::parse($from),'to'=>Carbon::parse($to)]);
        return $pdf->stream('listing-operations.pdf');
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
    }

    public function disable($id){
        $slide = Operation::where('id',$id)->first();
        $slide->active = 0;
        $slide->save();
        return back();

    }

    public function enable($id){
        $slide = Operation::where('id',$id)->first();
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
        $operation = Operation::find($id);

		return view('/Admin/Operations/show')->with(compact('operation'));
	}


}
