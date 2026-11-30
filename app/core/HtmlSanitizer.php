<?php

declare(strict_types=1);

/** Bộ lọc HTML tối thiểu cho nội dung WYSIWYG do quản trị viên nhập. */
class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'u',
        'ul', 'ol', 'li', 'blockquote', 'a',
    ];

    public static function sanitize(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        if (!class_exists('DOMDocument')) {
            $safe = strip_tags($html, '<p><br><h2><h3><h4><strong><b><em><i><u><ul><ol><li><blockquote><a>');
            $safe = preg_replace('/<(p|br|h[234]|strong|b|em|i|u|ul|ol|li|blockquote|a)\b[^>]*>/i', '<$1>', $safe) ?? '';
            return $safe;
        }

        $previous = libxml_use_internal_errors(true);
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            '<!doctype html><html><head><meta charset="UTF-8"></head><body><div id="c5r4-root">' . $html . '</div></body></html>',
            LIBXML_NONET
        );
        $xpath = new DOMXPath($document);
        $root = $xpath->query('//*[@id="c5r4-root"]')->item(0);
        if (!$root) {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
            return '';
        }

        self::cleanChildren($root);
        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        return $result;
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        for ($node = $parent->firstChild; $node !== null;) {
            $next = $node->nextSibling;
            if ($node instanceof DOMElement) {
                $tag = strtolower($node->tagName);
                if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                    while ($node->firstChild) {
                        $node->parentNode->insertBefore($node->firstChild, $node);
                    }
                    $node->parentNode->removeChild($node);
                } else {
                    $safeHref = null;
                    if ($tag === 'a' && $node->hasAttribute('href')) {
                        $href = trim($node->getAttribute('href'));
                        if (preg_match('/^(https?:\/\/|\/|#)/i', $href)) {
                            $safeHref = $href;
                        }
                    }

                    while ($node->attributes->length > 0) {
                        $node->removeAttributeNode($node->attributes->item(0));
                    }
                    if ($tag === 'a') {
                        if ($safeHref !== null) {
                            $node->setAttribute('href', $safeHref);
                        }
                        $node->setAttribute('rel', 'nofollow noopener noreferrer');
                    }
                    self::cleanChildren($node);
                }
            } elseif (!($node instanceof DOMText)) {
                $node->parentNode->removeChild($node);
            }
            $node = $next;
        }
    }
}
