<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HahahaHtml
{
    private const TAGS = ['p', 'div', 'span', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li', 'blockquote', 'h1', 'h2', 'h3', 'a', 'img', 'video', 'iframe'];

    private static function onlineUrl(string $url): bool
    {
        $url = trim($url);
        if (preg_match('/[\x00-\x20\x7f]/', $url)) return false;
        $parts = parse_url($url);
        if (! is_array($parts) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) return false;
        $host = strtolower(trim($parts['host'], '[]'));
        if ($host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local') || ! str_contains($host, '.') && ! str_contains($host, ':')) return false;
        if (filter_var($host, FILTER_VALIDATE_IP)) return (bool) filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        return (bool) preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/i', $host);
    }

    private static function embedUrl(string $url): bool
    {
        if (! self::onlineUrl($url)) return false;
        $parts = parse_url($url);
        if (strtolower($parts['scheme']) !== 'https' || isset($parts['port'])) return false;
        $host = strtolower($parts['host']);
        $path = $parts['path'] ?? '';
        return ($host === 'www.youtube-nocookie.com' && (bool) preg_match('~^/embed/[a-zA-Z0-9_-]{11}$~', $path))
            || ($host === 'player.vimeo.com' && (bool) preg_match('~^/video/[0-9]+$~', $path));
    }

    public static function sanitize(string $html): string
    {
        $source = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        try {
            $source->loadHTML('<?xml encoding="UTF-8"><!DOCTYPE html><html><body><div id="root">'.$html.'</div></body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        } finally { libxml_clear_errors(); libxml_use_internal_errors($previous); }
        $target = new DOMDocument('1.0', 'UTF-8');
        $root = $target->createElement('div');
        $target->appendChild($root);
        $inputRoot = $source->getElementById('root');
        if (! $inputRoot) return '';
        foreach ($inputRoot->childNodes as $child) self::copy($child, $root, $target);
        $result = '';
        foreach ($root->childNodes as $child) $result .= $target->saveHTML($child);
        return $result;
    }

    private static function copy(DOMNode $node, DOMNode $parent, DOMDocument $target): void
    {
        if ($node->nodeType === XML_TEXT_NODE) { $parent->appendChild($target->createTextNode($node->nodeValue)); return; }
        if (! $node instanceof DOMElement) return;
        $tag = strtolower($node->tagName);
        if (in_array($tag, ['script', 'style', 'object', 'embed', 'svg', 'math', 'template', 'form'], true)) return;
        if (! in_array($tag, self::TAGS, true)) {
            foreach ($node->childNodes as $child) self::copy($child, $parent, $target);
            return;
        }
        if (in_array($tag, ['img', 'video', 'iframe'], true)) {
            $src = $node->getAttribute('src');
            if (! ($tag === 'iframe' ? self::embedUrl($src) : self::onlineUrl($src))) return;
        }
        $element = $target->createElement($tag);
        if ($tag === 'div') {
            $layout = $node->getAttribute('data-layout');
            if (in_array($layout, ['full', 'halves', 'thirds', 'rows', 'quarters'], true)) $element->setAttribute('data-layout', $layout);
            if ($node->getAttribute('data-region') === '1') $element->setAttribute('data-region', '1');
        }
        if ($tag === 'span') {
            $size = $node->getAttribute('data-font-size');
            $styles = [];
            if (preg_match('/^(?:1[2-9]|[2-8][0-9]|9[0-6])$/', $size)) {
                $element->setAttribute('data-font-size', $size);
                $styles[] = 'font-size: '.$size.'px';
            }
            $font = $node->getAttribute('data-font-family');
            $fonts = config('hahaha-fonts');
            if (isset($fonts[$font])) { $element->setAttribute('data-font-family', $font); $styles[] = 'font-family: '.$fonts[$font]['family']; }
            if ($styles) $element->setAttribute('style', implode('; ', $styles).';');
        }
        if (in_array($tag, ['ul', 'ol'], true)) {
            $listStyle = $node->getAttribute('data-list-style');
            $allowed = $tag === 'ul' ? ['disc', 'circle', 'square'] : ['decimal', 'lower-alpha', 'upper-alpha', 'lower-roman', 'upper-roman'];
            if (in_array($listStyle, $allowed, true)) $element->setAttribute('data-list-style', $listStyle);
        }
        if ($tag === 'a' && self::onlineUrl($node->getAttribute('href'))) {
            $element->setAttribute('href', $node->getAttribute('href'));
            $element->setAttribute('target', '_blank');
            $element->setAttribute('rel', 'noopener noreferrer');
        }
        if (in_array($tag, ['img', 'video', 'iframe'], true)) $element->setAttribute('src', $src);
        if (in_array($tag, ['img', 'video', 'iframe'], true)) {
            $width = $node->getAttribute('data-width');
            if (preg_match('/^(?:[1-9]|[1-9][0-9]|100)$/', $width)) {
                $element->setAttribute('data-width', $width);
                $element->setAttribute('style', 'width: '.$width.'%;');
            }
        }
        if ($tag === 'img') $element->setAttribute('alt', mb_substr($node->getAttribute('alt'), 0, 300));
        if ($tag === 'video') { $element->setAttribute('controls', 'controls'); $element->setAttribute('preload', 'metadata'); }
        if ($tag === 'iframe') { $element->setAttribute('title', '線上影片'); $element->setAttribute('sandbox', 'allow-scripts allow-same-origin allow-presentation'); $element->setAttribute('allow', 'fullscreen; picture-in-picture'); $element->setAttribute('allowfullscreen', 'allowfullscreen'); $element->setAttribute('loading', 'lazy'); $element->setAttribute('referrerpolicy', 'strict-origin-when-cross-origin'); }
        $parent->appendChild($element);
        if (! in_array($tag, ['img', 'video', 'iframe', 'br'], true)) foreach ($node->childNodes as $child) self::copy($child, $element, $target);
    }
}
