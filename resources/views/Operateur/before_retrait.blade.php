
@extends('layouts.operateur')


@section('content')
  <div class="container">
    <div class="card">
        <div class="card-body">
            <p>&numero; : <b>{{ $op->name }}</b></p>
            <p>Expediteur: <b>{{ $op->client->name }}- <small>{{ $op->client->phone }}</small></b></p>
            <p>Beneficiaire : <b>{{ $op->beneficiaire }} - {{ $op->phone }} - <small>{{ $op->pays->name }}</small></b></p>
            <p>Montant a percevoir : <b>{{ number_format($op->mtp,2,',','.') }} {{ $op->pays->devise->abb }}</b></p>
            @if(!$op->received_at)
                <a class="btn btn-danger" href="/operateur/operation/confirm-retrait/{{ $op->token }}">Confirmer le retrait<i class="fa fa-check-circle"></i></a>
            @endif


        </div>
    </div>
  </div>
@endsection
