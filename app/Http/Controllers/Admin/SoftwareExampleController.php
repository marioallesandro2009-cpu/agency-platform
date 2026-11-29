<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SoftwareExample;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class SoftwareExampleController extends Controller
{
    public function index()
    {
        return Inertia::render("Admin/SoftwareExamples/Index", [
            // The admin routes bind by id, the public ones by slug.
            "examples" => SoftwareExample::ordered()->get(),
            "pageText" => SoftwareExample::page(),
            "mockups" => SoftwareExample::MOCKUPS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        SoftwareExample::create($data + [
            "slug" => $this->uniqueSlug($data["title"]),
            "order" => (int) SoftwareExample::max("order") + 1,
        ]);

        return back()->with("success", "Contoh berhasil ditambahkan.");
    }

    public function update(Request $request, SoftwareExample $softwareExample)
    {
        // The slug stays: it is the public address of the page.
        $softwareExample->update($this->validated($request, $softwareExample));

        return back()->with("success", "Contoh berhasil diperbarui.");
    }

    public function destroy(SoftwareExample $softwareExample)
    {
        $softwareExample->delete();

        return back()->with("success", "Contoh berhasil dihapus.");
    }

    public function togglePublish(SoftwareExample $softwareExample)
    {
        $softwareExample->update(["is_published" => ! $softwareExample->is_published]);

        return back();
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            "order" => "required|array",
            "order.*" => "required|integer|exists:software_examples,id",
        ]);

        foreach ($validated["order"] as $index => $id) {
            SoftwareExample::where("id", $id)->update(["order" => $index + 1]);
        }

        return back();
    }

    public function updatePage(Request $request)
    {
        $data = $request->validate([
            "title" => "required|string|max:255",
            "subtitle" => "required|string|max:255",
            // " | ExodineWeb" is appended, and search engines cut at about 60.
            "content.seo_title" => "required|string|max:47",
            "content.seo_description" => "required|string|max:160",
            "content.costs" => "sometimes|array|max:6",
            "content.costs.*.title" => "required|string|max:80",
            "content.costs.*.text" => "required|string|max:300",
        ]);

        $page = SoftwareExample::page();
        // Keys that were not submitted stay as they are.
        $data["content"] = array_merge($page?->content ?? [], $data["content"]);
        $page?->update($data);

        return back()->with("success", "Teks halaman berhasil diperbarui.");
    }

    public function togglePage()
    {
        $page = SoftwareExample::page();
        $page?->update(["is_visible" => ! $page->is_visible]);

        return back()->with("success", $page?->is_visible
            ? "Halaman contoh sudah terbit."
            : "Halaman contoh kembali menjadi draf.");
    }

    private function validated(Request $request, ?SoftwareExample $current = null): array
    {
        return $request->validate([
            "title" => "required|string|max:150",
            "category" => "required|string|max:60",
            "keyword" => ["required", "string", "max:150", Rule::unique("software_examples")->ignore($current?->id)],
            "seo_title" => "required|string|max:47",
            "seo_description" => "required|string|max:160",
            "card_summary" => "required|string|max:200",
            "about" => "required|string|max:1000",
            "problem" => "required|string|max:500",
            "steps" => "required|array|size:3",
            "steps.*.title" => "required|string|max:100",
            "steps.*.text" => "required|string|max:300",
            "features" => "required|array|min:4|max:5",
            "features.*.title" => "required|string|max:150",
            "features.*.text" => "required|string|max:800",
            "suitable_for" => "required|string|max:500",
            "mockup" => ["nullable", Rule::in(SoftwareExample::MOCKUPS)],
            "faqs" => "required|array|size:3",
            "faqs.*.question" => "required|string|max:300",
            "faqs.*.answer" => "required|string|max:1000",
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: "contoh";
        $slug = $base;

        for ($i = 2; SoftwareExample::where("slug", $slug)->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
