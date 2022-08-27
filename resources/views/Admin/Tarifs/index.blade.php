
@extends('layouts.admin')



@section('content')
  <div class="container">
        <div class="row">
            <div class="col-md-8 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h3>TARIFS</h3>
                        <a href="" data-toggle='modal' data-target='#select' class="btn btn-xs btn-danger pull-right"><i class="fa fa-2x fa-cogs"></i></a>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>MIN</th>
                                    <th>MAX</th>
                                    <th>MONTANT</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($tarifs))
                                @foreach ($tarifs as $tarif)
                                    <tr>
                                        <td>{{ $tarif->intervalle->min }}</td>
                                        <td>{{ $tarif->intervalle->max }}</td>
                                        <td class="mt" data-id="{{ $tarif->id }}" contenteditable="true">{{ $tarif->montant }}</td>
                                    </tr>
                                @endforeach
                                    <tr>
                                        <td colspan="3">
                                            <button id="btn-save" class="btn btn-xs btn-danger"><i class="fa fa-1x fa-save"></i> ENREGISTRER</button>
                                        </td>
                                    </tr>

                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
  </div>
  @csrf
  <script>
    $('#btn-save').click(function(){
        var _token = $('input[name="_token"]').val();
        var tarif = [];
        $('.mt').each(function(){
            var elt={}
            elt.id =$(this).data('id');
            elt.montant=$(this).text();
            tarif.push(elt);
        });
        $.ajax({
            url:'/admin/tarifs/save',
            type:'post',
            dataType:'json',
            data:{'_token':_token,'tarifs':tarif},
            success:function(data){
                window.location.reload();
            }
        });
    });
  </script>
  <div class="modal fade" id="select">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">SELECTION DES PAYS</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @if(isset($tarifs))
            <form method="get" action="/admin/tarifs/load">
                <div class="modal-body">
                <fieldset>
                    <legend>Pays</legend>
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="form-group">
                                <select name="start_id" id="" required class="form-control">
                                    <option value="">Depart ....</option>
                                    @foreach ($pays as $ville)
                                        <option value="{{ $ville->id }}">{{ $ville->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <select name="end_id" id="" required class="form-control">
                                    <option value="">Destination ....</option>
                                    @foreach ($pays as $ville)
                                        <option value="{{ $ville->id }}">{{ $ville->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </fieldset>
                </div>
                <div class="modal-footer justify-content-between">
                <button type="submit" class="btn btn-danger">Enregistrer</button>
                </div>
            </form>
        @else

        <form method="get" action="/admin/tarifs/generate">
            <div class="modal-body">
              <fieldset>
                  <legend>Pays</legend>
                  <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="form-group">
                            <select name="start_id" id="" required class="form-control">
                                <option value="">Depart ....</option>
                                @foreach ($pays as $ville)
                                    <option value="{{ $ville->id }}">{{ $ville->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <select name="end_id" id="" required class="form-control">
                                <option value="">Destination ....</option>
                                @foreach ($pays as $ville)
                                    <option value="{{ $ville->id }}">{{ $ville->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                  </div>
              </fieldset>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="submit" class="btn btn-danger">GENERER</button>
            </div>
            </form>

        @endif

      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
@endsection
