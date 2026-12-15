/**
 * Live upsell take rate calculator on /take-rate-calculator.
 *
 * Take rate = accepted offers / offers shown x 100. The same accepted count
 * is also divided by carts and by sessions, because published take rates
 * differ mostly in the denominator. Add-on sales per 100 offers shown is
 * take rate x add-on price (sales through the offer, not extra revenue).
 *
 * Like /aov-calculator there is no button: every keystroke re-runs it, and
 * the page ships with an example already worked out in the markup. Nothing
 * here is sent anywhere: no request, no storage.
 */
(function takeRateCalculator() {
  const tool = document.getElementById('trTool');
  if (!tool) return;

  const el = id => document.getElementById(id);
  const sessionsEl = el('trSessions');
  const cartsEl = el('trCarts');
  const shownEl = el('trShown');
  const acceptedEl = el('trAccepted');
  const priceEl = el('trPrice');
  const chips = [...tool.querySelectorAll('.calc-chip')];
  const symEls = tool.querySelectorAll('.calc-sym');

  const figWrap = el('trFig');
  const takeEl = el('trTake');
  const cartsOut = el('trCarts2');
  const sessOut = el('trSess2');
  const per100El = el('trPer100');
  const noteEl = el('trNote');

  let sym = '$';
  let touched = false;

  const num = input => parseFloat(input.value);
  const ok = n => Number.isFinite(n) && n >= 0;
  const pct = n => (n < 1 ? n.toFixed(2) : n.toFixed(1)) + '%';
  const money = n => sym + Math.round(n).toLocaleString('en-US');

  // A symbol change relabels the price already typed in; it never converts it.
  function setCurrency(chip) {
    sym = chip.dataset.sym;
    chips.forEach(c => c.setAttribute('aria-pressed', String(c === chip)));
    symEls.forEach(s => { s.textContent = sym; });
  }

  function render() {
    const shown = num(shownEl);
    const accepted = num(acceptedEl);
    const carts = num(cartsEl);
    const sessions = num(sessionsEl);
    const price = num(priceEl);

    cartsOut.textContent = '—';
    sessOut.textContent = '—';
    per100El.textContent = '—';

    if (!(Number.isFinite(shown) && shown > 0) || !ok(accepted)) {
      takeEl.textContent = '—';
      noteEl.textContent = 'Enter how many times the offer was shown and how many times it was accepted.';
    } else if (accepted > shown) {
      takeEl.textContent = '—';
      noteEl.textContent = 'Accepted offers cannot be more than offers shown. Check the two numbers, or how your tool counts them.';
    } else {
      const take = accepted / shown * 100;
      takeEl.textContent = pct(take);
      if (Number.isFinite(carts) && carts > 0) cartsOut.textContent = pct(accepted / carts * 100);
      if (Number.isFinite(sessions) && sessions > 0) sessOut.textContent = pct(accepted / sessions * 100);
      if (ok(price) && price > 0) per100El.textContent = money(take * price);

      if (!touched) {
        noteEl.textContent = 'This is an example store with sample numbers. Change them to see yours.';
      } else {
        noteEl.textContent = 'Sales through the offer are not extra revenue: some shoppers would have bought anyway. Subtract product cost, discounts and refunds, and write down which rate you use.';
      }
    }

    figWrap.classList.remove('calc-pop');
    void figWrap.offsetWidth;
    figWrap.classList.add('calc-pop');
  }

  [sessionsEl, cartsEl, shownEl, acceptedEl, priceEl].forEach(i => i.addEventListener('input', () => {
    touched = true;
    render();
  }));

  chips.forEach(chip => chip.addEventListener('click', () => {
    touched = true;
    setCurrency(chip);
    render();
  }));
})();
