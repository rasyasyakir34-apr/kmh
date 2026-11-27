<?php

/**
 * Helper Keamanan Konten — anti-XSS & anti-spam "judol" (judi online).
 *
 * Dipakai untuk membersihkan HTML yang berasal dari database (konten artikel,
 * prestasi, dsb) SEBELUM ditampilkan. Ini adalah lapisan pertahanan terakhir:
 * walaupun penyerang berhasil menulis ke DB (mis. lewat admin yang dibajak,
 * SQL injection, atau webshell lama), script/iframe/link judi tidak akan
 * ikut tereksekusi atau terindeks Google.
 *
 * Fungsi utama:
 *   sanitize_html()          -> bersihkan HTML (allowlist tag + atribut)
 *   sanitize_plain()         -> ambil teks polos (buang semua tag)
 *   filter_outbound_links()  -> beri rel="nofollow ugc" & buang link judol
 *   looks_like_gambling()    -> deteksi kata kunci judi online
 */

if (! function_exists('sanitize_html')) {
    /**
     * Bersihkan HTML dari tag/atribut berbahaya.
     *
     * @param string|null $html
     * @param array       $options allow_iframe|nofollow_external|strip_gambling
     */
    function sanitize_html(?string $html, array $options = []): string
    {
        $html = (string) $html;
        if ($html === '') {
            return '';
        }

        $options = array_merge([
            'allow_iframe'      => true,   // iframe hanya dari domain video tepercaya
            'nofollow_external' => true,   // semua link keluar diberi rel nofollow ugc
            'strip_gambling'    => true,   // buang <a> yang beraroma judi online
        ], $options);

        // 1) Buang komentar HTML (sering dipakai menyembunyikan link judol).
        $html = (string) preg_replace('/<!--.*?-->/s', '', $html);

        // 2) Sanitasi berbasis DOM (akurat) atau fallback regex.
        if (class_exists(\DOMDocument::class)) {
            $html = _sanitize_html_dom($html, $options);
        } else {
            $html = _sanitize_html_regex($html, $options);
        }

        // 3) Tangani link keluar & link judol.
        $html = filter_outbound_links($html, $options);

        return trim($html);
    }
}

if (! function_exists('sanitize_plain')) {
    /** Ambil teks polos (buang seluruh tag & decode entitas). */
    function sanitize_plain(?string $html, int $limit = 0): string
    {
        $text = strip_tags((string) $html);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));
        if ($limit > 0) {
            $text = mb_substr($text, 0, $limit);
        }
        return $text;
    }
}

