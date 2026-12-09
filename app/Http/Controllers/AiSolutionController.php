<?php

namespace App\Http\Controllers;

use App\Models\SoftwareExample;

class AiSolutionController extends Controller
{
    /** Concept pages the AI page links to, when they are published. */
    private const EXAMPLE_SLUGS = ["chatbot-ai-bisnis", "pelatihan-karyawan-ai", "pabrik-konten-ai"];

    public function index()
    {
        return view("pages.ai-solutions", [
            // Keyed by slug so the page links only to examples that are live.
            "examples" => SoftwareExample::pageIsLive()
                ? SoftwareExample::published()->whereIn("slug", self::EXAMPLE_SLUGS)->get()->keyBy("slug")
                : collect(),
        ]);
    }
}
