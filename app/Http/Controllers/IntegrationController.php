<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IntegrationController extends Controller
{

    public function get(Request $request)
    {
        return response()->json(["data" => $request->user()->integrations()]);
    }

    public function createFacebook()
    {

    }
}