if (! function_exists('safe_json')) {
    /**
     * json_encode yang aman disisipkan ke dalam <script> (JSON-LD / chart).
     * Mencegah payload "</script>" memutus blok script.
     */
    function safe_json($data): string
    {
        return (string) json_encode(
            $data,
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }
}

if (! function_exists('_sanitize_html_dom')) {
    /**
     * Sanitasi HTML dengan DOMDocument + allowlist.
     * Internal — jangan dipanggil langsung.
     */
    function _sanitize_html_dom(string $html, array $options): string
    {
        $allowedTags = [
            'p', 'br', 'span', 'div', 'b', 'strong', 'i', 'em', 'u', 's', 'strike',
            'del', 'ins', 'sub', 'sup', 'small', 'mark', 'blockquote', 'q', 'cite',
            'ul', 'ol', 'li', 'dl', 'dt', 'dd',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'a', 'img', 'figure', 'figcaption', 'picture', 'source',
            'table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th', 'caption',
            'colgroup', 'col', 'hr', 'pre', 'code', 'time', 'abbr', 'section',
            'article', 'header', 'footer', 'nav', 'aside', 'main', 'details',
            'summary', 'iframe',
        ];

        // Atribut yang diizinkan per tag ('*' = semua tag).
        $allowedAttrs = [
            '*'       => ['title', 'lang', 'dir'],
            'a'       => ['href', 'target', 'rel'],
            'img'     => ['src', 'alt', 'width', 'height', 'loading', 'decoding'],
            'source'  => ['srcset', 'type', 'media', 'sizes'],
            'iframe'  => ['src', 'width', 'height', 'allow', 'allowfullscreen', 'frameborder', 'title', 'loading'],
            'td'      => ['colspan', 'rowspan', 'headers'],
            'th'      => ['colspan', 'rowspan', 'scope', 'headers'],
            'col'     => ['span'],
            'colgroup'=> ['span'],
            'ol'      => ['start', 'type', 'reversed'],
            'time'    => ['datetime'],
            'blockquote' => ['cite'],
            'q'       => ['cite'],
        ];

        $doc = new \DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);

        $wrapped = '<?xml encoding="UTF-8"><div data-root="1">' . $html . '</div>';
        $ok      = $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        if ($ok === false) {
            return _sanitize_html_regex($html, $options);
        }

        $root = null;
        foreach ($doc->getElementsByTagName('div') as $div) {
            if ($div instanceof \DOMElement && $div->getAttribute('data-root') === '1') {
                $root = $div;
                break;
            }
        }
        if ($root === null) {
            return _sanitize_html_regex($html, $options);
        }

        _sanitize_dom_children($root, $allowedTags, $allowedAttrs, $options);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        // Bersihkan sisa deklarasi encoding XML.
        $out = (string) preg_replace('/<\?xml[^>]*\?>/i', '', $out);

        return $out;
    }
}

if (! function_exists('_sanitize_dom_children')) {
    /** Rekursif: bersihkan anak-anak node. Internal. */
    function _sanitize_dom_children(\DOMNode $node, array $allowedTags, array $allowedAttrs, array $options): void
    {
        // Tag berbahaya yang isinya harus dibuang total (bukan sekadar di-unwrap).
        $dropTags = [
            'script', 'style', 'object', 'embed', 'applet', 'form', 'input',
            'textarea', 'select', 'option', 'button', 'link', 'meta', 'base',
            'svg', 'math', 'template', 'noscript', 'frame', 'frameset', 'audio',
            'video', 'canvas',
        ];

        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);
                continue;
            }
            if ($child->nodeType !== XML_ELEMENT_NODE) {
                continue; // teks biasa dibiarkan
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, $dropTags, true)) {
                $node->removeChild($child);
                continue;
            }

            if (! in_array($tag, $allowedTags, true)) {
                // Tag tidak dikenal: bersihkan isinya dulu, lalu buang elemennya
                // (pertahankan anak-anak) agar tidak ada tag berbahaya yang lolos.
                _sanitize_dom_children($child, $allowedTags, $allowedAttrs, $options);
                _unwrap_node($child);
                continue;
            }

            if ($tag === 'iframe' && ! _sanitize_iframe_allowed($child->getAttribute('src'), $options)) {
                $node->removeChild($child);
                continue;
            }

            _sanitize_dom_attributes($child, $allowedAttrs);
            _sanitize_dom_children($child, $allowedTags, $allowedAttrs, $options);
        }
    }
}

if (! function_exists('_sanitize_dom_attributes')) {
    /** Bersihkan atribut elemen sesuai allowlist. Internal. */
    function _sanitize_dom_attributes(\DOMElement $el, array $allowedAttrs): void
    {
        $tag   = strtolower($el->nodeName);
        $keep  = array_merge($allowedAttrs['*'] ?? [], $allowedAttrs[$tag] ?? []);

        $names = [];
        foreach ($el->attributes as $attr) {
            $names[] = $attr->nodeName;
        }

        foreach ($names as $name) {
            $lower = strtolower($name);

            // Buang event handler (onclick, onerror, ...), style, dan srcdoc.
            if (str_starts_with($lower, 'on') || $lower === 'style' || $lower === 'srcdoc') {
                $el->removeAttribute($name);
                continue;
            }

            if (! in_array($lower, $keep, true)) {
                $el->removeAttribute($name);
                continue;
            }

            if (in_array($lower, ['href', 'src', 'srcset', 'cite', 'action'], true)) {
                if (! _sanitize_url_allowed($el->getAttribute($name), $lower)) {
                    $el->removeAttribute($name);
                }
            }
        }
    }
}

