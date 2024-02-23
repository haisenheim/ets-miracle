
@extends('layouts.admin')



@section('content')
  <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h3>TAUX DE CHANGE PAR PAYS</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-bordered data-table">
                            <thead>
                                <tr>
                                    <th>PAYS</th>
                                    <th>DEVISE DE REFERENCE</th>
                                    <th>DEVISE CIBLE</th>
                                    <th>VALEUR DU CHANGE</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($devpays as $item)
                                    <tr>
                                        <td>{{ $item->pay->name }}</td>
                                        <td>{{ $item->pay->devise->name }} ({{ $item->pay->devise->abb }})</td>
                                        <td>{{ $item->devise->name }} ({{ $item->devise->abb }})</td>
                                        <td>
                                            {{ $item->change }}
                                        </td>
                                        <td>
                                            <a data-id="{{ $item->id }}" data-valeur="{{ $item->change }}" data-toggle="modal" data-target="#editModal" class="btn btn-edit btn-sm btn-warning" title="Modifier" ><i class="fa fa-pen"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
  </div>

  <div class="modal fade" id="editModal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">MODIFIER LA VALEUR</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="POST" action="/admin/devises">
        <div class="modal-body">
            @csrf
            <input type="hidden" name="id" id="id">
            <div class="form-group">
                <input type="text" id="valeur" class="form-control" name="valeur">
            </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="submit" class="btn btn-danger">Enregistrer</button>
        </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>

  <script>
    $('.btn-edit').click(function(){
        var valeur = $(this).data('valeur');
        var id = $(this).data('id');
        $('#id').val(id);
        $('#valeur').val(valeur);
    });
  </script>
@endsection
