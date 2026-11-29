<?php

use App\Models\BlogPost;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /** The online store offer is hidden, so the one passing mention left in an article goes too. */
    public function up(): void
    {
        BlogPost::where("content", "like", "%toko online%")->get()->each(function (BlogPost $post) {
            $post->content = str_replace(" sistem CMS penuh atau toko online.", " sistem CMS penuh.", $post->content);
            $post->featured_image_alt = str_replace(
                "Pemilik UMKM sedang mengelola toko online dari laptop",
                "Pemilik usaha sedang meninjau website bisnisnya di laptop",
                (string) $post->featured_image_alt
            );
            $post->save();
        });
    }

    public function down(): void
    {
        // One-way text edit.
    }
};
