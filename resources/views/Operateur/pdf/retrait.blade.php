<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Operations Journalieres</title>

</head>
<body>
    <style>
        .table-bordered thead th, .table-bordered thead td {
            border-bottom-width: 2px;
        }
        .table thead th {
        vertical-align: bottom;
        border-bottom: 2px solid #dee2e6;
            border-bottom-width: 2px;
        }
        .table-striped tbody tr:nth-of-type(2n+1) {
        background-color: rgba(0, 0, 0, 0.05);
        }
        .table-bordered th, .table-bordered td {
        border: 1px solid #dee2e6;
            border-bottom-width: 1px;
            border-left-width: 1px;
        }

élément {

}
table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td {

    border-bottom-width: 0;

}
table.table-bordered.dataTable th, table.table-bordered.dataTable td {

    border-left-width: 0;

}
table.dataTable td, table.dataTable th {

    -webkit-box-sizing: content-box;
    box-sizing: content-box;

}
.table-bordered th, .table-bordered td {

    border: 1px solid #dee2e6;
        border-bottom-width: 1px;
        border-left-width: 1px;

}
.table-sm th, .table-sm td {
    font-size: 11px;
    padding: 0.3rem;

}
    </style>
    <?php $op = $operation; $agence= $operation->agence;?>
    <div class="card" style="margin-bottom: 40px;">
        <@if($agence->pay_id==4)
        <div class="card-header" style="max-width: 700px; margin:10px auto;">
            <div class="header"><span style="font-weight: 900; font-size:2.5rem;">W.I.H SAS</span></div>
            <div><span style="font-weight: 700; font-size:1.2rem;">SIEGE SOCIAL: BOULEVARD DU 30 JUIN No 767</span></div>
            <div><span style="font-weight: 700; font-size:1rem;">TEL: +24385585888 / +243832988888</span></div>
            <div><span style="font-weight: 700; font-size:0.8rem;">CD/KIN/RCCM/14-B-3330</span></div>
        </div>
        @else
        <div class="card-header" style="max-width: 700px; margin:10px auto;">
            <div class="header"><span style="font-weight: 900; font-size:2.5rem;"> ETS MIRACLE SERVICES</span></div>
            <div><span style="font-weight: 700; font-size:1.2rem;">GRANDE MOSQUEE (GALERIE PANAFRICAINE)</span></div>
            <div><span style="font-weight: 700; font-size:1rem;">TEL: 040179509</span></div>
        </div>
        @endif

        <h6>RECU CAISSE</h6>
        <div class="card-body">
            Code : <b>{{ $op->name }}</b>
            <br>Expediteur: <b>{{ $op->client->name }}- <small>{{ $op->client->phone }} - <b>{{ $op->agence->pay->code      }}</b></small></b></p>
            <br>Bénéficiaire : <b>{{ $op->beneficiaire }} - {{ $op->phone }} - <small>{{ $op->pays->code }}</small></b>

            <br>Montant  à percevoir : <b>{{ number_format($op->mtp,2,',','.') }}{{ $op->pays->devise->abb }}</b>
        </div>
        <div style="margin: 3px 40px;">
                <div style="max-width: 800px; margin:10px auto"><h5>Signature</h5></div>
            <div style="float: left" class="div-signature">
                CAISSE
            </div>
            <div style="float: right" class="div-signature">
                CLIENT
            </div>
        </div>
    </div>

    <hr class="m-2">

    <div class="card">
        @if($agence->pay_id==4)
        <div class="card-header" style="max-width: 700px; margin:10px auto;">
            <div class="header"><span style="font-weight: 900; font-size:2.5rem;">W.I.H SAS</span></div>
            <div><span style="font-weight: 700; font-size:1.2rem;">SIEGE SOCIAL: BOULEVARD DU 30 JUIN No 767</span></div>
            <div><span style="font-weight: 700; font-size:1rem;">TEL: +24385585888 / +243832988888</span></div>
            <div><span style="font-weight: 700; font-size:0.8rem;">CD/KIN/RCCM/14-B-3330</span></div>
        </div>
        @else
        <div class="card-header" style="max-width: 700px; margin:10px auto;">
            <div class="header"><span style="font-weight: 900; font-size:2.5rem;"> ETS MIRACLE SERVICES</span></div>
            <div><span style="font-weight: 700; font-size:1.2rem;">GRANDE MOSQUEE (GALERIE PANAFRICAINE)</span></div>
            <div><span style="font-weight: 700; font-size:1rem;">TEL: 040179509</span></div>
        </div>
        @endif
        <h6>RECU CAISSE</h6>
        <div class="card-body">
            Code : <b>{{ $op->name }}</b>
            <br>Expediteur: <b>{{ $op->client->name }}- <small>{{ $op->client->phone }} - <b>{{ $op->agence->pay->code      }}</b></small></b></p>
            <br>Bénéficiaire : <b>{{ $op->beneficiaire }} - {{ $op->phone }} - <small>{{ $op->pays->code }}</small></b>

            <br>Montant  à percevoir : <b>{{ number_format($op->mtp,2,',','.') }}{{ $op->pays->devise->abb }}</b>
        </div>
        <div style="margin: 3px 40px;">
                <div style="max-width: 800px; margin:10px auto"><h5>Signature</h5></div>
            <div style="float: left" class="div-signature">
                CAISSE
            </div>
            <div style="float: right" class="div-signature">
                CLIENT
            </div>
        </div>
    </div>


</body>
</html>

