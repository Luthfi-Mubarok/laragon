@extends('layouts.landing')
@section('content')

<div class="container mt-5">
    <div class="card p-4 shadow">
        <form id="flightForm" class="row g-3">

            <div class="col-md-5">
                <label>Berangkat Dari</label>
                <input type="text" id="origin" name="origin" class="form-control city" placeholder="Jakarta" required>
            </div>

            <div class="col-md-1 d-flex align-items-end justify-content-center">
                <button type="button" id="swap" class="btn btn-light">⇄</button>
            </div>

            <div class="col-md-5">
                <label>Tujuan</label>
                <input type="text" id="destination" name="destination" class="form-control city" placeholder="Bali" required>
            </div>

            <div class="col-md-4">
                <label>Tanggal</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label>Maskapai</label>
                <select name="airline" class="form-control">
                    <option value="">Semua</option>
                    <option>Garuda Indonesia</option>
                    <option>Sriwijaya Air</option>
                </select>
            </div>

            <div class="col-md-2">
                <label>Min Harga</label>
                <input type="number" name="min_price" class="form-control">
            </div>

            <div class="col-md-2">
                <label>Max Harga</label>
                <input type="number" name="max_price" class="form-control">
            </div>

            <div class="col-md-12">
                <button class="btn btn-primary w-100">Cari Tiket</button>
            </div>
        </form>
    </div>

    <div id="result" class="mt-4"></div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<script>
const cities = ['Jakarta','Bali','Surabaya','Makassar','Medan','Singapore'];
$('.city').autocomplete({ source: cities });

$('#swap').click(function(){
    let o = $('#origin').val();
    let d = $('#destination').val();
    $('#origin').val(d);
    $('#destination').val(o);
});

$('#flightForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url: "{{ route('search.tiket') }}",
        data: $(this).serialize(),
        success: function(res){
            $('#result').html(res);
        }
    });
});

$(document).on('click', '.pagination a', function(e){
    e.preventDefault();
    $.get($(this).attr('href'), function(res){
        $('#result').html(res);
    });
});
</script>
@endsection