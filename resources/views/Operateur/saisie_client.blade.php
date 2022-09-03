
@extends('layouts.operateur')
@section('content')
  <div class="container">
        <div style="min-height: 100px;" class="bg-light mt-3 p-3">
            <form action="/operateur/transactions" method="POST">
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
                                <button class="btn btn-danger btn-sm" id="btn-save" type="submit">ENREGISTRER</button>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>

  </div>

  <script>
    $('#btn-save_').click(function(e){
        console.log("Oooooooohhhhh");
        e.preventDefault();
        var form ={};
        form.client_id=$('#client_id').val();

        form.beneficiaire=$('#beneficiaire').val();
        form.ben_phone=$('#ben_phone').val();
        form.montant=$('#montant').val();
        form.pay_id=$('#pay_id').val();
        form.devise_id=$('#devise_id').val();
        $.ajax({
            url:'/operateur/save',
            type:'POST',
            dataType:'json',
            data:{donnee:form,_token:$('input[name="_token"]').val()},
            success:function(data){
                window.location.replace('/operateur/operation/validate'+data);
            },
            error:function(){
                console.log("Erreur de soumission");
            }
        });
    });
</script>

@endsection
