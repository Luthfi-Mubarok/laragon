@if($flights->count() == 0)
<p class="text-center">Tidak ada penerbangan</p>
@else
@foreach($flights as $f)
<div class="card mb-3 p-3 shadow-sm">
    <b>{{ $f->airline }}</b> ({{ $f->flight_number }})<br>
    {{ $f->origin }} → {{ $f->destination }}<br>
    {{ $f->departure_time }} - {{ $f->arrival_time }}<br>
    <b>Rp {{ number_format($f->price) }}</b>
</div>
@endforeach

{{ $flights->links() }}
@endif
