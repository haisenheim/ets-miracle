
@extends('layouts.marchand')

@section('content-header')
    <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h2 class="m-0 text-dark">Commande : {{ $order->name }}</h2>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/national/dashboard">ACCUEIL</a></li>
              <li class="breadcrumb-item">Commandes</li>
              <li class="breadcrumb-item active">{{ $order->name }}</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
@endsection

@section('content')

    <div style="padding-top: 30px" class="container">
        <div class="">

            <!-- Main content -->
            <div class="invoice p-3 mb-3">
              <!-- title row -->
              <div class="row">
                <div class="col-12">
                  <h4>
                    <small class="float-right">Date: {{ date_format($facture->created_at,'d/m/Y') }}</small>
                  </h4>
                </div>
                <!-- /.col -->
              </div>
              <hr/>
              <!-- info row -->
              <div class="row invoice-info">
                <div class="col-sm-4 invoice-col">
                  CLINIQUE:
                  <address>
                    <strong>{{ $facture->centre->name }} </strong><br>
                    {{ $facture->centre->address }}<br>

                    Téléphone: {{ $facture->centre->phone }}<br>
                    Email: {{ $facture->centre->email }}<br/>

                  </address>
                </div>
                <!-- /.col -->

                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>TOTAL : {{ number_format($facture->montant, 0,',','.') }} </b><br>
                  <br>


                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->
                <hr/>
              <div class="row">
                <div class="table-responsive col-md-12 col-sm-12">
                   <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>DATE</th>
                                <th>MONTANT</th>
                                <th>CARTE</th>

                            </tr>
                        </thead>
                        <tbody>
                            @if($facture->paiements)
                                <?php $i=1 ?>
                                @foreach($facture->paiements as $ligne)

                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ date_format($ligne->created_at, 'd/m/Y') }}</td>
                                        <th>{{ number_format($ligne->cout, 0,',','.') }}</th>
                                        <td>{{ $ligne->carte?$ligne->carte->name:'-' }}</td>

                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                   </table>
                </div>
              </div>



            <!-- /.invoice -->

        </div>
    </div>
    </div>
@endsection


@section('nav_actions')


@endsection
