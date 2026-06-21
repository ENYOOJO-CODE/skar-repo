<?php

namespace App\Http\Controllers;

// use function;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PostApiService extends Controller
{
    // 
    public function getHttp() {
        $client = Http::get('http');
        return $response->json();
    }
}
