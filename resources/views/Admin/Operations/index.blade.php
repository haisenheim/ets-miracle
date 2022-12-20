
@extends('layouts.admin')



@section('content')
  <div class="container">
        <div class="table-responsive">
            <div class="card bg-light">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <h5 class="card-title">HISTORIQUE DES OPERATIONS</h5>
                        </div>
                        <fieldset>
                            <legend>Tirer le listing</legend>
                            <form action="/admin/search" class="form-inline" method="get">
                                <div class="form-group">
                                    <label for="">DU</label>
                                    <input type="date" name="from" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="">AU</label>
                                    <input type="date" name="to" class="form-control">
                                </div>
                                <div class="form-group mt-2">
                                    <button type="submit" class="btn btn-sm btn-info">Charger</button>
                                </div>
                            </form>
                        </fieldset>
                    </div>
                </div>
                <div class="card-body table-responsive">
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
                                    <td>{{ $operation->client?$operation->client->name .' ('. $operation->client->phone .')':'-' }}</td>
                                    <td>{{ $operation->beneficiaire }} <span>( {{ $operation->phone }} )</span></td>
                                    <td></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    {{ $operations->links() }}
                </div>
            </div>
        </div>
  </div>
@endsection
