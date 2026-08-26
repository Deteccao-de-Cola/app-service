<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Resources\AreaConhecimentoResource;
use App\Models\AREA_CONHECIMENTO;

class AreaConhecimentoController extends Controller
{
    public function index()
    {
        $areas = AREA_CONHECIMENTO::orderBy('idArea')->get();

        return AreaConhecimentoResource::collection($areas);
    }
}
