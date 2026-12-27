<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoftwareExample extends Model
{
    /** page_sections row holding the index text and the publish switch. */
    public const PAGE = "software-examples";

    public const SECTION = "content";

    /** Illustrations available in partials/public/concept-mockup. */
    public const MOCKUPS = ["training", "chat", "content", "stock", "orders", "approval", "exam", "track"];

    protected $fillable = [
        "title", "slug", "category", "keyword", "seo_title", "seo_description", "card_summary", "about",
        "problem", "steps", "features", "suitable_for", "mockup", "faqs", "is_published", "order",
    ];

    protected $casts = [
        "steps" => "array",
        "features" => "array",
        "faqs" => "array",
        "is_published" => "boolean",
    ];

    public function getRouteKeyName(): string
    {
        return "slug";
    }

    public function scopePublished($query)
    {
        return $query->where("is_published", true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy("order")->orderBy("id");
    }

    public static function page(): ?PageSection
    {
        return PageSection::where("page", self::PAGE)->where("section_type", self::SECTION)->first();
    }

    /** True once the owner has published the pages and there is something to show. */
    public static function pageIsLive(): bool
    {
        return (bool) self::page()?->is_visible && self::published()->exists();
    }
}
