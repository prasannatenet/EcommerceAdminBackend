<?php

namespace App\Support;

use DOMDocument;
use DOMNode;

class ProductDescriptionHtml
{
    public static function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8"?><div id="description-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('description-root');
        if (! $root) {
            return '';
        }

        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= self::cleanNode($child);
        }

        return trim($result);
    }

    private static function cleanNode(DOMNode $node): string
    {
        if ($node->nodeType === XML_TEXT_NODE) {
            return htmlspecialchars($node->nodeValue ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        if ($node->nodeType !== XML_ELEMENT_NODE) {
            return '';
        }

        $tag = strtolower($node->nodeName);
        if (in_array($tag, ['script', 'style', 'iframe', 'svg', 'object', 'form'], true)) {
            return '';
        }
        $children = '';
        foreach ($node->childNodes as $child) {
            $children .= self::cleanNode($child);
        }
        if ($tag === 'br') {
            return '<br>';
        }
        if ($tag === 'font') {
            $sizes = ['1' => 10, '2' => 12, '3' => 14, '4' => 16, '5' => 20, '6' => 24, '7' => 30];
            $size = $sizes[$node->attributes?->getNamedItem('size')?->nodeValue ?? ''] ?? null;

            return $size ? '<span style="font-size: '.$size.'px">'.$children.'</span>' : $children;
        }
        if ($tag === 'span') {
            $style = $node->attributes?->getNamedItem('style')?->nodeValue ?? '';
            if (preg_match('/(?:^|;)\s*font-size:\s*(10|12|14|16|18|20|24|30|36)px\s*(?:;|$)/i', $style, $matches)) {
                return '<span style="font-size: '.$matches[1].'px">'.$children.'</span>';
            }

            return $children;
        }
        if ($tag === 'div') {
            $tag = 'p';
        }
        if (! in_array($tag, ['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'strong', 'b', 'em', 'i', 'u', 'ul', 'ol', 'li', 'blockquote'], true)) {
            return $children;
        }

        return '<'.$tag.'>'.$children.'</'.$tag.'>';
    }
}
