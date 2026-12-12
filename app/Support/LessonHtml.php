<?php
namespace App\Support;

use DOMDocument;
use DOMNode;
use DOMElement;

/** Rebuild a small, attribute-free HTML subset. Never trust browser HTML. */
final class LessonHtml
{
    private const TAGS = ['p','div','br','strong','b','em','i','u','s','h2','h3','h4','ul','ol','li','blockquote','table','thead','tbody','tfoot','tr','th','td','hr','ruby','rt','rp','a'];
    private const DROP = ['script','style','iframe','object','embed','svg','math','template','noscript','form','input','button','textarea','select','img','audio','video','source','link','meta','base'];

    public static function safeUrl(?string $url): ?string
    {
        $url = trim((string) $url);
        if (! preg_match('~^https://~i', $url) || preg_match('/[\x00-\x20\x7f]/', $url) || ! filter_var($url, FILTER_VALIDATE_URL)) return null;
        $parts = parse_url($url);
        return isset($parts['host']) && ! isset($parts['user']) && ! isset($parts['pass']) ? $url : null;
    }

    public static function clean(?string $html): string
    {
        if ($html === null || $html === '') return '';
        if (! class_exists(DOMDocument::class)) throw new \RuntimeException('PHP DOM extension is required for the rich lesson editor.');
        $doc = new DOMDocument('1.0', 'UTF-8');
        $old = libxml_use_internal_errors(true);
        try {
            $doc->loadHTML('<!doctype html><html><head><meta charset="UTF-8"></head><body>'.$html.'</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
            $body = $doc->getElementsByTagName('body')->item(0);
            return $body ? self::children($body, 0) : '';
        } finally { libxml_clear_errors(); libxml_use_internal_errors($old); }
    }

    private static function children(DOMNode $node, int $depth): string
    {
        if ($depth > 80) return '';
        $out = '';
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $out .= htmlspecialchars($child->nodeValue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                continue;
            }
            if (! $child instanceof DOMElement) continue;
            $tag = strtolower($child->tagName);
            if (in_array($tag, self::DROP, true)) continue;
            $inner = self::children($child, $depth + 1);
            if (! in_array($tag, self::TAGS, true)) { $out .= $inner; continue; }
            if (in_array($tag, ['br','hr'], true)) { $out .= '<'.$tag.'>'; continue; }
            if ($tag === 'a') {
                $href = self::safeUrl($child->getAttribute('href'));
                $out .= $href ? '<a href="'.htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'" target="_blank" rel="noopener noreferrer">'.$inner.'</a>' : $inner;
                continue;
            }
            $out .= '<'.$tag.'>'.$inner.'</'.$tag.'>';
        }
        return $out;
    }

    public static function plain(string $safeHtml): string
    {
        $html = preg_replace('~<(?:br|hr)>|</(?:p|div|h[234]|li|tr|blockquote)>~i', "\n", $safeHtml);
        return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
}
