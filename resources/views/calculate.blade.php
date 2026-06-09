@extends('layouts.app')

@section('title', 'Tax Calculator')

@section('content')

<h1 style="text-align:center; color:#0077b6;">Calculator Tax</h1>

@if ($errors->any())
    <div style="color:red; text-align:center; margin-bottom:20px;">
        <ul style="list-style:none;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ url('/calculate') }}" style="background:#90e0ef; padding:20px; border-radius:10px; max-width:400px; margin:30px auto; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
    @csrf
    <label style="font-weight:bold; display:block; margin-bottom:8px;">Your Income (in IDR):</label>
    <input type="text" name="income" value="{{ old('income') }}" placeholder="Enter Income Value"
        style="width:100%; padding:10px; border:2px solid #00b4d8; border-radius:5px; margin-bottom:15px;">
    <button type="submit" style="background:#0077b6; color:white; padding:10px 15px; border:none; border-radius:5px; cursor:pointer; width:100%;">
        Check Tax
    </button>
</form>

@if (isset($tax))
    <div style="background:#e0f7fa; border-left:6px solid #0077b6; margin:30px auto; padding:15px; max-width:400px; border-radius:5px;">
        <h2 style="color:#0077b6;">Tax Details</h2>
        <p><strong>Input Income:</strong> Rp {{ number_format($income, 0, ',', '.') }}</p>
        <p><strong>Applied Tax Rate:</strong> {{ $percentage }}%</p>
        <p><strong>Calculated Tax:</strong> Rp {{ number_format($tax, 0, ',', '.') }}</p>
    </div>
@endif

@endsection