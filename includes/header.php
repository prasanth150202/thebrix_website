<?php
/**
 * Shared page head and navigation.
 *
 * Set these before including:
 *   $page_title       <title> text
 *   $page_description meta description
 *   $page_canonical   path relative to the site root, e.g. "pricing.html"
 *   $page_nav         which nav item is active: features|pricing|case-studies|blog|how-to|tutorials|null
 *                     The last four sit inside the Resources menu, which
 *                     marks itself active whenever one of them is.
 *   $page_robots      optional meta robots value
 *   $page_body_class  optional extra class on <body>
 *   $page_chrome      'full' (default) or 'minimal'. A campaign landing
 *                     page sets 'minimal': the bar keeps the logo and the
 *                     install button and drops the nav links, the burger
 *                     and the drawer, so the only way off the page is the
 *                     one the campaign is paying for.
 *   $page_schema      optional array of extra JSON-LD blocks (each one a
 *                     schema.org object as a plain array) specific to
 *                     this page, e.g. SoftwareApplication on the homepage.
 *                     Organization, WebSite and BreadcrumbList are added
 *                     automatically below and do not need to be passed.
 *   $page_breadcrumb_current  optional label for the last breadcrumb
 *                     crumb on an article page (the post title) — falls
 *                     back to a generic label when not set.
 *
 * The markup below is the header that was already on every page, with
 * only the varying parts pulled out into those variables.
 */

declare(strict_types=1);

$page_title       = $page_title       ?? 'Brix | AI Cart Upsell & AOV Booster App for Shopify';
$page_description = $page_description ?? '';
$page_canonical   = $page_canonical   ?? '';
$page_nav         = $page_nav         ?? null;
$page_robots      = $page_robots      ?? null;
$page_body_class  = $page_body_class  ?? '';
$page_chrome      = $page_chrome      ?? 'full';
$page_schema      = $page_schema      ?? [];

/**
 * BreadcrumbList for every page except the homepage. The hub pages
 * (Features, Pricing, and the four Resources pages) get a two-level
 * crumb; an individual blog post or case study gets a third level
 * naming the post, via $page_breadcrumb_current.
 */
$breadcrumb_hub_labels = [
    'features'     => 'Features',
    'pricing'      => 'Pricing',
    'case-studies' => 'Case studies',
    'blog'         => 'Blog',
    'how-to'       => 'Guides',
    'tutorials'    => 'How to use',
];

// post_url() (used for articles) returns a leading-slash path like
// "/blog/cart-upsell-examples"; the hub pages set $page_canonical
// without one (e.g. "case-studies"). Normalise before matching, the
// same way the <link rel="canonical"> above already does.
$breadcrumb_path = ltrim($page_canonical, '/');

$breadcrumb_items = null;
if (isset($breadcrumb_hub_labels[$breadcrumb_path])) {
    $breadcrumb_items = [
        ['name' => 'Home', 'item' => SITE_URL . '/'],
        ['name' => $breadcrumb_hub_labels[$breadcrumb_path], 'item' => SITE_URL . '/' . $breadcrumb_path],
    ];
} elseif (str_starts_with($breadcrumb_path, 'blog/')) {
    $breadcrumb_items = [
        ['name' => 'Home', 'item' => SITE_URL . '/'],
        ['name' => 'Blog', 'item' => SITE_URL . '/blog'],
        ['name' => $page_breadcrumb_current ?? 'Article', 'item' => SITE_URL . '/' . $breadcrumb_path],
    ];
} elseif (str_starts_with($breadcrumb_path, 'case-study/')) {
    $breadcrumb_items = [
        ['name' => 'Home', 'item' => SITE_URL . '/'],
        ['name' => 'Case studies', 'item' => SITE_URL . '/case-studies'],
        ['name' => $page_breadcrumb_current ?? 'Case study', 'item' => SITE_URL . '/' . $breadcrumb_path],
    ];
}

/**
 * Mirror the robots directive as a header as well as a meta tag. The tag
 * only works on a crawler that parses the HTML; the header is read
 * before that, and it still applies if the page is fetched some other
 * way. Guarded because the admin preview has already sent output.
 */
if ($page_robots !== null && !headers_sent()) {
    header('X-Robots-Tag: ' . $page_robots);
}

