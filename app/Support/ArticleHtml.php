<?php

namespace App\Support;

/** Render TinyMCE content from a small vocabulary, never copying arbitrary attributes. */
final class ArticleHtml
{
    private const TAGS = ['p','br','hr','strong','b','em','i','u','s','blockquote','pre','code',
        'h2','h3','h4','h5','h6','ul','ol','li','a','img','figure','figcaption',
        'table','thead','tbody','tfoot','tr','th','td'];

    public static function render(string $html): string
    {
        if (strip_tags($html) === $html) {
            return nl2br(e($html));
        }
        $document = new \DOMDocument();
        $document->loadHTML('<meta charset="utf-8"><body>'.$html.'</body>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        return self::children($document);
    }

    private static function children(\DOMNode $node): string
    {
        $output = '';
        foreach ($node->childNodes as $child) {
            if ($child instanceof \DOMText) {
                $output .= e($child->nodeValue);
                continue;
            }
            if (!$child instanceof \DOMElement) continue;
            $tag = strtolower($child->tagName);
            if (in_array($tag, ['script','style','iframe','object','svg','math','template'], true)) continue;
            if (!in_array($tag, self::TAGS, true)) {
                $output .= self::children($child);
                continue;
            }
            $attributes = '';
            if ($tag === 'a' || $tag === 'img') {
                $key = $tag === 'a' ? 'href' : 'src';
                $url = trim($child->getAttribute($key));
                $embeddedImage = $tag === 'img' && preg_match('~^data:image/(?:png|jpeg|webp|gif);base64,[a-z0-9+/]+=*$~iD', $url);
                if ($embeddedImage || preg_match('~^(?:https?://|/(?!/)|#)~i', $url)) {
                    $attributes = ' '.$key.'="'.e($url).'"';
                } elseif ($tag === 'img') {
                    continue;
                }
                if ($tag === 'img') $attributes .= ' loading="lazy" alt="'.e($child->getAttribute('alt')).'"';
            }
            $output .= '<'.$tag.$attributes.'>';
            if (!in_array($tag, ['img','br','hr'], true)) {
                $output .= self::children($child).'</'.$tag.'>';
            }
        }
        return $output;
    }
}
