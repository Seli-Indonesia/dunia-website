<?php

declare(strict_types=1);

use App\Support\BlogRepository;
use Illuminate\Support\Str;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

// Load local .env and optional ~/.config/mycorp/supabase_dunia.env without committing secrets
$envFiles = array_filter([
    $root . '/.env',
    (getenv('HOME') ?: '') . '/.config/mycorp/supabase_dunia.env',
], 'is_file');

foreach ($envFiles as $envFile) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$k, $v] = explode('=', $line, 2);
        $k = trim($k);
        $v = trim($v, " \t\n\r\0\x0B\"'");
        if (getenv($k) === false || getenv($k) === '') {
            putenv($k . '=' . $v);
        }
    }
}

$sbUrl = rtrim((string) getenv('SUPABASE_URL'), '/');
$serviceKey = (string) getenv('SUPABASE_SERVICE_ROLE_KEY');

if ($sbUrl === '' || $serviceKey === '') {
    fwrite(STDERR, "ERROR: SUPABASE_URL dan SUPABASE_SERVICE_ROLE_KEY wajib tersedia di environment atau .env\n");
    exit(1);
}

$posts = require $root . '/config/dunia_blog.php';
$rows = [];
foreach ($posts as $idx => $post) {
    $title = (string) $post['title'];
    $slug = (string) ($post['slug'] ?? Str::slug($title));
    $rows[] = [
        'slug' => $slug,
        'title' => $title,
        'category' => (string) $post['cat'],
        'excerpt' => (string) $post['text'],
        'cover_url' => ltrim((string) $post['img'], '/'),
        'cover_alt' => (string) $post['alt'],
        'reading_time' => (string) ($post['read_time'] ?? '6 menit baca'),
        'key_takeaways' => array_values($post['takeaways'] ?? []),
        'content_html' => BlogRepository::sectionsToHtml($post),
        'faqs' => array_values($post['faq'] ?? []),
        'status' => 'published',
        'published_at' => (string) ($post['date'] ?? date('Y-m-d')),
        'author' => (string) ($post['author'] ?? 'Tim Dunia Website'),
        'photo_credit' => (string) ($post['photo_credit'] ?? ''),
        'cta' => !empty($post['cta']) ? $post['cta'] : null,
        'updated_at' => gmdate('c'),
    ];
    echo sprintf("[%02d/%02d] Siap seed: %s\n", $idx + 1, count($posts), $slug);
}

$endpoint = $sbUrl . '/rest/v1/dw_blog_posts?on_conflict=slug';
$payload = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$ch = curl_init($endpoint);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_HTTPHEADER => [
        'apikey: ' . $serviceKey,
        'Authorization: Bearer ' . $serviceKey,
        'Content-Type: application/json',
        'Prefer: resolution=merge-duplicates,return=representation',
    ],
]);

$response = curl_exec($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr = curl_error($ch);
curl_close($ch);

if ($response === false || $httpCode < 200 || $httpCode >= 300) {
    fwrite(STDERR, "ERROR: Seed gagal (HTTP {$httpCode}) {$curlErr}\n{$response}\n");
    exit(1);
}

$saved = json_decode($response, true);
echo 'SUCCESS: Ter-seed ' . (is_array($saved) ? count($saved) : count($rows)) . " artikel ke public.dw_blog_posts.\n";
