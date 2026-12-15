<?php

declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Str;

class BlogRepository
{
    private static ?array $cachedPublished = null;

    private const MONTHS_ID = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr',
        '05' => 'Mei', '06' => 'Jun', '07' => 'Jul', '08' => 'Agu',
        '09' => 'Sep', '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
    ];

    /**
     * Fetch published blog articles from Supabase dw_blog_posts with safe fallback to config/dunia_blog.php.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function allPublished(bool $forceRefresh = false): array
    {
        if (!$forceRefresh && self::$cachedPublished !== null) {
            return self::$cachedPublished;
        }

        $remote = self::fetchFromSupabase();
        if (is_array($remote) && count($remote) > 0) {
            self::$cachedPublished = array_values(array_map([self::class, 'normalizeRow'], $remote));
            return self::$cachedPublished;
        }

        $local = config('dunia.blog', []);
        self::$cachedPublished = array_values(array_map([self::class, 'normalizeLocal'], $local));
        return self::$cachedPublished;
    }

    public static function findBySlug(string $slug): ?array
    {
        foreach (self::allPublished() as $post) {
            if (($post['slug'] ?? '') === $slug) {
                return $post;
            }
        }
        return null;
    }

    /**
     * Query published articles cleanly via Supabase PostgREST. Returns null on network/env failure.
     *
     * @return array<int, array<string, mixed>>|null
     */
    private static function fetchFromSupabase(): ?array
    {
        $url = rtrim((string) (getenv('SUPABASE_URL') ?: config('dunia.supabase.url', '')), '/');
        $key = (string) (getenv('SUPABASE_ANON_KEY') ?: config('dunia.supabase.anon_key', ''));
        if ($url === '' || $key === '') {
            return null;
        }

        $endpoint = $url . '/rest/v1/dw_blog_posts'
            . '?select=id,slug,title,category,excerpt,cover_url,cover_alt,reading_time,key_takeaways,content_html,faqs,status,published_at,updated_at,author,photo_credit,cta'
            . '&status=eq.published'
            . '&order=published_at.desc,updated_at.desc';

        $body = false;
        if (function_exists('curl_init')) {
            $ch = curl_init($endpoint);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_CONNECTTIMEOUT => 4,
                CURLOPT_HTTPHEADER => [
                    'apikey: ' . $key,
                    'Authorization: Bearer ' . $key,
                    'Accept: application/json',
                ],
            ]);
            $res = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($res !== false && $code === 200) {
                $body = $res;
            }
        } else {
            $ctx = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'timeout' => 8,
                    'header' => "apikey: {$key}\r\nAuthorization: Bearer {$key}\r\nAccept: application/json\r\n",
                ],
            ]);
            $res = @file_get_contents($endpoint, false, $ctx);
            if ($res !== false) {
                $body = $res;
            }
        }

        if (!is_string($body) || $body === '') {
            return null;
        }

        $decoded = json_decode($body, true);
        return is_array($decoded) ? $decoded : null;
    }

    /**
     * Normalize a Supabase dw_blog_posts row to the Blade template schema.
     *
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private static function normalizeRow(array $row): array
    {
        $title = (string) ($row['title'] ?? 'Tanpa Judul');
        $slug = (string) ($row['slug'] ?? '');
        if ($slug === '') {
            $slug = Str::slug($title);
        }
        $date = substr((string) ($row['published_at'] ?? date('Y-m-d')), 0, 10);
        $updated = (string) ($row['updated_at'] ?? $date);
        $img = trim((string) ($row['cover_url'] ?? ''));
        if ($img === '') {
            $img = 'images/blog/website-klinik-kuliner-dan-jasa-lokal-fitur-inti-yang-dicari-calon-pelanggan.webp';
        } elseif (!self::isExternalUrl($img)) {
            $img = ltrim($img, '/');
        }

        $rawHtml = (string) ($row['content_html'] ?? '');
        $preparedHtml = self::prepareContentHtml($rawHtml);
        $faqList = is_array($row['faqs'] ?? null) ? $row['faqs'] : [];
        $takeaways = is_array($row['key_takeaways'] ?? null) ? $row['key_takeaways'] : [];
        $readTime = trim((string) ($row['reading_time'] ?? ''));
        if ($readTime === '') {
            $wc = self::countWordsFromStrings(array_merge([$title], $takeaways, [strip_tags($preparedHtml)]));
            $mins = max(1, (int) ceil($wc / 180));
            $readTime = $mins . ' menit baca';
        }

        return [
            'id' => $row['id'] ?? null,
            'slug' => $slug,
            'title' => $title,
            'cat' => (string) ($row['category'] ?? 'Website UMKM'),
            'date' => $date,
            'date_label' => self::formatDateId($date),
            'updated_at' => substr($updated, 0, 10),
            'author' => trim((string) ($row['author'] ?? '')) ?: 'Tim Dunia Website',
            'read_time' => $readTime,
            'img' => $img,
            'photo_credit' => (string) ($row['photo_credit'] ?? ''),
            'alt' => trim((string) ($row['cover_alt'] ?? '')) ?: $title,
            'text' => (string) ($row['excerpt'] ?? ''),
            'takeaways' => array_values(array_filter(array_map('strval', $takeaways), fn ($t) => trim($t) !== '')),
            'content_html' => $preparedHtml,
            'toc' => self::extractToc($preparedHtml, count($faqList) > 0),
            'faq' => array_values(array_filter($faqList, fn ($f) => is_array($f) && !empty($f['q']) && !empty($f['a']))),
            'cta' => is_array($row['cta'] ?? null) ? $row['cta'] : [],
        ];
    }

    /**
     * Normalize a fallback local array entry from config/dunia_blog.php.
     *
     * @param array<string, mixed> $post
     * @return array<string, mixed>
     */
    private static function normalizeLocal(array $post): array
    {
        $title = (string) ($post['title'] ?? 'Tanpa Judul');
        $slug = (string) ($post['slug'] ?? Str::slug($title));
        $preparedHtml = self::sectionsToHtml($post);
        $faqs = is_array($post['faq'] ?? null) ? $post['faq'] : [];
        $post['slug'] = $slug;
        $post['updated_at'] = $post['date'] ?? date('Y-m-d');
        $post['content_html'] = $preparedHtml;
        $post['toc'] = self::extractToc($preparedHtml, count($faqs) > 0);
        return $post;
    }

    /**
     * Convert structured lead + sections array (legacy config format) into semantic HTML matching article CSS classes.
     *
     * @param array<string, mixed> $post
     */
    public static function sectionsToHtml(array $post): string
    {
        if (!empty($post['content_html'])) {
            return self::prepareContentHtml((string) $post['content_html']);
        }

        $e = fn (string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $out = [];
        if (!empty($post['lead'])) {
            $out[] = '<p class="art-lead">' . $e((string) $post['lead']) . '</p>';
        }

        foreach ($post['sections'] ?? [] as $idx => $s) {
            $heading = (string) ($s['h'] ?? '');
            $secId = 'bab-' . ($idx + 1) . '-' . Str::slug($heading);
            $secHtml = '<section class="art-sec" id="' . $e($secId) . '">';
            if ($heading !== '') {
                $secHtml .= '<h2>' . $e($heading) . '</h2>';
            }
            if (!empty($s['p'])) {
                $secHtml .= '<p>' . $e((string) $s['p']) . '</p>';
            }
            if (!empty($s['p2'])) {
                $secHtml .= '<p>' . $e((string) $s['p2']) . '</p>';
            }

            foreach ($s['sub'] ?? [] as $sb) {
                $secHtml .= '<div class="art-sub">';
                if (!empty($sb['h3'])) {
                    $secHtml .= '<h3>' . $e((string) $sb['h3']) . '</h3>';
                }
                if (!empty($sb['p'])) {
                    $secHtml .= '<p>' . $e((string) $sb['p']) . '</p>';
                }
                if (!empty($sb['list'])) {
                    $secHtml .= '<ul class="art-list">';
                    foreach ($sb['list'] as $li) {
                        $secHtml .= '<li>' . $e((string) $li) . '</li>';
                    }
                    $secHtml .= '</ul>';
                }
                $secHtml .= '</div>';
            }

            if (!empty($s['table'])) {
                $tbl = $s['table'];
                $cap = (string) ($tbl['caption'] ?? $heading);
                $secHtml .= '<div class="art-table-wrap" role="region" aria-label="' . $e($cap) . '" tabindex="0">';
                $secHtml .= '<table class="art-table">';
                if (!empty($tbl['caption'])) {
                    $secHtml .= '<caption>' . $e((string) $tbl['caption']) . '</caption>';
                }
                if (!empty($tbl['headers'])) {
                    $secHtml .= '<thead><tr>';
                    foreach ($tbl['headers'] as $th) {
                        $secHtml .= '<th scope="col">' . $e((string) $th) . '</th>';
                    }
                    $secHtml .= '</tr></thead>';
                }
                if (!empty($tbl['rows'])) {
                    $secHtml .= '<tbody>';
                    foreach ($tbl['rows'] as $row) {
                        $secHtml .= '<tr>';
                        foreach ($row as $cIdx => $cell) {
                            if ($cIdx === 0) {
                                $secHtml .= '<th scope="row">' . $e((string) $cell) . '</th>';
                            } else {
                                $secHtml .= '<td>' . $e((string) $cell) . '</td>';
                            }
                        }
                        $secHtml .= '</tr>';
                    }
                    $secHtml .= '</tbody>';
                }
                $secHtml .= '</table></div>';
            }

            if (!empty($s['list'])) {
                $secHtml .= '<ul class="art-list">';
                foreach ($s['list'] as $li) {
                    $secHtml .= '<li>' . $e((string) $li) . '</li>';
                }
                $secHtml .= '</ul>';
            }

            if (!empty($s['case'])) {
                $case = $s['case'];
                $secHtml .= '<aside class="art-case" aria-label="' . $e((string) ($case['title'] ?? 'Studi Kasus')) . '">';
                $secHtml .= '<h3>' . $e((string) ($case['title'] ?? '')) . '</h3>';
                $secHtml .= '<p>' . $e((string) ($case['body'] ?? '')) . '</p>';
                $secHtml .= '</aside>';
            }

            if (!empty($s['link'])) {
                $lk = $s['link'];
                $path = '/' . ltrim((string) ($lk['path'] ?? '/'), '/');
                $secHtml .= '<p class="art-inline-link">'
                    . $e((string) ($lk['before'] ?? ''))
                    . '<a href="' . $e($path) . '">' . $e((string) ($lk['text'] ?? $path)) . '</a>'
                    . $e((string) ($lk['after'] ?? ''))
                    . '</p>';
            }

            $secHtml .= '</section>';
            $out[] = $secHtml;
        }

        return implode("\n", $out);
    }

    /**
     * Sanitize HTML strictly and guarantee stable id="bab-N-slug" on H2 elements for TOC linking.
     */
    public static function prepareContentHtml(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        $allowedTags = '<section><div><aside><h2><h3><h4><p><br><strong><b><em><i><u><ul><ol><li><a><blockquote><table><caption><thead><tbody><tr><th><td><hr>';
        $clean = strip_tags($html, $allowedTags);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $prev = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="__dw_root">' . $clean . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $xpath = new DOMXPath($dom);

        // Strip inline event handlers and unsafe href/src attributes
        foreach ($xpath->query('//*') as $node) {
            if ($node instanceof \DOMElement && $node->hasAttributes()) {
                $toRemove = [];
                foreach ($node->attributes as $attr) {
                    $name = strtolower($attr->nodeName);
                    $val = trim($attr->nodeValue);
                    if (str_starts_with($name, 'on') || $name === 'style') {
                        $toRemove[] = $attr->nodeName;
                    } elseif (($name === 'href' || $name === 'src') && preg_match('/^\s*(javascript|vbscript|data):/i', $val)) {
                        $toRemove[] = $attr->nodeName;
                    }
                }
                foreach ($toRemove as $attrName) {
                    $node->removeAttribute($attrName);
                }
            }
        }

        // Normalize <a> external links safely
        foreach ($xpath->query('//a') as $a) {
            if ($a instanceof \DOMElement) {
                $href = trim($a->getAttribute('href'));
                if ($href !== '' && preg_match('#^https?://#i', $href) && !str_contains($href, 'xar.biz.id')) {
                    $a->setAttribute('target', '_blank');
                    $a->setAttribute('rel', 'noopener noreferrer');
                }
            }
        }

        // Ensure every <h2> has an anchor id (either on itself or parent section)
        $h2Index = 0;
        foreach ($xpath->query('//h2') as $h2) {
            if (!$h2 instanceof \DOMElement) {
                continue;
            }
            $h2Index++;
            $parent = $h2->parentNode;
            $hasSectionId = ($parent instanceof \DOMElement && strtolower($parent->nodeName) === 'section' && $parent->getAttribute('id') !== '');
            if (!$hasSectionId && $h2->getAttribute('id') === '') {
                $h2->setAttribute('id', 'bab-' . $h2Index . '-' . Str::slug(trim($h2->textContent)));
            }
        }

        // Add art-list / art-sub styling classes automatically when missing on raw WYSIWYG output
        foreach ($xpath->query('//ul|//ol') as $list) {
            if ($list instanceof \DOMElement && $list->getAttribute('class') === '') {
                $list->setAttribute('class', 'art-list');
            }
        }

        $root = $dom->getElementById('__dw_root');
        if (!$root) {
            return $clean;
        }
        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }
        return trim($out);
    }

    /**
     * Extract Table of Contents items from H2 elements in rendered article HTML.
     *
     * @return array<int, array{id: string, label: string}>
     */
    public static function extractToc(string $html, bool $hasFaq): array
    {
        $items = [];
        if (trim($html) !== '') {
            $dom = new DOMDocument('1.0', 'UTF-8');
            $prev = libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8" ?><div id="__dw_toc">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
            libxml_clear_errors();
            libxml_use_internal_errors($prev);

            $xpath = new DOMXPath($dom);
            $idx = 0;
            foreach ($xpath->query('//h2') as $h2) {
                if (!$h2 instanceof \DOMElement) {
                    continue;
                }
                $idx++;
                $label = trim(preg_replace('/\s+/u', ' ', $h2->textContent));
                if ($label === '') {
                    continue;
                }
                $id = $h2->getAttribute('id');
                if ($id === '' && $h2->parentNode instanceof \DOMElement && strtolower($h2->parentNode->nodeName) === 'section') {
                    $id = $h2->parentNode->getAttribute('id');
                }
                if ($id === '') {
                    $id = 'bab-' . $idx . '-' . Str::slug($label);
                }
                $items[] = ['id' => $id, 'label' => $label];
            }
        }

        if ($hasFaq) {
            $items[] = [
                'id' => 'faq-artikel',
                'label' => 'Pertanyaan yang Sering Diajukan',
            ];
        }
        return $items;
    }

    /**
     * Compute article word count across title, takeaways, content HTML, and FAQs.
     *
     * @param array<string, mixed> $post
     */
    public static function wordCount(array $post): int
    {
        $parts = [
            (string) ($post['title'] ?? ''),
        ];
        foreach ($post['takeaways'] ?? [] as $t) {
            $parts[] = (string) $t;
        }
        $html = (string) ($post['content_html'] ?? self::sectionsToHtml($post));
        $parts[] = strip_tags(str_replace(['<', '>'], [' <', '> '], $html));
        foreach ($post['faq'] ?? [] as $fq) {
            $parts[] = (string) ($fq['q'] ?? '');
            $parts[] = (string) ($fq['a'] ?? '');
        }
        return self::countWordsFromStrings($parts);
    }

    /**
     * @param array<int, string> $chunks
     */
    private static function countWordsFromStrings(array $chunks): int
    {
        $plain = trim((string) preg_replace('/\s+/u', ' ', implode(' ', $chunks)));
        if ($plain === '') {
            return 0;
        }
        $words = preg_split('/\s+/u', $plain);
        return is_array($words) ? count($words) : 0;
    }

    public static function formatDateId(string $ymd): string
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $ymd, $m)) {
            $mon = self::MONTHS_ID[$m[2]] ?? $m[2];
            return $m[3] . ' ' . $mon . ' ' . $m[1];
        }
        return $ymd;
    }

    public static function isExternalUrl(string $path): bool
    {
        return (bool) preg_match('#^https?://#i', trim($path));
    }

    /**
     * Resolve cover image src & optional 680w srcset for local blog images.
     *
     * @return array{src: string, srcset: ?string}
     */
    public static function resolveCoverMedia(string $img): array
    {
        $img = trim($img);
        if ($img === '') {
            $img = 'images/blog/website-klinik-kuliner-dan-jasa-lokal-fitur-inti-yang-dicari-calon-pelanggan.webp';
        }
        if (self::isExternalUrl($img)) {
            return ['src' => $img, 'srcset' => null];
        }
        $rel = ltrim($img, '/');
        $src680 = (string) preg_replace('/\.webp$/i', '-680w.webp', $rel);
        $has680 = $src680 !== $rel && file_exists(public_path($src680));
        return [
            'src' => asset($rel),
            'srcset' => $has680 ? asset($src680) . ' 680w, ' . asset($rel) . ' 1200w' : null,
        ];
    }
}
