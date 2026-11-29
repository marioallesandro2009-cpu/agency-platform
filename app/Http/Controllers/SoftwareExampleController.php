<?php

namespace App\Http\Controllers;

use App\Models\SoftwareExample;
use Illuminate\Http\Request;

class SoftwareExampleController extends Controller
{
    public function index(Request $request)
    {
        $page = SoftwareExample::page();
        $isLive = SoftwareExample::pageIsLive();

        // A draft is visible to signed-in staff only, as a preview.
        abort_unless($page && ($isLive || self::isStaff($request)), 404);

        return view("pages.concepts.index", [
            "page" => $page,
            "examples" => SoftwareExample::published()->ordered()->get(),
            "isDraft" => ! $isLive,
        ]);
    }

    public function show(Request $request, SoftwareExample $softwareExample)
    {
        $isLive = SoftwareExample::pageIsLive() && $softwareExample->is_published;

        abort_unless($isLive || self::isStaff($request), 404);

        return view("pages.concepts.show", [
            "example" => $softwareExample,
            "costs" => SoftwareExample::page()?->content["costs"] ?? [],
            "others" => SoftwareExample::published()->ordered()->whereKeyNot($softwareExample->getKey())->get(),
            "isDraft" => ! $isLive,
        ]);
    }

    public static function isStaff(Request $request): bool
    {
        return in_array($request->user()?->role, ["super_admin", "admin", "editor"], true);
    }
}
