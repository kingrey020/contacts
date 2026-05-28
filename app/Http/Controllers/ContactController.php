<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function index()
    {
        // Use the raw string directly
        $serviceKey = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imdrdmp6d3dsY2dqemxlbndncXd5Iiwicm9sZSI6InNlcnZpY2Vfcm9sZSIsImlhdCI6MTc3NTc3MDA3NywiZXhwIjoyMDkxMzQ2MDc3fQ.a7lp0ypA06xc_MtYjHsTchf1RR-v8D6LmP9oJo8nqbg';

        $response = Http::withHeaders([
            'apikey' => $serviceKey,
            'Authorization' => 'Bearer ' . $serviceKey,
            'Prefer' => 'return=representation'
        ])->get('https://gkvjzwwlcgjzlenwgqwy.supabase.co/rest/v1/contacts?select=*');

        // --- DEBUGGING STEP ---
        // If your page is empty, remove the // below to see the error from Supabase
        // dd($response->json()); 
        // ----------------------

        $contacts = $response->successful() ? $response->json() :[];

        return view('contacts', compact('contacts'));
    }
}