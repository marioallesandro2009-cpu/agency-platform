<?php

namespace Tests\Feature;

use Tests\TestCase;

class HiddenButtonStyleTest extends TestCase
{
    /** Guards the consultation wizard: a hidden .btn-space button must stay hidden, in source and in the shipped CSS. */
    public function test_hidden_space_buttons_are_not_displayed(): void
    {
        $this->assertMatchesRegularExpression('/\.btn-space\.hidden\s*\{\s*display:\s*none;?\s*\}/', file_get_contents(resource_path("css/app.css")));

        $built = collect(glob(public_path("build/assets/blade-app-*.css")))->map(fn ($f) => file_get_contents($f))->implode("");
        $this->assertStringContainsString(".btn-space.hidden{display:none}", $built, "Jalankan npm run build.");
    }
}
