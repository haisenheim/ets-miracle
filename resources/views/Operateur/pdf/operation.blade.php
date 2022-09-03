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
    <?php $op = $operation; ?>
    <div class="card">
        <h5>RECU CLIENT</h5>
        <div class="card-body">
            <p>Code : <b>{{ $op->name }}</b></p>
            <p>Client: <b>{{ $op->client->name }}- <small>{{ $op->client->phone }}</small></b></p>
            <p>Beneficiaire : <b>{{ $op->beneficiaire }} - {{ $op->phone }} - <small>{{ $op->pays->name }}</small></b></p>
            <p>Montant : <b>{{ number_format($op->montant,0,',','.') }}</b></p>
            <p>Frais : <b>{{ number_format($op->frais,0,',','.') }}</b></p>
            <p>Montant net : <b>{{ number_format($op->net,0,',','.') }}</b></p>
            <p>Montant a percevoir : <b>{{ number_format($op->mtp,2,',','.') }}{{ $op->devise->abb }}</b></p>
        </div>
    </div>

    <hr>
    <br>

    <div class="card">
        <h6>RECU CAISSE</h6>
        <div class="card-body">
            <p>Code : <b>{{ $op->name }}</b></p>
            <p>Client: <b>{{ $op->client->name }}- <small>{{ $op->client->phone }}</small></b></p>
            <p>Beneficiaire : <b>{{ $op->beneficiaire }} - {{ $op->phone }} - <small>{{ $op->pays->name }}</small></b></p>
            <p>Montant : <b>{{ number_format($op->montant,0,',','.') }}</b></p>
            <p>Frais : <b>{{ number_format($op->frais,0,',','.') }}</b></p>
            <p>Montant net : <b>{{ number_format($op->net,0,',','.') }}</b></p>
            <p>Montant a percevoir : <b>{{ number_format($op->mtp,2,',','.') }}{{ $op->devise->abb }}</b></p>
        </div>
    </div>


</body>
</html>

