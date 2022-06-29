
@extends('layouts.marchand')

@section('content-header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0">PARAMETRES</h1>
    </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

@section('content')
  <div class="container parametres">
        <form action="/marchand/parametres">
            <div class="form">
                <div class="form-group">
                    <label for="">Montant min. d'un bon d'achat</label>
                    <input type="number" name="montant_min_bon" value="{{ $param->montant_min_bon }}">
                </div>
            </div>
        </form>
  </div>

  <style>
    div.card{
        min-height: 200px;
        margin: 20px 10px;
    }
  </style>
@endsection
