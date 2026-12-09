<?php
declare(strict_types=1);

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';
$app = require $root . '/bootstrap/app.php';

/** @var Kernel $kernel */
$kernel = $app->make(Kernel::class);

$targetUrl = rtrim(getenv('APP_URL') ?: 'https://xar.biz.id', '/');
$parts = parse_url($targetUrl);
$scheme = $parts['scheme'] ?? 'https';
$host = $parts['host'] ?? 'xar.biz.id';

$dist = $root . '/dist';
if (is_dir($dist)) {
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dist, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($it as $f) {
        $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
    }
}
@mkdir($dist, 0775, true);

// Copy public assets excluding PHP front controller and Apache dotfiles
$pub = $root . '/public';
$itPub = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($pub, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);
foreach ($itPub as $f) {
    $rel = substr($f->getPathname(), strlen($pub) + 1);
    if ($rel === 'index.php' || $rel === '.htaccess') {
        continue;
    }
    $dest = $dist . '/' . $rel;
    if ($f->isDir()) {
        @mkdir($dest, 0775, true);
    } else {
        @mkdir(dirname($dest), 0775, true);
        copy($f->getPathname(), $dest);
    }
}

$bootReq = Request::create($targetUrl . '/', 'GET', [], [], [], [
    'HTTP_HOST' => $host,
    'SERVER_NAME' => $host,
    'HTTPS' => $scheme === 'https' ? 'on' : 'off',
    'SERVER_PORT' => $scheme === 'https' ? 443 : 80,
]);
$kernel->handle($bootReq);

$routes = [
    '/' => 'index.html',
    '/tentang-kami' => 'tentang-kami.html',
    '/layanan-paket' => 'layanan-paket.html',
    '/portofolio' => 'portofolio.html',
    '/cara-order' => 'cara-order.html',
    '/blog' => 'blog.html',
    '/kontak' => 'kontak.html',
    '/syarat-ketentuan' => 'syarat-ketentuan.html',
    '/kebijakan-privasi' => 'kebijakan-privasi.html',
    '/sitemap.xml' => 'sitemap.xml',
    '/robots.txt' => 'robots.txt',
    '/llms.txt' => 'llms.txt',
    '/pricing.md' => 'pricing.md',
];
foreach (config('dunia.blog') as $post) {
    $slug = Str::slug($post['title']);
    $routes['/blog/' . $slug] = 'blog/' . $slug . '.html';
}

foreach ($routes as $uri => $outRel) {
    URL::forceRootUrl($targetUrl);
    URL::forceScheme($scheme);
    $req = Request::create($targetUrl . $uri, 'GET', [], [], [], [
        'HTTP_HOST' => $host,
        'SERVER_NAME' => $host,
        'HTTPS' => $scheme === 'https' ? 'on' : 'off',
        'SERVER_PORT' => $scheme === 'https' ? 443 : 80,
    ]);
    $res = $kernel->handle($req);
    $status = $res->getStatusCode();
    if ($status !== 200) {
        fwrite(STDERR, "ERROR: route $uri returned HTTP $status\n");
        exit(1);
    }
    $outPath = $dist . '/' . $outRel;
    @mkdir(dirname($outPath), 0775, true);
    file_put_contents($outPath, $res->getContent());
    $kernel->terminate($req, $res);
    echo "BUILT $uri -> dist/$outRel\n";
}

$html404 = view('errors.404')->render();
file_put_contents($dist . '/404.html', $html404);
echo "BUILT /404 -> dist/404.html\n";
