<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    public function index(){
        return view('index');
    }

    public function generateProductContent(Request $request)
    {
            $request->validate([
            'type' => 'required|string|max:100'
            ]);
                $productType = $request->input('type');
                $prompt = "Generate a creative product title and description for a {$productType}.";
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . env('GEMINI_API_KEY'), [
                        'contents' => [
                            [
                                'parts' => [
                                    [
                                        'text' => $prompt
                                    ]
                                ]
                            ]
                        ]
            ]);
                $result = $response->json();
                
                $text = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'No result found.';
                // dd($text);
                    return view('index', [
                        'generated' => $text,
                        'type' => $productType
                    ]);
    }
}