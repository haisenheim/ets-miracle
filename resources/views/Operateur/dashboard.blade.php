
@extends('layouts.operateur')


@section('content')
<link href="/css/select2.min.css" rel="stylesheet" />
<script src="/js/select2.min.js"></script>
  <div class="container">
        <div style="min-height: 100px;" class="bg-light mt-3 p-3">
            <div>
                        <form action="/operateur/search/phone" method="post">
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
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">OPERATIONS DE LA JOURNEE</h5>
                    <div class="pull-right">
                        @if($operations->count())
                         <a class="btn btn-sm btn-danger" href="/operateur/operations/export">Exporter</a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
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
                                CAISSE : <b>{{ number_format($somme,0,',','.') }} XAF</b>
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
  <style>
    .select2-container--default.select2-container--focus .select2-selection--single, .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #cccccc;
        padding: 1.3rem;
    }
    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #aaa;
        border-radius: 4px;
        padding: 1.3rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #333333;
        line-height: 12px;
    }
  </style>
  <script>
        $('#client_id').select2({
            placeholder:'Selectionner un client',
            ajax: {
                url: 'https://api.github.com/search/repositories',
                dataType: 'json'
                // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
            }
    });
  </script>
@endsection
