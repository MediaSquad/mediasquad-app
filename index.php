<?php
// Media Squad App — front controller.
// One PHP app, several sites, routed by Host header.
// Layout: this file lives in public_html/; code + data live in ../app/.

declare(strict_types=1);

$appDir = __DIR__ . '/app';
require $appDir . '/lib.php';

$host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Session for flash messages + dashboard auth (httponly cookie).
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// ------------------------------------------------------- robots + sitemap
// Public sites are indexable and publish a sitemap; private hosts
// (dash, bannerteam, proposals, work, default URL) stay fully disallowed.
$publicHosts = [
    'mediasquad.marketing'     => 'mediasquad.marketing',
    'www.mediasquad.marketing' => 'mediasquad.marketing',
    'squadaiteam.com'          => 'squadaiteam.com',
    'www.squadaiteam.com'      => 'squadaiteam.com',
];
if ($path === '/robots.txt') {
    header('Content-Type: text/plain; charset=UTF-8');
    if (isset($publicHosts[$host])) {
        echo "User-agent: *\nAllow: /\n\nSitemap: https://" . $publicHosts[$host] . "/sitemap.xml\n";
    } else {
        echo "User-agent: *\nDisallow: /\n";
    }
    exit;
}
if ($path === '/sitemap.xml') {
    if (!isset($publicHosts[$host])) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        echo "Not found.\n";
        exit;
    }
    $canonical = $publicHosts[$host];
    $isSquad = $canonical === 'squadaiteam.com';
    $urls = [['loc' => '/', 'lastmod' => null]];
    if ($isSquad) {
        $urls[] = ['loc' => '/calculator', 'lastmod' => null];
    }
    $urls[] = ['loc' => '/blog', 'lastmod' => null];
    foreach (blog_posts($isSquad ? 'squad' : 'work') as $post) {
        $urls[] = [
            'loc' => '/blog/' . (string)($post['slug'] ?? ''),
            'lastmod' => isset($post['date']) ? (string)$post['date'] : null,
        ];
    }
    header('Content-Type: application/xml; charset=UTF-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        echo '  <url><loc>https://' . e($canonical . $u['loc']) . '</loc>';
        if ($u['lastmod'] !== null && $u['lastmod'] !== '') {
            echo '<lastmod>' . e($u['lastmod']) . '</lastmod>';
        }
        echo "</url>\n";
    }
    echo "</urlset>\n";
    exit;
}

// ---------------------------------------------------------------- Squad AI
if ($host === 'squadaiteam.com' || $host === 'www.squadaiteam.com') {
    if ($method === 'POST' && $path === '/') {
        $f = post_fields(['name', 'business', 'phone', 'email', 'trade', 'message']);
        capture_submission('squad-ai-intake', $f);
        flash_set('sent', '1');
        header('Location: /#start');
        exit;
    }
    if ($path === '/calculator') {
        render('squad_calculator');
        exit;
    }
    if ($path === '/blog') {
        render('blog_index', ['site' => 'squad', 'posts' => blog_posts('squad')]);
        exit;
    }
    if (preg_match('#^/blog/([A-Za-z0-9_-]+)$#', $path, $m)) {
        $post = blog_post('squad', $m[1]);
        if ($post !== null) {
            render('blog_post', ['site' => 'squad', 'post' => $post]);
            exit;
        }
        render('notfound', ['message' => 'That post is not on the Squad AI blog.'], 404);
        exit;
    }
    if ($path === '/' || $path === '') {
        render('squad_home');
        exit;
    }
    render('notfound', ['message' => 'That page is not on the Squad AI site.'], 404);
    exit;
}

// ---------------------------------------------------------------- Dash (Amy)
if ($host === 'dash.mediasquad.marketing') {
    $cfg = config();
    $hash = (string)($cfg['dash_password_hash'] ?? '');
    $hashReady = str_starts_with($hash, '$2y$') || str_starts_with($hash, '$argon2');

    if ($path === '/logout') {
        unset($_SESSION['dash_authed']);
        header('Location: /');
        exit;
    }
    if ($method === 'POST' && $path === '/login') {
        if ($hashReady && password_verify((string)($_POST['password'] ?? ''), $hash)) {
            session_regenerate_id(true);
            $_SESSION['dash_authed'] = true;
            header('Location: /');
        } else {
            flash_set('error', 'That password did not match.');
            header('Location: /');
        }
        exit;
    }
    if (empty($_SESSION['dash_authed'])) {
        render('dash_login', ['disabled' => !$hashReady]);
        exit;
    }
    $viewsFile = $cfg['data_dir'] . '/proposal_views.jsonl';
    $views = is_file($viewsFile) ? count(file($viewsFile, FILE_SKIP_EMPTY_LINES) ?: []) : 0;
    render('dash_hub', ['proposalViews' => $views]);
    exit;
}

// ---------------------------------------------------------------- Banner Team
if ($host === 'bannerteam.mediasquad.marketing') {
    if ($method === 'POST' && $path === '/request') {
        $f = post_fields(['name', 'request_type', 'details']);
        $f['urgent'] = isset($_POST['urgent']) ? 'YES — route to Susie' : 'no';
        capture_submission('banner-request', $f);
        flash_set('sent', '1');
        header('Location: /');
        exit;
    }
    render('banner_home');
    exit;
}

// ---------------------------------------------------------------- Proposals
if ($host === 'proposals.mediasquad.marketing') {
    if (preg_match('#^/p/([A-Za-z0-9_-]+)$#', $path, $m)) {
        $token = $m[1];
        $file = config()['data_dir'] . '/proposals.json';
        $all = is_file($file) ? (json_decode((string)file_get_contents($file), true) ?: []) : [];
        if (isset($all[$token])) {
            // Server-side tracking: one line per view.
            @file_put_contents(
                config()['data_dir'] . '/proposal_views.jsonl',
                json_encode([
                    'token' => $token,
                    'viewed_at' => date('c'),
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                    'ua' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                    'referer' => $_SERVER['HTTP_REFERER'] ?? '',
                ], JSON_UNESCAPED_SLASHES) . PHP_EOL,
                FILE_APPEND | LOCK_EX
            );
            render('proposal', ['p' => $all[$token]]);
            exit;
        }
    }
    render('notfound', ['message' => 'That proposal link was not found. If you received it from Media Squad, reply to that email and we will re-send it.'], 404);
    exit;
}

// ------------------------------------------------------- Media Squad site
// mediasquad.marketing (live since Dec 12, 2026), work.mediasquad.marketing
// (preview), and every other host (incl. the cloudwaysapps.com default URL).
if ($path === '/blog') {
    render('blog_index', ['site' => 'work', 'posts' => blog_posts('work')]);
    exit;
}
if (preg_match('#^/blog/([A-Za-z0-9_-]+)$#', $path, $m)) {
    $post = blog_post('work', $m[1]);
    if ($post !== null) {
        render('blog_post', ['site' => 'work', 'post' => $post]);
        exit;
    }
    render('notfound', ['message' => 'That post is not on the Media Squad blog.'], 404);
    exit;
}
if ($path === '/' || $path === '') {
    render('work_home');
    exit;
}
// Old WordPress URLs (44 pages pre-Dec 2026) and anything else unknown:
// send visitors to the homepage instead of serving a duplicate homepage
// with a 200 at every address.
header('Location: /', true, 301);
exit;
