<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Word;

class WordController extends Controller
{
    public function index()
    {
        return view('frontend.words.index');
    }

    public function fetchWords(Request $request)
    {
        $request->validate([
            'from' => 'required|integer',
            'to'   => 'required|integer',
        ]);

        $words = Word::whereBetween('serial_number', [$request->from, $request->to])
            ->orderBy('serial_number', 'asc')
            ->get();

        return response()->json($words);
    }
}