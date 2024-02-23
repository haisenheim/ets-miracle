@extends('layouts.admin')

@section('content')

    <div style="padding-top: 30px" class="container">
        <div class="">

            <!-- Main content -->
            <div class="invoice p-3 mb-3">
              <!-- title row -->
              <div class="row">
                <div class="col-12">
                  <h4>
                    <small class="float-right">Date: {{ date_format($operation->created_at,'d/m/Y') }}</small>
                  </h4>
                </div>
                <!-- /.col -->
              </div>
              <hr/>
              <!-- info row -->
              <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                  CLIENT:
                  <address>
                    <strong>{{ $operation->client->name }} </strong><br>


                    Téléphone: {{ $operation->client->phone }}<br>

                  </address>
                </div>
                <!-- /.col -->

                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>TOTAL : {{ number_format($operation->net, 0,',','.') }} </b><br>
                  <br>


                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->
                <hr/>
              <div class="row">
                <?php $op = $operation; ?>
                <div class="card">
                    <div class="card-body">
                        <p>Code : <b>{{ $op->name }}</b></p>
                        <p>Client: <b>{{ $op->client->name }}- <small>{{ $op->client->phone }}</small></b></p>
                        <p>Beneficiaire : <b>{{ $op->beneficiaire }} - {{ $op->phone }} - <small>{{ $op->pays->name }}</small></b></p>
                        <p>Montant : <b>{{ number_format($op->montant,0,',','.') }} {{ $op->agence->pay->devise->abb }}</b></p>
                        <p>Frais : <b>{{ number_format($op->frais,0,',','.') }}</b></p>
                        <p>Montant net : <b>{{ number_format($op->net,0,',','.') }}</b></p>
                        <p>Montant a percevoir : <b>{{ number_format($op->mtp,2,',','.') }} {{ $op->pays->devise->abb }}</b></p>
                    </div>
                </div>
              </div>



            <!-- /.invoice -->

        </div>
    </div>
    </div>
@endsection



