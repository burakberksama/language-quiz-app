<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::withCount('questions')->get();
        return response()->json($sections);
    }

    public function show($id)
    {
        $section = Section::with(['questions.answers'])->findOrFail($id);
        return response()->json($section);
    }
}
