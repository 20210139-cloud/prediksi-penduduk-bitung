<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StudyController extends Controller
{
    public function index(Request $request)
    {
        // fetch data from api
        $response = Http::get("https://jsonplaceholder.typicode.com/users");

        $payload = null;

        if ($response->successful()) {
            // dapatkan response api
            $payload = $response->json();
        }

        $data = [
            'title' => 'CASE 1 ',
            'payload' => $payload

        ];
        return view('adminpage.study', $data);
    }
}
