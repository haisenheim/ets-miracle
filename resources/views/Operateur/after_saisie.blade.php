
@extends('layouts.operateur')


@section('content')
  <div class="container">
    <div class="card">
        <div class="card-body">
            <p>&numero; : <b>{{ $op->name }}</b></p>
            <p>Client: <b>{{ $op->client->name }}- <small>{{ $op->client->phone }}</small></b></p>
            <p>Beneficiaire : <b>{{ $op->beneficiaire }} - {{ $op->phone }} - <small>{{ $op->pays->name }}</small></b></p>
            <p>Montant : <b>{{ number_format($op->montant,0,',','.') }}{{ $op->agence->pay->devise->abb }}</b></p>
            <p>Frais : <b>{{ number_format($op->frais,0,',','.') }}</b></p>
            <p>Montant net : <b>{{ number_format($op->net,0,',','.') }}</b></p>
            <p>Montant a percevoir : <b>{{ number_format($op->mtp,2,',','.') }}{{ $op->pays->devise->abb }}</b></p>

            <a class="btn btn-success" href="/operateur/operation/valider/{{ $op->token }}">VALIDER <i class="fa fa-check-circle"></i></a>
        </div>
    </div>

  </div>
@endsection
