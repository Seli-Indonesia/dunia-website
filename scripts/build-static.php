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
    '/admin' => 'admin.html',
    '/kontak' => 'kontak.html',
    '/syarat-ketentuan' => 'syarat-ketentuan.html',
    '/kebijakan-privasi' => 'kebijakan-privasi.html',
    '/sitemap.xml' => 'sitemap.xml',
    '/robots.txt' => 'robots.txt',
    '/llms.txt' => 'llms.txt',
    '/pricing.md' => 'pricing.md',
];
foreach (\App\Support\BlogRepository::allPublished(true) as $post) {
    $slug = $post['slug'] ?? Str::slug($post['title']);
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

// Minify static CSS & JS assets safely
function minifyCss(string $css): string {
    $saved = [];
    $css = preg_replace_callback('/url\((?:[^()"\']+|"[^"]*"|\'[^\']*\')*\)|"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'/s', function ($m) use (&$saved) {
        $key = '___CSS_TOK_' . count($saved) . '___';
        $saved[$key] = $m[0];
        return $key;
    }, $css);
    $css = preg_replace('!/\*.*?\*/!s', '', $css);
    $css = preg_replace('/\s+/', ' ', $css);
    $css = preg_replace('/\s*([{}:;,])\s*/', '$1', $css);
    $css = str_replace(';}', '}', $css);
    $css = trim($css);
    return $saved ? strtr($css, $saved) : $css;
}

function minifyJs(string $js): string {
    $len = strlen($js);
    $out = '';
    $i = 0;
    $lastSig = '';
    $lastWord = '';
    $rePrev = ['(', ',', '=', ':', '[', '!', '&', '|', '?', '{', '}', ';', "\n", '+', '-', '*', '/', '%', '<', '>', '^', '~'];
    $reKw = ['return', 'throw', 'case', 'delete', 'typeof', 'void', 'in', 'instanceof', 'new', 'else'];
    while ($i < $len) {
        $ch = $js[$i];
        $nxt = $i + 1 < $len ? $js[$i + 1] : '';
        // Line comment
        if ($ch === '/' && $nxt === '/') {
            $i += 2;
            while ($i < $len && $js[$i] !== "\n" && $js[$i] !== "\r") {
                $i++;
            }
            continue;
        }
        // Block comment
        if ($ch === '/' && $nxt === '*') {
            $i += 2;
            while ($i + 1 < $len && !($js[$i] === '*' && $js[$i + 1] === '/')) {
                $i++;
            }
            $i += 2;
            continue;
        }
        // Quoted strings & template literals
        if ($ch === '\'' || $ch === '"' || $ch === '`') {
            $q = $ch;
            $out .= $ch;
            $i++;
            while ($i < $len) {
                $c = $js[$i];
                $out .= $c;
                $i++;
                if ($c === '\\' && $i < $len) {
                    $out .= $js[$i];
                    $i++;
                    continue;
                }
                if ($c === $q) {
                    break;
                }
            }
            $lastSig = $q;
            $lastWord = '';
            continue;
        }
        // Regex literal
        if ($ch === '/' && ($lastSig === '' || in_array($lastSig, $rePrev, true) || in_array($lastWord, $reKw, true))) {
            $out .= '/';
            $i++;
            $inClass = false;
            while ($i < $len) {
                $c = $js[$i];
                $out .= $c;
                $i++;
                if ($c === '\\' && $i < $len) {
                    $out .= $js[$i];
                    $i++;
                    continue;
                }
                if ($c === '[') {
                    $inClass = true;
                } elseif ($c === ']') {
                    $inClass = false;
                } elseif ($c === '/' && !$inClass) {
                    break;
                }
            }
            $lastSig = '/';
            $lastWord = '';
            continue;
        }
        // Whitespace compaction (keep single newline after identifiers/brackets where ASI might apply, or single space between identifiers)
        if ($ch === ' ' || $ch === "\t" || $ch === "\r" || $ch === "\n") {
            $hadNl = ($ch === "\n" || $ch === "\r");
            while ($i < $len && ($js[$i] === ' ' || $js[$i] === "\t" || $js[$i] === "\r" || $js[$i] === "\n")) {
                if ($js[$i] === "\n" || $js[$i] === "\r") {
                    $hadNl = true;
                }
                $i++;
            }
            $nextCh = $i < $len ? $js[$i] : '';
            $outLen = strlen($out);
            $prevOut = $outLen > 0 ? $out[$outLen - 1] : '';
            if ($prevOut === '' || $nextCh === '') {
                continue;
            }
            $isIdPrev = ctype_alnum($prevOut) || $prevOut === '_' || $prevOut === '$';
            $isIdNext = ctype_alnum($nextCh) || $nextCh === '_' || $nextCh === '$';
            if (($isIdPrev && $isIdNext) || ($prevOut === '+' && $nextCh === '+') || ($prevOut === '-' && $nextCh === '-')) {
                $out .= $hadNl ? "\n" : ' ';
            } elseif ($hadNl && ($prevOut === '}' || $prevOut === ')' || $prevOut === ']' || $prevOut === '\'' || $prevOut === '"' || $prevOut === '`' || $isIdPrev) && !in_array($nextCh, ['.', ',', ';', ':', ')', ']', '}', '?', '+', '-', '*', '/', '%', '=', '&', '|'], true)) {
                $out .= "\n";
                $lastSig = "\n";
                $lastWord = '';
            }
            continue;
        }
        $out .= $ch;
        $lastSig = $ch;
        if (ctype_alnum($ch) || $ch === '_' || $ch === '$') {
            $lastWord .= $ch;
        } else {
            $lastWord = '';
        }
        $i++;
    }
    return trim($out);
}

$cssDist = $dist . '/css/dunia.css';
if (is_file($cssDist)) {
    $rawCss = file_get_contents($cssDist);
    $minCss = minifyCss($rawCss);
    file_put_contents($cssDist, $minCss);
    echo sprintf("MINIFIED css/dunia.css: %d -> %d bytes\n", strlen($rawCss), strlen($minCss));
}
$jsDist = $dist . '/js/dunia.js';
if (is_file($jsDist)) {
    $rawJs = file_get_contents($jsDist);
    $minJs = minifyJs($rawJs);
    file_put_contents($jsDist, $minJs);
    echo sprintf("MINIFIED js/dunia.js: %d -> %d bytes\n", strlen($rawJs), strlen($minJs));
}