if (! function_exists('_sanitize_url_allowed')) {
    /** Cek apakah URL aman (blokir javascript:, vbscript:, data: berbahaya). Internal. */
    function _sanitize_url_allowed(string $url, string $attr): bool
    {
        $decoded = html_entity_decode(trim($url), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Normalisasi untuk deteksi skema (buang spasi/karakter kontrol tersembunyi).
        $probe = (string) preg_replace('/[\x00-\x20\x{00A0}\x{200B}]+/u', '', $decoded);

        if (preg_match('/^(javascript|vbscript|livescript|mocha):/i', $probe)) {
            return false;
        }
        if (preg_match('/^data:/i', $probe)) {
            // Hanya izinkan data:image/* untuk atribut gambar.
            return in_array($attr, ['src', 'srcset'], true)
                && (bool) preg_match('#^data:image/#i', $probe);
        }
        if (preg_match('/^file:/i', $probe)) {
            return false;
        }

        return true;
    }
}

if (! function_exists('_sanitize_iframe_allowed')) {
    /** Iframe hanya boleh dari daftar domain video tepercaya. Internal. */
    function _sanitize_iframe_allowed(string $src, array $options): bool
    {
        if (empty($options['allow_iframe'])) {
            return false;
        }

        $host = parse_url($src, PHP_URL_HOST);
        if (! $host) {
            return false;
        }

        $host = strtolower($host);
        $allow = [
            'www.youtube.com', 'youtube.com', 'm.youtube.com',
            'www.youtube-nocookie.com', 'youtube-nocookie.com',
            'player.vimeo.com', 'vimeo.com', 'www.dailymotion.com', 'dailymotion.com',
        ];

        return in_array($host, $allow, true);
    }
}

if (! function_exists('_unwrap_node')) {
    /** Ganti elemen dengan anak-anaknya (pertahankan isi). Internal. */
    function _unwrap_node(\DOMNode $node): void
    {
        if ($node->parentNode === null) {
            return;
        }
        while ($node->firstChild) {
            $node->parentNode->insertBefore($node->firstChild, $node);
        }
        $node->parentNode->removeChild($node);
    }
}

if (! function_exists('_sanitize_html_regex')) {
    /** Fallback sanitizer bila ekstensi DOM tidak tersedia. Internal. */
    function _sanitize_html_regex(string $html, array $options): string
    {
        $allow = '<p><br><span><div><b><strong><i><em><u><s><strike><del><ins>'
               . '<sub><sup><small><mark><blockquote><ul><ol><li><dl><dt><dd>'
               . '<h1><h2><h3><h4><h5><h6><a><img><figure><figcaption>'
               . '<table><thead><tbody><tfoot><tr><td><th><caption><colgroup><col>'
               . '<hr><pre><code><time><abbr>';

        $html = strip_tags($html, $allow);

        // Buang event handler & style.
        $html = (string) preg_replace('/\son\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = (string) preg_replace('/\sstyle\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        // Buang URL berbahaya pada href/src.
        $html = (string) preg_replace_callback(
            '/\s(href|src)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i',
            static function (array $m): string {
                $attr = strtolower($m[1]);
                $url  = $m[2] !== '' ? $m[2] : ($m[3] !== '' ? $m[3] : ($m[4] ?? ''));
                return _sanitize_url_allowed($url, $attr) ? $m[0] : ' ' . $m[1] . '="#"';
            },
            $html
        );

        return $html;
    }
}

if (! function_exists('filter_outbound_links')) {
    /**
     * Beri rel="nofollow ugc noopener noreferrer" pada link keluar, dan
     * buang anchor yang beraroma judi online (degrade jadi teks biasa).
     */
    function filter_outbound_links(string $html, array $options = []): string
    {
        if (stripos($html, '<a') === false) {
            return $html;
        }

        $nofollow = ! empty($options['nofollow_external']);
        $antiJudi = ! empty($options['strip_gambling']);

        return (string) preg_replace_callback('#<a\b[^>]*>.*?</a>#is', static function (array $m) use ($nofollow, $antiJudi): string {
            $anchor = $m[0];

            $href = '';
            if (preg_match('/\bhref\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', $anchor, $h)) {
                $href = $h[1] !== '' ? $h[1] : ($h[2] !== '' ? $h[2] : ($h[3] ?? ''));
            }

            $text = trim(strip_tags($anchor));

            if ($antiJudi && looks_like_gambling($href . ' ' . $text, $href)) {
                return $text; // hilangkan link, sisakan teksnya
            }

            if ($nofollow && _is_external_url($href)) {
                if (preg_match('/\brel\s*=\s*"[^"]*"/i', $anchor)) {
                    $anchor = (string) preg_replace('/\brel\s*=\s*"[^"]*"/i', 'rel="nofollow ugc noopener noreferrer"', $anchor, 1);
                } elseif (preg_match('/\brel\s*=\s*\'[^\']*\'/i', $anchor)) {
                    $anchor = (string) preg_replace('/\brel\s*=\s*\'[^\']*\'/i', 'rel="nofollow ugc noopener noreferrer"', $anchor, 1);
                } else {
                    $anchor = (string) preg_replace('/<a\b/i', '<a rel="nofollow ugc noopener noreferrer"', $anchor, 1);
                }
            }

            return $anchor;
        }, $html);
    }
}

if (! function_exists('gambling_matches')) {
    /** Kembalikan daftar kata kunci judi yang ditemukan pada sebuah teks. */
    function gambling_matches(string $text): array
    {
        $text = strtolower($text);

        $words = [
            'judol', 'judi', 'gacor', 'maxwin', 'togel', 'toto', 'bandar',
            'sbobet', 'slot', 'casino', 'kasino', 'jackpot', 'taruhan',
            'rtp', 'bocoran', 'prediksi', 'pragmatic', 'pgsoft', 'habanero',
            'joker123', 'situs slot',
        ];

        $hits = [];
        foreach ($words as $word) {
            if (preg_match('/(?<![\p{L}\p{N}])' . preg_quote($word, '/') . '(?![\p{L}\p{N}])/u', $text)) {
                $hits[] = $word;
            }
        }

        return $hits;
    }
}

if (! function_exists('looks_like_gambling')) {
    /**
     * Deteksi konten judi online.
     * @param string      $haystack teks (href + teks anchor)
     * @param string|null $href     URL anchor (untuk menaikkan skor bila eksternal)
     */
    function looks_like_gambling(string $haystack, ?string $href = null): bool
    {
        $hits = gambling_matches($haystack);

        if (count($hits) >= 2) {
            return true;
        }

        // Satu kata kunci saja dianggap judol bila mengarah ke domain luar.
        return count($hits) === 1 && $href !== null && _is_external_url($href);
    }
}

if (! function_exists('_is_external_url')) {
    /** Apakah URL menunjuk ke domain lain (bukan situs ini). Internal. */
    function _is_external_url(string $url): bool
    {
        $url = trim($url);
        if ($url === '' || $url[0] === '#') {
            return false;
        }
        if (preg_match('#^(mailto:|tel:|javascript:|data:)#i', $url)) {
            return false;
        }
        if ($url[0] === '/' || str_starts_with($url, './') || str_starts_with($url, '../')) {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if (! $host) {
            return false; // URL relatif tanpa host
        }

        // Pakai baseURL dari config (tidak bergantung pada helper url).
        $baseHost = parse_url((string) config('App')->baseURL, PHP_URL_HOST);

        return $baseHost ? (strcasecmp($host, $baseHost) !== 0) : true;
    }
}
