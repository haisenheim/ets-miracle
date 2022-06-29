
@extends('layouts.marchand')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">TABLEAU DE BORD</h1>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="container dashboard">
    <div class="row mb-2">
            <div class="col-md-6 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <h1>687129</h1>
                        <p>Cartes ce mois-ci</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <h2>XAF 1653454656</h2>
                        <p>de vente realisees ce mois</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card bg-light">

                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card">

                </div>
            </div>
    </div>
  </div>

  <style>
    div.card{
        min-height: 200px;
        margin: 20px 10px;
    }
  </style>
@endsection