/**
 * Six flat links across the bar put the two pages that sell, Features and
 * Pricing, in a queue behind four that only inform. The four are all the
 * same kind of thing to a visitor, so they collapse into one Resources
 * menu and the bar goes back to reading as an offer.
 *
 * An item with 'children' is a menu; anything else is a plain link. The
 * list is written once and rendered twice, as the bar menu and as the
 * burger drawer, so the two can never drift apart.
 */
$nav_items = [
    'features'  => ['href' => '/features', 'label' => 'Features'],
    'pricing'   => ['href' => '/pricing',  'label' => 'Pricing'],
    'resources' => [
        'label'    => 'Resources',
        /* Labels are the nav's own, not the pages'. /tutorials calls
           itself Brix video tutorials on the page; here it leads as
           "How to use", because that is the question somebody opening
           this menu is actually asking. */
        'children' => [
            'tutorials'    => ['href' => '/tutorials',    'label' => 'How to use'],
            'case-studies' => ['href' => '/case-studies', 'label' => 'Case studies'],
            'blog'         => ['href' => '/blog',         'label' => 'Blogs'],
            'how-to'       => ['href' => '/how-to',       'label' => 'Guides'],
        ],
    ],
];

/** True when the page showing is one of the pages inside $item's menu. */
$nav_in_menu = static function (array $item) use ($page_nav): bool {
    return isset($item['children']) && array_key_exists((string) $page_nav, $item['children']);
};

/* One caret, drawn twice. */
$nav_caret = '<svg class="nav-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
           . 'stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
           . '<polyline points="6 9 12 15 18 9"/></svg>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php if (!empty($page_base)): ?>
  <!-- The admin preview lives at /admin/preview.php but renders the
       public template, whose asset and nav paths are root-relative.
       This has to come before the first relative URL in the head. -->
  <base href="<?= e($page_base) ?>">
<?php endif; ?>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-M27VLZJ4');</script>
  <!-- End Google Tag Manager -->
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-P6THERY0ZD"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-P6THERY0ZD');
  </script>
  <script defer src="/js/utm.js?v=<?= ASSET_UTM_VER ?>"></script>
  <!-- Microsoft Clarity -->
  <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "xprwd9oi74");
  </script>
  <!-- End Microsoft Clarity -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="canonical" href="<?= e(SITE_URL . '/' . ltrim($page_canonical, '/')) ?>">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_description) ?>">
<?php /* Open Graph and Twitter Card: controls the title, description and
         image shown when a page is shared on LinkedIn, X, WhatsApp, Slack
         and Product Hunt. A page can override $page_og_image / $page_og_type. */ ?>
  <meta property="og:site_name" content="Brix">
  <meta property="og:type" content="<?= e($page_og_type ?? 'website') ?>">
  <meta property="og:title" content="<?= e($page_title) ?>">
  <meta property="og:description" content="<?= e($page_description) ?>">
  <meta property="og:url" content="<?= e(SITE_URL . '/' . ltrim($page_canonical, '/')) ?>">
  <meta property="og:image" content="<?= e($page_og_image ?? SITE_URL . '/assets/og-brix.png') ?>">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($page_title) ?>">
  <meta name="twitter:description" content="<?= e($page_description) ?>">
  <meta name="twitter:image" content="<?= e($page_og_image ?? SITE_URL . '/assets/og-brix.png') ?>">
<?php if ($page_robots !== null): ?>
  <meta name="robots" content="<?= e($page_robots) ?>">
<?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css?v=<?= ASSET_CSS_VER ?>">
  <link rel="icon" type="image/png" href="/assets/favicon.png?v=2">
  <?php /* Organization + WebSite ground the brand as one entity for
           Google and AI answer engines; both are the same on every
           page, so they live here rather than being passed in. */ ?>
  <?= brix_ld_json([
        '@context'    => 'https://schema.org',
        '@type'       => 'Organization',
        '@id'         => SITE_URL . '/#organization',
        'name'        => 'BRIX Convert',
        // Convert is one BRIX app, not a separate company: point at the parent.
        'parentOrganization' => [
            '@type' => 'Organization',
            '@id'   => 'https://thebrix.io/#organization',
            'name'  => 'BRIX',
            'url'   => 'https://thebrix.io/',
        ],
        'url'         => SITE_URL . '/',
        'logo'        => SITE_URL . '/assets/brix-logo-dark.png',
        'description' => 'Brix is an AI-powered cart upsell, cross-sell, and average order value (AOV) optimization app for Shopify merchants.',
        'sameAs'      => [
            SHOPIFY_APP_STORE_URL,
            'https://x.com/app_thebrix',
            'https://www.linkedin.com/company/brix-convert/',
            'https://www.instagram.com/thebrix.io/',
        ],
    ]) ?>
  <?= brix_ld_json([
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        '@id'      => SITE_URL . '/#website',
        'url'      => SITE_URL . '/',
        'name'     => 'Brix',
        'publisher' => ['@id' => SITE_URL . '/#organization'],
    ]) ?>
