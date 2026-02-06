<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use OpenAI\Laravel\Facades\OpenAI;

class ChatController extends Controller
{
    public function chat(Request $request)
    {
       /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::withToken(env('OPENAI_API_KEY'))
                ->post('https://api.openai.com/v1/responses', [
                    'model' => 'gpt-4.1-mini',
                    'input' => $request->message,
                ]);


            // print_r($response);
            if ($response->status() !== 200) { 
                return response()->json([
                    'reply' => 'AI error'
                ], 500);
            }

            return response()->json([
                'reply' => $response->json('output.0.content.0.text')
            ]);

    }
}


