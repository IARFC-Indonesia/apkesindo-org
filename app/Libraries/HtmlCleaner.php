<?php

namespace App\Libraries;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\Visitor\AttributeSanitizer\AttributeSanitizerInterface;

/**
 * Membersihkan HTML dari CKEditor: hanya elemen hasil editor yang dipertahankan.
 */
class HtmlCleaner
{
    private const MAX_LENGTH = 2_000_000;

    private HtmlSanitizer $sanitizer;

    public function __construct()
    {
        $config = (new HtmlSanitizerConfig())
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowMediaSchemes(['http', 'https'])
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->withMaxInputLength(self::MAX_LENGTH)
            ->withAttributeSanitizer($this->styleSanitizer());

        foreach (['p', 'h2', 'h3', 'h4', 'strong', 'em', 'b', 'i', 'u', 's', 'sub', 'sup', 'code', 'br', 'hr', 'blockquote', 'ul', 'li', 'span', 'thead', 'tbody', 'tfoot', 'tr', 'figcaption'] as $element) {
            $config = $config->allowElement($element, ['class', 'style']);
        }

        $config = $config
            ->allowElement('ol', ['class', 'style', 'start', 'reversed'])
            ->allowElement('figure', ['class', 'style'])
            ->allowElement('table', ['class', 'style'])
            ->allowElement('colgroup')
            ->allowElement('col', ['style'])
            ->allowElement('th', ['class', 'style', 'colspan', 'rowspan', 'scope'])
            ->allowElement('td', ['class', 'style', 'colspan', 'rowspan'])
            ->allowElement('img', ['class', 'style', 'src', 'alt', 'width', 'height'])
            ->allowElement('a', ['href', 'target'])
            ->allowElement('oembed', ['url'])
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->forceAttribute('img', 'loading', 'lazy');

        $this->sanitizer = new HtmlSanitizer($config);
    }

    public function clean(string $html): string
    {
        return trim($this->sanitizer->sanitize($html));
    }

    /**
     * Ringkasan teks polos untuk daftar blog dan meta description.
     */
    public function excerpt(string $html, int $length = 180): string
    {
        $text = html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return mb_strimwidth(trim(preg_replace('/\s+/u', ' ', $text)), 0, $length, '…');
    }

    /**
     * Dari atribut style hanya ukuran dan perataan buatan editor yang diizinkan.
     */
    private function styleSanitizer(): AttributeSanitizerInterface
    {
        return new class () implements AttributeSanitizerInterface {
            public function getSupportedElements(): ?array
            {
                return null;
            }

            public function getSupportedAttributes(): ?array
            {
                return ['style'];
            }

            public function sanitizeAttribute(string $element, string $attribute, string $value, HtmlSanitizerConfig $config): ?string
            {
                $safe = [];

                foreach (explode(';', $value) as $rule) {
                    if (preg_match('/^\s*(?:(?:width|height):\s*[\d.]+(?:%|px|em)|aspect-ratio:\s*[\d.]+\s*\/\s*[\d.]+|text-align:\s*(?:left|right|center|justify)|list-style-type:\s*[a-z-]+)\s*$/i', $rule) === 1) {
                        $safe[] = trim($rule);
                    }
                }

                return $safe === [] ? null : implode(';', $safe);
            }
        };
    }
}
