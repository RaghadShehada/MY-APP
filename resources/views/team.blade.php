@extends('layout')

@section('content')
<div style="background:#e3f2fd; padding:20px; border-radius:10px;">
    <h2 style="color:#1976d2;">Our Team</h2>
    <table border="1" cellpadding="10" style="margin:auto; border-collapse:collapse;">
        <tr style="background:#bbdefb;">
            <th>Name</th>
            <th>Role</th>
        </tr>
        @foreach($team as $member)
        <tr>
            <td>{{ $member['name'] }}</td>
            <td>{{ $member['role'] }}</td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
