@extends('layout')

@section('content')
<div style="background:#e8f5e9; padding:20px; border-radius:10px;">
    <h2 style="color:#388e3c;">Features</h2>
    <ul>
        @foreach($features as $feature)
            <li style="margin:5px; color:#2e7d32;">{{ $feature }}</li>
        @endforeach
    </ul>
</div>
@endsection
