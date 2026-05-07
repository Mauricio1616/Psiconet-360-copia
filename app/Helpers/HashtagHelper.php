<?php

namespace App\Helpers;

use App\Models\Hashtag;
use Illuminate\Support\Str;

class HashtagHelper
{
    /**
     * Extrae hashtags de un texto.
     */
    public static function extract($text)
    {
        preg_match_all('/#(\w+)/u', $text, $matches);
        return array_unique($matches[1]);
    }

    /**
     * Renderiza los hashtags y URLs en un texto como enlaces HTML.
     */
    public static function render($text)
    {
        $escapedText = e(trim($text));

        // 1. Renderizar URLs
        $textWithUrls = preg_replace(
            '/(https?:\/\/[^\s]+)/',
            '<a href="$1" target="_blank" class="text-blue-600 hover:underline">$1</a>',
            $escapedText
        );

        // 2. Renderizar Hashtags
        return preg_replace_callback('/#(\w+)/u', function ($matches) {
            $tag = $matches[1];
            $slug = Str::slug($tag);
            $url = route('estudiante.hashtags.show', $slug);
            
            return '<a href="' . $url . '" class="text-blue-500 hover:underline font-medium" wire:navigate>#' . $tag . '</a>';
        }, $textWithUrls);
    }

    /**
     * Sincroniza hashtags para una publicación.
     */
    public static function sync($publicacion, $tags)
    {
        $hashtagIds = [];

        foreach ($tags as $tagName) {
            $hashtag = Hashtag::firstOrCreate(
                ['nombre' => $tagName],
                ['slug' => Str::slug($tagName)]
            );
            
            $hashtagIds[] = $hashtag->id;
            
            // Incrementar contador solo si es nuevo para esta publicación
            if (!$publicacion->hashtags->contains($hashtag->id)) {
                $hashtag->increment('contador_uso');
            }
        }

        $publicacion->hashtags()->sync($hashtagIds);
    }
}
