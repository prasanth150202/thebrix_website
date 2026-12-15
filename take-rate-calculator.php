<?php
/**
 * /take-rate-calculator: the upsell take rate calculator.
 *
 * Built like /aov-calculator (same card, same theme, no lead form, no
 * request, no storage). The visitor types how many sessions, carts, offers
 * shown and offers accepted, and sees the same accepted count divided three
 * ways, because published take rates disagree mostly on the denominator.
 * "Take rate" here is accepted offers / offers shown, the definition used in
 * the guide at https://thebrix.io/blog/upsell-take-rate-formula.
 *
 * The example store is worked out in PHP as well as in the script, so the
 * result panel is never blank before the script arrives.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once BRIX_INCLUDES . '/posts.php';

$page_title       = 'Upsell Take Rate Calculator for Shopify';
$page_description = 'Free upsell take rate calculator. Enter sessions, carts, offers shown and offers accepted to see your take rate three ways and the add-on sales per 100 offers shown.';
$page_canonical   = 'take-rate-calculator';
$page_nav         = null;
$page_robots      = 'index, follow';
$footer_col3      = 'case-studies';
$page_scripts     = '<script src="/js/take-rate-calculator.js?v=' . ASSET_TAKERATE_VER . '"></script>';

/* The example store the calculator opens on. Sample numbers, not client data. */
$example = ['sessions' => 50000, 'carts' => 6000, 'shown' => 4000, 'accepted' => 240, 'price' => 30];

$pct = static function (float $n): string {
    return ($n < 1 ? number_format($n, 2) : number_format($n, 1)) . '%';
};
$take_shown = $example['accepted'] / $example['shown'] * 100;
$take_carts = $example['accepted'] / $example['carts'] * 100;
$take_sess  = $example['accepted'] / $example['sessions'] * 100;
$per_100    = $take_shown * $example['price'];   // accepted per 100 shown x price

/* (symbol, code), the same list the AOV calculator uses. */
$currencies = [
    ['$', 'USD'], ['C$', 'CAD'], ['€', 'EUR'], ['£', 'GBP'],
    ['A$', 'AUD'], ['S$', 'SGD'], ['₹', 'INR'],
];

$page_schema = [
    [
        '@context'            => 'https://schema.org',
        '@type'               => 'WebApplication',
        'name'                => 'Upsell Take Rate Calculator',
        'url'                 => SITE_URL . '/take-rate-calculator',
        'description'         => 'A free calculator that shows an upsell take rate as accepted offers divided by offers shown, by carts and by sessions, plus add-on sales per 100 offers shown.',
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem'     => 'Any',
        'browserRequirements' => 'Requires JavaScript',
        'offers'              => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
        'publisher'           => ['@id' => SITE_URL . '/#organization'],
    ],
    [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Upsell take rate calculator'],
        ],
    ],
];

require BRIX_INCLUDES . '/header.php';
?>

<section class="page-hero">
  <div class="hero-glow" aria-hidden="true"></div>
  <div class="container">
    <p class="eyebrow reveal">Free take rate calculator</p>
    <h1 class="reveal" style="--d:.06s">What is your upsell <em>take rate?</em></h1>
    <p class="hero-sub reveal" style="--d:.12s">Enter how often an offer was shown and how often it was accepted. The calculator divides the same accepted count three ways, so you can see why published take rates disagree and which one to track.</p>
  </div>
</section>

<!-- ============ THE CALCULATOR ============
     No .reveal on the card: the tool is the page. -->
<section class="section section-tight-top">
  <div class="container">
    <div class="calc-tool" id="trTool">

      <div class="calc-tool-in">
        <div class="calc-tool-head">
          <h2>Your offer numbers</h2>
          <span class="calc-tool-hint">Change any number and the result updates</span>
        </div>

        <div class="calc-field">
          <label id="trCurLabel">Currency for the add-on price</label>
          <div class="calc-chips" role="group" aria-labelledby="trCurLabel">
<?php foreach ($currencies as $i => [$sym, $code]): ?>
            <button type="button" class="calc-chip" data-sym="<?= e($sym) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($sym) ?> <?= e($code) ?></button>
<?php endforeach; ?>
          </div>
        </div>

        <div class="calc-field">
          <label for="trSessions">Sessions <span>optional</span></label>
          <div class="calc-input"><input type="number" id="trSessions" inputmode="numeric" min="0" step="any" value="<?= (int) $example['sessions'] ?>" placeholder="50000"></div>
        </div>
        <div class="calc-field">
          <label for="trCarts">Carts <span>optional</span></label>
          <div class="calc-input"><input type="number" id="trCarts" inputmode="numeric" min="0" step="any" value="<?= (int) $example['carts'] ?>" placeholder="6000"></div>
        </div>
        <div class="calc-field">
          <label for="trShown">Times the offer was shown</label>
          <div class="calc-input"><input type="number" id="trShown" inputmode="numeric" min="0" step="any" value="<?= (int) $example['shown'] ?>" placeholder="4000"></div>
        </div>
        <div class="calc-field">
          <label for="trAccepted">Times the offer was accepted</label>
          <div class="calc-input"><input type="number" id="trAccepted" inputmode="numeric" min="0" step="any" value="<?= (int) $example['accepted'] ?>" placeholder="240"></div>
        </div>
        <div class="calc-field">
          <label for="trPrice">Add-on price <span>optional</span></label>
          <div class="calc-input"><span class="calc-sym">$</span><input type="number" id="trPrice" inputmode="decimal" min="0" step="any" value="<?= (int) $example['price'] ?>" placeholder="30"></div>
        </div>
      </div>

      <div class="calc-out">
        <div class="calc-out-top">
          <span class="calc-out-label">Take rate (accepted ÷ shown)</span>
          <span class="calc-live">Live</span>
        </div>
        <p class="calc-out-fig" id="trFig" aria-live="polite"><span id="trTake"><?= e($pct($take_shown)) ?></span></p>
        <div class="calc-out-row"><span>Accepted ÷ carts</span><b id="trCarts2"><?= e($pct($take_carts)) ?></b></div>
        <div class="calc-out-row"><span>Accepted ÷ sessions</span><b id="trSess2"><?= e($pct($take_sess)) ?></b></div>
        <div class="calc-out-row"><span>Add-on sales per 100 offers shown</span><b class="calc-up" id="trPer100">$<?= e(number_format(round($per_100))) ?></b></div>
        <p class="calc-out-note" id="trNote">This is an example store with sample numbers. Change them to see yours.</p>
        <a class="btn btn-white" href="https://thebrix.io/blog/upsell-take-rate-formula">How to count it: the take rate guide</a>
      </div>

    </div>
  </div>
</section>

<?php require BRIX_INCLUDES . '/footer.php'; ?>
