@extends('layouts.app')

@section('title', 'History')

@section('content')

<h1 style="text-align:center; color:#0077b6; margin-bottom:30px;">📋 Calculation History</h1>

@if($histories->isEmpty())
    <p style="text-align:center; color:#0077b6;">No history yet. Try calculating first!</p>
@else
<table style="width:100%; max-width:800px; margin:0 auto; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
    <thead>
        <tr>
            <th style="background:#0077b6; color:white; padding:12px;">#</th>
            <th style="background:#0077b6; color:white; padding:12px;">Income (Rp)</th>
            <th style="background:#0077b6; color:white; padding:12px;">Tax Rate (%)</th>
            <th style="background:#0077b6; color:white; padding:12px;">Tax Amount (Rp)</th>
            <th style="background:#0077b6; color:white; padding:12px;">Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($histories as $i => $h)
        <tr style="{{ $i % 2 == 0 ? 'background:#e0f7fa;' : '' }}">
            <td style="padding:10px; text-align:center;">{{ $i + 1 }}</td>
            <td style="padding:10px; text-align:center;">{{ number_format($h->income, 0, ',', '.') }}</td>
            <td style="padding:10px; text-align:center;">{{ $h->percentage }}%</td>
            <td style="padding:10px; text-align:center;">{{ number_format($h->tax_amount, 0, ',', '.') }}</td>
            <td style="padding:10px; text-align:center;">{{ \Carbon\Carbon::parse($h->created_at)->format('d M Y, H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

@endsection