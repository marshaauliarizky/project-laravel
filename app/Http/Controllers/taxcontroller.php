<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class taxcontroller extends Controller
{
    public function insertTaxRates()
    {
        $rates = [
            [0, 5400000, 0],
            [5400000.01, 5650000, 0.25],
            [5650000.01, 5950000, 0.5],
            [5950000.01, 6300000, 0.75],
            [6300000.01, 6750000, 1],
            [6750000.01, 7500000, 1.25],
            [7500000.01, 8550000, 1.5],
            [8550000.01, 9650000, 1.75],
            [9650000.01, 10050000, 2],
            [10050000.01, 10350000, 2.25],
            [10350000.01, 10700000, 2.5],
            [10700000.01, 11050000, 3],
            [11050000.01, 11600000, 3.5],
            [11600000.01, 12500000, 4],
            [12500000.01, 13750000, 5],
            [13750000.01, 15100000, 6],
            [15100000.01, 16950000, 7],
            [16950000.01, 19750000, 8],
            [19750000.01, 24150000, 9],
            [24150000.01, 999999999, 30],
        ];

        foreach ($rates as $r) {
            DB::table('tax_rates')->insert([
                'income_from' => $r[0],
                'income_to' => $r[1],
                'percentage' => $r[2],
            ]);
        }

        return response()->json(['message' => 'Tax rates added successfully']);
    }

    public function showForm()
    {
        return view('calculate');
    }

    public function dashboard()
    {
        $taxRates = DB::table('tax_rates')->orderBy('income_from')->get();
        
        $totalBrackets = $taxRates->count();
        $maxRate = $taxRates->max('percentage');
        $minRate = $taxRates->where('percentage', '>', 0)->min('percentage');
        
        $chartLabels = $taxRates->map(function($r) {
            return 'Rp ' . number_format($r->income_from, 0, ',', '.');
        })->values()->toArray();
        
        $chartData = $taxRates->pluck('percentage')->values()->toArray();

        return view('dashboard', compact('taxRates', 'totalBrackets', 'maxRate', 'minRate', 'chartLabels', 'chartData'));
    }

    public function calculateTax(Request $request)
    {
        $request->validate([
            'income' => 'required|numeric|min:0.01'
        ], [
            'income.required' => 'Income is required.',
            'income.numeric' => 'Income must be a number.',
            'income.min' => 'Income must be greater than zero.'
        ]);

        $income = $request->input('income');

        $taxRate = DB::table('tax_rates')
            ->where('income_from', '<=', $income)
            ->where('income_to', '>=', $income)
            ->first();

        $taxAmount = $taxRate ? $income * ($taxRate->percentage / 100) : 0;

        DB::table('tax_histories')->insert([
            'income' => $income,
            'tax_amount' => $taxAmount,
            'percentage' => $taxRate->percentage ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return view('calculate', [
            'income' => $income,
            'tax' => $taxAmount,
            'percentage' => $taxRate->percentage ?? 0
        ]);
    }

    public function history()
    {
        $histories = DB::table('tax_histories')->orderBy('created_at', 'desc')->get();
        return view('history', compact('histories'));
    }
}