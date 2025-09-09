<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class QuoteController extends Controller
{
    // homePage
    public function index () {
        $quotes = $this->getquotes();

        return view('welcome', [
            'quotes' => $quotes,
        ]);
    }

    // get quotes from api
    public function getquotes ($numberOfQuotes = 5) {
        $quotes = [];

        for ($i = 0; $i < $numberOfQuotes; $i++) {
            // Http request
            $response = Http::withoutVerifying()->get('https://api.chucknorris.io/jokes/random');
            $quotedata = $response->json();

            // Push the quote in the quotes array
            array_push($quotes, $quotedata);
        }
        
        return $quotes;
    }
}