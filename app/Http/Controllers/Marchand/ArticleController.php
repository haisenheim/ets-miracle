<?php

namespace App\Http\Controllers\Marchand;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ExtendedController;
use App\Imports\ImportIntoRayon;
use App\Imports\ImportIntoSousRayon;
use App\Models\Article;
use App\Models\Category;
use App\Models\Rayon;
use App\Models\Sousrayon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ArticleController extends ExtendedController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $rayons = Rayon::all()->where('fournisseur_id',auth()->user()->fournisseur_id);
        return view('/Marchand/Articles/rayons')->with(compact('rayons'));
    }


    public function getCategories_(){
        $categories = Category::all()->load('children');
        $data = [];
        for($i=0; $i<count($categories); $i++){
            $data[$i]['text'] = $categories[$i]->name;
            $data[$i]['children'] = [];
            $children = $categories[$i]->children;
            $categories->except($categories[$i]->id);
            for($j=0; $j<count($children);$j++){
                $data[$i]['children'][$j]['text'] = $children[$j]->name;
                $data[$i]['children'][$j]['children'] = [];
                $childrenj = $children[$j]->children;
                $categories->except($children[$j]->id);
                for($k=0; $k<count($childrenj);$k++){
                    $data[$i]['children'][$j]['children'][$k]['text'] = $childrenj[$k]->name;
                }
            }
        }

        return response()->json($data);
    }

    public function getCategories(){
       $categories = Category::all()->where('parent_id',0);
       /* $data = [];
       foreach($categories as $cat){
           $dat['text'] = $cat->name;
           $dat['selectable'] = true;
           $dat['nodes'] = $cat->children;
           $data[] = $dat;
       } */
       $first = null;
       foreach($categories as $cat){
           if(!$cat->children->count()){
              $first = $cat;
              break;
           }
       }
       //echo count($data);
       //return response()->json($data);
       return view('/Marchand/Articles/categories')->with(compact('categories','first'));
    }

    function page_walk2($collection, $parent_id = FALSE)
    {
    $organized_pages = array();

    $children = array();

    foreach($collection as $index => $page)

    {
        //echo json_encode($page->parent_id==0);
        if ( $page->parent_id == 0) // No, just spit it out and you're done
        {
            $organized_pages[$index] = $page;
        }else{
            dd($page->parent_id);
        }
    }

    return $organized_pages;
    }



    function page_walk($array, $parent_id = FALSE)
    {
    $organized_pages = array();

    $children = array();

    foreach($array as $index => $page)
    {
        if ( $page->parent_id == 0) // No, just spit it out and you're done
        {
            $organized_pages[$index] = $page;
            $children = $page->children;
        }
        else // If it does,
        {
            $organized_pages[$parent_id]['children'][$page->id] = $page?$this->page_walk($page, $parent_id):[];
        }
    }

    return $organized_pages;
    }

    public function getCategory($id){
        $first = Category::find($id);
        //dd($first->articles);
        $categories = Category::all()->where('parent_id',0);
        return view('/Marchand/Articles/categories')->with(compact('categories','first'));
    }

    public function showCategories(){
        return view('/Marchand/Articles/categories');
    }

    public function getRayon($token)
    {
        //
        $rayon = Rayon::where('token',$token)->first();
        return view('/Marchand/Articles/rayon')->with(compact('rayon'));
    }

    public function saveRayon(){
        $token = sha1(auth()->user()->id.date('hismdY'));
        $data = [
            'name'=>request('name'),
            'fournisseur_id'=>auth()->user()->fournisseur_id,
            'token'=>$token,
        ];
        if(request('photo')){
            $data['image'] = $this->entityImgCreate(request('photo'),'rayons',date('HismdYW'));
        }
        Rayon::create($data);
        return back();
    }

    public function saveSousRayon(){
        $token = sha1(auth()->user()->id.date('hismdY'));
       $data = [
        'name'=>request('name'),
        'rayon_id'=>request('rayon_id'),
        'fournisseur_id'=>auth()->user()->fournisseur_id,
        'token'=>$token,
       ];
        if(request('photo')){
            $data['image'] = $this->entityImgCreate(request('photo'),'sousrayons',date('HismdYW'));
        }

        Sousrayon::create($data);
        return back();
    }

    public function save(){

        $data = [
            'price'=>request('price'),
        ];
        if(request('photo')){
            $data['image'] = $this->entityImgCreate(request('photo'),'articles',request('id'));
        }

        Article::updateOrCreate(['id'=>request('id')],$data);
        return back();
    }


    public function getSousRayon($token)
    {
        //
        $rayon = Sousrayon::where('token',$token)->first();
        return view('/Marchand/Articles/sousrayon')->with(compact('rayon'));
    }

    public function importIntoRayon(){
        $id = request('rayon_id');
        Excel::import(new ImportIntoRayon($id), request()->file('file_to_upload'));
        return back()->with('success', 'Excel Imported.');
    }

    public function importIntoSousRayon($id){
        Excel::import(new ImportIntoSousRayon($id), request()->file('file_to_upload'));
        return back()->with('success', 'Excel Imported.');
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
