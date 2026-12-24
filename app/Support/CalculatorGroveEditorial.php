<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Render sanitized Markdown with an accessible table of contents, without client JS. */
final class CalculatorGroveEditorial
{
    public static function blog(string $markdown): array
    {
        $html = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 20,
        ]);
        $fallback = [['heading' => '', 'id' => 'article-intro', 'kind' => 'text', 'html' => $html]];
        $sections = $fallback;
        if (class_exists(\DOMDocument::class)) {
            $dom = new \DOMDocument('1.0', 'UTF-8');
            $loaded = $dom->loadHTML('<!doctype html><html><head><meta charset="UTF-8"></head><body><div id="cg-editorial-root">'.$html.'</div></body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
            $root = $loaded ? $dom->getElementById('cg-editorial-root') : null;
            if ($root) {
                $sections = [];
                $current = ['heading' => '', 'id' => 'article-intro', 'kind' => 'text', 'html' => ''];
                $n = 0;
                foreach ($root->childNodes as $node) {
                    if ($node instanceof \DOMElement && strtolower($node->tagName) === 'h2') {
                        if (trim($current['html']) !== '' || $current['heading'] !== '') {
                            $sections[] = $current;
                        }
                        $heading = trim($node->textContent);
                        $current = ['heading' => $heading, 'id' => 'article-section-'.(++$n), 'kind' => self::kind($heading), 'html' => ''];
                    } else {
                        $current['html'] .= $dom->saveHTML($node);
                    }
                }
                if (trim($current['html']) !== '' || $current['heading'] !== '') {
                    $sections[] = $current;
                }
            }
        }
        // Counting prose from the sanitized document is preferable to counting Markdown links.
        $plain = html_entity_decode(strip_tags(preg_replace('/<\/(?:p|h[1-6]|li|td|th|div)>/iu', '$0 ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return ['sections' => $sections ?: $fallback, 'minutes' => self::minutes($plain)];
    }

    public static function kind(string $heading): string
    {
        $heading = mb_strtolower($heading);
        return match (true) {
            str_contains($heading, 'frequently asked'), str_contains($heading, 'quick answers'), in_array($heading, ['faq', 'faqs'], true) => 'faq',
            str_starts_with($heading, 'example'), str_starts_with($heading, 'worked example') => 'example',
            str_contains($heading, 'checklist'), str_contains($heading, 'common mistakes') => 'checklist',
            str_starts_with($heading, 'sources') => 'sources',
            default => 'text',
        };
    }

    public static function minutes(string $text): int
    {
        $count = preg_match_all('/[\p{L}\p{N}]+(?:[’\x{0027}-][\p{L}\p{N}]+)*/u', $text);
        return max(1, (int) ceil(($count ?: 0) / 220));
    }
}
