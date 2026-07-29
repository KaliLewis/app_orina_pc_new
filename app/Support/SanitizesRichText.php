<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class SanitizesRichText
{
    private const ALLOWED_TAGS = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li', 'blockquote', 'a', 'h2', 'h3', 'img'];

    public function sanitize(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $document->getElementsByTagName('div')->item(0);
        $this->cleanChildren($root);

        $clean = '';
        foreach ($root?->childNodes ?? [] as $child) {
            $clean .= $document->saveHTML($child);
        }

        return trim($clean);
    }

    private function cleanChildren(?DOMNode $parent): void
    {
        if (! $parent) {
            return;
        }

        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof DOMElement) {
                $tag = strtolower($node->tagName);

                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    $node->replaceWith($node->ownerDocument->createTextNode($node->textContent));

                    continue;
                }

                foreach (iterator_to_array($node->attributes) as $attribute) {
                    $allowedAttribute = ($tag === 'a' && $attribute->name === 'href')
                        || ($tag === 'img' && in_array($attribute->name, ['src', 'alt'], true));

                    if (! $allowedAttribute) {
                        $node->removeAttribute($attribute->name);
                    }
                }

                if ($tag === 'a' && ! preg_match('/^https?:\/\//i', $node->getAttribute('href'))) {
                    $node->removeAttribute('href');
                }

                if ($tag === 'img') {
                    $source = $node->getAttribute('src');
                    $path = (string) parse_url($source, PHP_URL_PATH);
                    $sourceHost = parse_url($source, PHP_URL_HOST);
                    $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);

                    if (! str_starts_with($path, '/storage/editor-images/')
                        && ! str_starts_with($path, '/images/')
                        || ($sourceHost && (! $appHost || ! hash_equals(strtolower($appHost), strtolower($sourceHost))))) {
                        $node->remove();

                        continue;
                    }

                    $node->setAttribute('src', $path);
                    $node->setAttribute('alt', mb_substr($node->getAttribute('alt'), 0, 180));
                }
            }

            $this->cleanChildren($node);
        }
    }
}
