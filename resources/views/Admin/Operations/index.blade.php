
@extends('layouts.admin')



@section('content')
  <div class="container">
        <div class="table-responsive">
            <div class="card bg-light">
                <div class="card-header">
                    <h5 class="card-title">HISTORIQUE DES OPERATIONS</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-bordered table-striped data-table">
                        <thead>
                            <tr>
                                <th>DATE</th>
                                <th>&numero;</th>
                                <th>OPERATEUR</th>
                                <th>A</th>
                                <th>MONTANT</th>
                                <th>EXPEDITEUR</th>
                                <th>BENEFICIAIRE</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($operations as $operation)
                                <tr>
                                    <td>{{ date_format($operation->created_at,'d/m/Y H:i:s') }}</td>
                                    <td><a href="/admin/operations/{{ $operation->id }}">{{ $operation->name }}</a></td>
                                    <td>{{ $operation->user?$operation->user->name."(".$operation->agence->name.")":'-' }}</td>
                                    <td>{{ $operation->pays?$operation->pays->code:'-' }}</td>
                                    <td>{{ number_format($operation->montant,0,',','.') }}</td>
                                    <td>{{ $operation->client?$operation->client->name:'-' }}</td>
                                    <td>{{ $operation->beneficiaire }} <span>( {{ $operation->phone }} )</span></td>
                                    <td></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
  </div>
@endsection
