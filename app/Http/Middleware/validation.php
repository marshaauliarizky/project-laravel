<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class validation
{
    public function handle(Request $request, Closure $next)
    {
        $incomeVal = $request->input('income');

        if (empty($incomeVal) || !is_numeric($incomeVal) || floatval($incomeVal) <= 0) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['income' => 'Please enter a valid, positive income amount.']);
        }

        return $next($request);
    }
}
