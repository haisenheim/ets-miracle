
@extends('layouts.operateur')


@section('content')
<link href="/css/select2.min.css" rel="stylesheet" />
<script src="/js/select2.min.js"></script>
  <div class="container">
        <div style="min-height: 100px;" class="bg-light mt-3 p-3">
            <div>
                @if(isset($op))
                    <div class="card">
                        <div class="card-body">
                            <p>&numero; : <b>{{ $op->name }}</b></p>
                            <p>Client: <b>{{ $op->client->name }}- <small>{{ $op->client->phone }}</small></b></p>
                            <p>Beneficiaire : <b>{{ $op->beneficiaire }} - {{ $op->phone }} - <small>{{ $op->pays->name }}</small></b></p>
                            <p>Montant : <b>{{ number_format($op->montant,0,',','.') }}</b></p>
                            <p>Frais : <b>{{ number_format($op->frais,0,',','.') }}</b></p>
                            <p>Montant net : <b>{{ number_format($op->net,0,',','.') }}</b></p>
                            <p>Montant a percevoir : <b>{{ number_format($op->mtp,2,',','.') }}{{ $op->devise->abb }}</b></p>

                            <a class="btn btn-success" href="/operateur/operation/valider/{{ $op->token }}">VALIDER <i class="fa fa-check-circle"></i></a>
                        </div>
                    </div>

                @else

                @if(isset($client))
                <form action="/operateur/dashboard" method="post">
                    @csrf
                    <fieldset>
                        <legend>Infos du client</legend>
                        <div class="row">
                            <input type="hidden" value="{{ $client->id }}" name="client_id">
                            <div class="col-md-7 col-sm-12">
                                <div class="form-group">
                                    <input type="text" name="name" disabled value="{{ $client->name }}"  placeholder="Saisir le nom du client ..." class="form-control">
                                </div>
                            </div>
                            <div class="col-md-5 col-sm-12">
                                <div class="form-group">
                                    <input type="text" name="phone" disabled value="{{ $client->phone }}" placeholder="Saisir le Numero de telephone du client ..." class="form-control">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Infos de l'operation</legend>
                        <div class="row">
                            <div class="col-md-8 col-sm-12">
                                <div class="form-group">
                                    <input type="text" name="beneficiaire" required  placeholder="Saisir le nom du beneficiaire" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <input type="text" name="ben_phone" required  placeholder="Numero de telephone du beneficiaire" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="form-group">
                                    <input type="number" name="montant" required  placeholder="Montant en fcfa" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="form-group">
                                    <select name="pay_id" id="" required class="form-control">
                                        <option value="">Pays de destination</option>
                                        @foreach ($pays as $pay)
                                            <option value="{{ $pay->id }}">{{ $pay->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-12">
                                <div class="form-group">
                                    <select name="devise_id" id="" required class="form-control">
                                        <option value="">DEVISE</option>
                                        @foreach ($devises as $dev)
                                            <option value="{{ $dev->id }}">{{ $dev->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-12">
                                <div class="form-group">
                                    <input type="submit" value="Enregistrer" class="btn btn-danger">
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </form>
                @else
                    @if(isset($phone))
                        <form action="/operateur/dashboard" method="post">
                            @csrf
                            <fieldset>
                                <legend>Infos du client</legend>
                                <div class="row">
                                    <div class="col-md-7 col-sm-12">
                                        <div class="form-group">
                                            <input type="text" name="name"  placeholder="Saisir le nom du client ..." class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-5 col-sm-12">
                                        <div class="form-group">
                                            <input type="text" name="phone" value="{{ $phone }}" placeholder="Saisir le Numero de telephone du client ..." class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset>
                                <legend>Infos de l'operation</legend>
                                <div class="row">
                                    <div class="col-md-8 col-sm-12">
                                        <div class="form-group">
                                            <input type="text" name="beneficiaire" required  placeholder="Saisir le nom du beneficiaire" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <input type="text" name="ben_phone" required  placeholder="Numero de telephone du beneficiaire" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <div class="form-group">
                                            <input type="number" name="montant" required  placeholder="Montant en fcfa" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-12">
                                        <div class="form-group">
                                            <select name="pay_id" id="" required class="form-control">
                                                <option value="">Pays de destination</option>
                                                @foreach ($pays as $pay)
                                                    <option value="{{ $pay->id }}">{{ $pay->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-12">
                                        <div class="form-group">
                                            <select name="devise_id" id="" required class="form-control">
                                                <option value="">DEVISE</option>
                                                @foreach ($devises as $dev)
                                                    <option value="{{ $dev->id }}">{{ $dev->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-12">
                                        <div class="form-group">
                                            <input type="submit" value="Enregistrer" class="btn btn-danger">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </form>

                    @else
                        <form action="/operateur/dashboard" method="post">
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
                    @endif
                @endif

                @endif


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
                            <?php $somme = 0; ?>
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
                                <?php $somme = $somme + $operation->net; ?>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    CAISSE : <b>{{ number_format($somme,0,',','.') }}</b>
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
