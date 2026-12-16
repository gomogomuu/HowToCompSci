<?php

namespace App\Http\Controllers;

use App\Models\Guide;

class GuideController extends Controller
{
    public function index()
    {
        $guides = Guide::orderBy('sort_order')->get()->groupBy('category');
        return view('guides.index', compact('guides'));
    }

    public function show(Guide $guide)
    {
        return view('guides.show', compact('guide'));
    }
}