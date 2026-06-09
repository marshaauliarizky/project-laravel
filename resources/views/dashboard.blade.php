@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 style="text-align:center; color:#0077b6; margin-bottom: 30px;">Tax Rate Dashboard</h1>

{{-- Stats --}}
<div style="display:flex; justify-content:center; gap:20px; max-width:800px; margin: 0 auto 30px;">
    <div style="background:#0077b6; color:white; padding:20px 30px; border-radius:10px; text-align:center; flex:1; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
        <h2 style="font-size:2em; margin:0;">{{ $totalBrackets }}</h2>
        <p>Total Tax Brackets</p>
    </div>
    <div style="background:#0077b6; color:white; padding:20px 30px; border-radius:10px; text-align:center; flex:1; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
        <h2 style="font-size:2em; margin:0;">{{ $minRate }}%</h2>
        <p>Lowest Tax Rate</p>
    </div>
    <div style="background:#0077b6; color:white; padding:20px 30px; border-radius:10px; text-align:center; flex:1; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
        <h2 style="font-size:2em; margin:0;">{{ $maxRate }}%</h2>
        <p>Highest Tax Rate</p>
    </div>
</div>

{{-- Table --}}
<table style="width:100%; max-width:800px; margin:0 auto; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
    <thead>
        <tr>
            <th style="background:#0077b6; color:white; padding:12px; text-align:center;">#</th>
            <th style="background:#0077b6; color:white; padding:12px; text-align:center;">Income From (Rp)</th>
            <th style="background:#0077b6; color:white; padding:12px; text-align:center;">Income To (Rp)</th>
            <th style="background:#0077b6; color:white; padding:12px; text-align:center;">Tax Rate (%)</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($taxRates as $i => $rate)
        <tr style="{{ $i % 2 == 0 ? 'background:#e0f7fa;' : '' }}">
            <td style="padding:10px 12px; text-align:center;">{{ $i + 1 }}</td>
            <td style="padding:10px 12px; text-align:center;">{{ number_format($rate->income_from, 0, ',', '.') }}</td>
            <td style="padding:10px 12px; text-align:center;">{{ number_format($rate->income_to, 0, ',', '.') }}</td>
            <td style="padding:10px 12px; text-align:center;">{{ $rate->percentage }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- Chart --}}
<div style="max-width:800px; margin:30px auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
    <h3 style="text-align:center; color:#0077b6;">📈 Tax Rate Chart</h3>
    <canvas id="taxChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json($chartLabels);
    const data = @json($chartData);

    new Chart(document.getElementById('taxChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Tax Rate (%)',
                data: data,
                backgroundColor: '#00b4d8',
                borderColor: '#0077b6',
                borderWidth: 1,
                borderRadius: 5,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Tax Rate (%)' } },
                x: { title: { display: true, text: 'Income From (Rp)' }, ticks: { maxRotation: 45, font: { size: 10 } } }
            }
        }
    });
</script>

@endsection