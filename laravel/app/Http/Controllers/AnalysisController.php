<?php

namespace App\Http\Controllers;

use App\Services\RustProcessor;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

final class AnalysisController
{
    public function index(): View
    {
        return view('dashboard');
    }

    public function analyze(Request $request, RustProcessor $processor)
    {
        $validated = $request->validate(['text' => ['required', 'string', 'max:10000']]);

        try {
            return back()->with('text_result', $processor->process('/analyze/text', $validated))
                ->withInput();
        } catch (RuntimeException $exception) {
            return back()->withErrors(['service' => $exception->getMessage()])->withInput();
        }
    }

    public function statistics(Request $request, RustProcessor $processor)
    {
        $validated = $request->validate([
            'numbers' => ['required', 'string', 'max:2000', 'regex:/^\s*-?\d+(?:\.\d+)?(?:\s*,\s*-?\d+(?:\.\d+)?)*\s*$/'],
        ]);
        $numbers = array_map('floatval', array_map('trim', explode(',', $validated['numbers'])));

        if (count($numbers) > 100) {
            return back()->withErrors(['numbers' => 'Please provide at most 100 numbers.'])->withInput();
        }

        try {
            return back()->with('number_result', $processor->process('/analyze/numbers', ['numbers' => $numbers]))
                ->withInput();
        } catch (RuntimeException $exception) {
            return back()->withErrors(['service' => $exception->getMessage()])->withInput();
        }
    }
}
