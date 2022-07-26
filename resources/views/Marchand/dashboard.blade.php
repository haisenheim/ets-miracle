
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
                        <?php $cartes = $achats->groupBy('carte_id');
                                $cartes_prev = $achats_prev->groupBy('carte_id');
                           //dd($cashback_prev->total_cartes - count($cartes));
                           $per_cartes = $cartes_prev?(count($cartes) - count($cartes_prev))*100/count($cartes):null;
                           // dd($per_cartes);
                         ?>
                        <h1>{{ count($cartes) }}</h1>
                        <p>Cartes ce mois-ci</p>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-sm-12 col-md-2">
                                <span class="fa fa-chart-line icon text-{{ $per_cartes>0?'success':'danger' }}"></span>
                            </div>
                            <div class="col-sm-12 col-md-10">
                                <span class="percent">{{ $per_cartes>0?'+'.number_format($per_cartes,2,',','.'):number_format($per_cartes,2,',','.') }}%</span> <br>
                                <p>par rapport au mois dernier à période comparable</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <?php
                            $total_ventes = $achats->reduce(function($carry, $item){ return $item->montant + $carry; });
                            $tot = $achats_prev->reduce(function($carry, $item){ return $item->montant + $carry; });
                            //dd($tot);
                            $per_ventes = $tot?($total_ventes - $tot)*100/$total_ventes:100;
                            //dd($per_ventes);
                            ?>
                        <h2>XAF {{ number_format($total_ventes,0,',','.')}}</h2>
                        <p>de vente realisees ce mois</p>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-sm-12 col-md-2">
                                <span class="fa fa-chart-line icon text-{{ $per_ventes>0?'success':'danger' }}"></span>
                            </div>
                            <div class="col-sm-12 col-md-10">
                                <span class="percent">{{ $per_ventes>0?'+'.number_format($per_ventes,1,',','.'):number_format($per_ventes,1,',','.') }}%</span> <br>
                                <p>par rapport au mois dernier à période comparable</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card bg-warning">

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
        border-radius: 0.8rem;
    }
    span.icon{
        font-size: 3.75rem;
        font-weight: 700;
    }
    span.percent{
        font-size: 1.25rem;
        font-weight: 700;
    }
  </style>
@endsection
