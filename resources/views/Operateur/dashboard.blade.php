
@extends('layouts.operateur')


@section('content')
  <div class="container">

        <div class="row mt-3">
            <div class="col-md-9 col-sm-12">
                <div class="card-warning card-tabs">

                    <div class="card-header p-0">
                      <ul style="display: flex;justify-content: space-between;" class="nav nav-tabs" id="custom-tabs-two-tab" role="tablist">
                        <li style="width:49.8%" class="nav-item">
                          <a class="nav-link active" id="custom-tabs-two-home-tab" data-toggle="pill" href="#custom-tabs-two-home" role="tab" aria-controls="custom-tabs-two-home" aria-selected="true">TRANSFERTS</a>
                        </li>
                        <li style="width:49.8%;" class="nav-item">
                          <a class="nav-link" id="custom-tabs-two-profile-tab" data-toggle="pill" href="#custom-tabs-two-profile" role="tab" aria-controls="custom-tabs-two-profile" aria-selected="false">RETRAITS</a>
                        </li>

                      </ul>
                    </div>
                    <div class="card-body">
                      <div class="tab-content" id="custom-tabs-two-tabContent">
                        <div class="tab-pane fade show active" id="custom-tabs-two-home" role="tabpanel" aria-labelledby="custom-tabs-two-home-tab">
                            <div class="card bg-gradient-white">
                                <div class="card-body">
                                    <div style="min-height: 100px;" class="mt-3 p-3">
                                        <div>
                                                    <form action="/operateur/search/phone" method="POST">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="col-md-5 col-sm-12">
                                                                <div class="form-group">
                                                                    <input type="text" name="phone" placeholder="Saisir le Numero de telephone du client ..." class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 col-sm-12">
                                                                <div class="form-group">
                                                                    <input type="submit" value="rechercher" class="btn btn-danger">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <div class="">
                                            <div class="card-header">
                                                <h5 class="card-title">OPERATIONS DE LA JOURNEE</h5>
                                                <div class="pull-right">
                                                    @if($operations->count())
                                                     <a class="btn btn-sm btn-danger" href="/operateur/operations/export">Exporter</a>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="">
                                                <table class="table table-sm table-striped table-bordered data-table">
                                                    <thead>
                                                        <tr>
                                                            <th>HEURE</th>
                                                            <th>&numero;</th>
                                                            <th>MONTANT</th>
                                                            <th>FRAIS</th>
                                                            <th>MONTANT NET</th>
                                                            <th>EXPEDITEUR</th>
                                                            <th>BENEFICIAIRE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $somme = 0; $frais = 0; $mt = 0; ?>
                                                        @foreach ($operations as $operation)
                                                            <tr>
                                                                <td>{{ date_format($operation->created_at,'H:i:s') }}</td>
                                                                <td>{{ $operation->name }}</td>
                                                                <td>{{ number_format($operation->montant,0,',','.') }}</td>
                                                                <td>{{ number_format($operation->frais,0,',','.') }}</td>
                                                                <td>{{ number_format($operation->net,0,',','.') }}</td>
                                                                <td>{{ $operation->client?$operation->client->name:'-' }} - {{ $operation->client?$operation->client->phone:'-' }}</td>
                                                                <td>{{ $operation->beneficiaire }} - {{ $operation->phone }} - {{ $operation->pays->code }}</td>
                                                            </tr>
                                                            <?php
                                                            $somme = $somme + $operation->net;
                                                            $frais = $frais + $operation->frais;
                                                            $mt = $mt + $operation->montant;
                                                            ?>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="card-footer">
                                                <ul class="list-inline">
                                                    <li class="list-inline-item">
                                                        <span class="badge badge-success">
                                                            TOTAL : <b>{{ number_format($somme,0,',','.') }} XAF</b>
                                                        </span>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <span class="badge badge-info">
                                                            FRAIS : <b>{{ number_format($frais,0,',','.') }} XAF</b>
                                                        </span>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <span class="badge badge-secondary">
                                                        ENVOIS : <b>{{ number_format($mt,0,',','.') }} XAF</b>
                                                        </span>
                                                    </li>
                                                </ul>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="custom-tabs-two-profile" role="tabpanel" aria-labelledby="custom-tabs-two-profile-tab">
                            <!----- Les retraits --->
                            <div class="card bg-gradient-light">
                                <div class="card-body">
                                    <div style="min-height: 100px;" class="mt-3 p-3">
                                        <div>
                                                    <form action="/operateur/operation/get-by-name" method="GET">
                                                        <div class="row">
                                                            <div class="col-md-5 col-sm-12">
                                                                <div class="form-group">
                                                                    <input type="text" name="name" placeholder="Saisir le Numero de l'operation" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3 col-sm-12">
                                                                <div class="form-group">
                                                                    <input type="submit" value="rechercher" class="btn btn-warning">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <div class="">
                                            <div class="card-header">
                                                <h5 class="card-title">RETRAITS DE LA JOURNEE</h5>
                                            </div>
                                            <div class="">
                                                <table class="table table-sm table-striped table-bordered data-table">
                                                    <thead>
                                                        <tr>
                                                            <th>HEURE</th>
                                                            <th>&numero;</th>
                                                            <th>MONTANT</th>
                                                            <th>PROVENANCE</th>
                                                            <th>EXPEDITEUR</th>
                                                            <th>BENEFICIAIRE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $rets = 0; ?>
                                                        @foreach ($retraits as $operation)
                                                            <tr>
                                                                <td>{{ date_format($operation->received_at,'H:i:s') }}</td>
                                                                <td>{{ $operation->name }}</td>
                                                                <td>{{ number_format($operation->mtp,0,',','.') }}</td>
                                                                <td>{{ $operation->agence?$operation->agence->pay->name:'-' }}</td>
                                                                <td>{{ $operation->client?$operation->client->name:'-' }} - {{ $operation->client?$operation->client->phone:'-' }}</td>
                                                                <td>{{ $operation->beneficiaire }} - {{ $operation->phone }} - {{ $operation->pays->code }}</td>
                                                            </tr>
                                                            <?php
                                                            $rets = $rets + $operation->mtp;
                                                            ?>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="card-footer">
                                                <ul class="list-inline">
                                                    <li class="list-inline-item">
                                                        <span class="badge badge-success">
                                                            TOTAL : <b>{{ number_format($rets,0,',','.') }} XAF</b>
                                                        </span>
                                                    </li>
                                                </ul>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                      </div>
                    </div>
                    <!-- /.card -->
                  </div>
            </div>
            <div class="col-md-3 col-sm-12">

                <div class="card bg-gradient-light">
                    <div class="card-header">
                        <h5 class="card-title">ETAT DE LA CAISSE</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item">ENTREES : <b>{{ number_format($somme,0,',','.') }} XAF</b></li>
                            <li class="list-group-item">SORTIES : <b>{{ number_format($rets,0,',','.') }} XAF</b></li>
                            <hr>
                            <li class="list-group-item">CAISSE : <b>{{ number_format($somme - $rets,0,',','.') }} XAF</b></li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>



  </div>

@endsection