<?php if ($breadcrumb_items !== null): ?>
  <?= brix_ld_json([
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => array_map(
            static fn (int $i, array $c): array => [
                '@type'    => 'ListItem',
                'position' => $i + 1,
                'name'     => $c['name'],
                'item'     => $c['item'],
            ],
            array_keys($breadcrumb_items),
            $breadcrumb_items
        ),
    ]) ?>
<?php endif; ?>
<?php foreach ($page_schema as $schema_block): ?>
  <?= brix_ld_json($schema_block) ?>
<?php endforeach; ?>
</head>
<body<?= $page_body_class !== '' ? ' class="' . e($page_body_class) . '"' : '' ?>>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M27VLZJ4"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<header class="nav<?= $page_chrome === 'minimal' ? ' nav-lite' : '' ?>" id="nav">
  <div class="container nav-in">
    <a class="logo" href="/" aria-label="Brix home">
      <img class="logo-img" src="/assets/brix-logo-dark.png" alt="Brix" width="2304" height="666">
    </a>
<?php if ($page_chrome === 'minimal'): ?>
    <div class="nav-actions">
      <a class="btn btn-primary btn-sm" href="<?= e(SHOPIFY_APP_URL) ?>" target="_blank" rel="noopener">Install free</a>
    </div>
  </div>
</header>
<?php else: ?>
    <nav class="nav-links" aria-label="Main">
<?php foreach ($nav_items as $key => $item): ?>
<?php if (empty($item['children'])): ?>
      <a href="<?= $item['href'] ?>"<?= $page_nav === $key ? ' class="active"' : '' ?>><?= $item['label'] ?></a>
<?php else: /* A button, not a link: it goes nowhere on its own, and a
                menu that opens on hover cannot be opened by a touch. */ ?>
      <div class="nav-menu" data-nav-menu>
        <button class="nav-menu-btn<?= $nav_in_menu($item) ? ' active' : '' ?>" type="button"
                aria-expanded="false" aria-controls="navMenu-<?= e($key) ?>"><?= $item['label'] ?><?= $nav_caret ?></button>
        <div class="nav-menu-panel" id="navMenu-<?= e($key) ?>">
<?php foreach ($item['children'] as $ck => $child): ?>
          <a href="<?= $child['href'] ?>"<?= $page_nav === $ck ? ' class="active"' : '' ?>><?= $child['label'] ?></a>
<?php endforeach; ?>
        </div>
      </div>
<?php endif; ?>
<?php endforeach; ?>
    </nav>
    <div class="nav-actions">
      <a class="btn btn-primary btn-sm" href="<?= e(SHOPIFY_APP_URL) ?>" target="_blank" rel="noopener">Install free</a>
      <button class="nav-burger" id="navBurger" aria-label="Open menu" aria-expanded="false" aria-controls="navDrawer">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
  <div class="nav-drawer" id="navDrawer">
<?php foreach ($nav_items as $key => $item): ?>
<?php if (empty($item['children'])): ?>
    <a href="<?= $item['href'] ?>"><?= $item['label'] ?></a>
<?php else: /* Open already when the page showing is one of its own, so
                nobody has to expand a menu to find where they are. */ ?>
<?php $open = $nav_in_menu($item); ?>
    <button class="nav-drawer-toggle" type="button"
            aria-expanded="<?= $open ? 'true' : 'false' ?>" aria-controls="navDrawer-<?= e($key) ?>"><?= $item['label'] ?><?= $nav_caret ?></button>
    <div class="nav-drawer-sub<?= $open ? ' open' : '' ?>" id="navDrawer-<?= e($key) ?>">
      <div>
<?php foreach ($item['children'] as $child): ?>
        <a href="<?= $child['href'] ?>"><?= $child['label'] ?></a>
<?php endforeach; ?>
      </div>
    </div>
<?php endif; ?>
<?php endforeach; ?>
    <a class="btn btn-primary" href="<?= e(SHOPIFY_APP_URL) ?>" target="_blank" rel="noopener">Install free</a>
  </div>
</header>
<?php endif; ?>

<main>
