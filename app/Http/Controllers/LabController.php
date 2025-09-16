<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LabController extends Controller
{
    public function index()
    {
        return "main page denys";
    }

    public function about()
    {
        return "page about";
    }

    public function status(Request $request)
    {
        return response()->json([
            'status' => 'OK',
            'message' => 'Все працює.',
        ]);
    }

    public function echo(Request $request)
    {
        $name = $request->input('denys_sharavarskyi');

        return response()->json([
            'echo' => $name,
        ]);
    }
}
