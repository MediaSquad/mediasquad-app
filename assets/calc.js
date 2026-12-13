// Shared loss calculator.
// Pattern: units × pctA × pctB × value = monthly loss, ×12 = yearly loss.
// Each calculator form carries data-calc and number inputs named
// units, pctA, pctB, value; the result lands in [data-calc-result].
(function () {
  function money(n) {
    return n.toLocaleString('en-US', { style: 'currency', currency: 'USD', maximumFractionDigits: 0 });
  }
  function run(form) {
    var v = function (name) {
      var el = form.querySelector('[name="' + name + '"]');
      var n = parseFloat(el && el.value ? el.value : '0');
      return isNaN(n) ? 0 : n;
    };
    var monthly = v('units') * (v('pctA') / 100) * (v('pctB') / 100) * v('value');
    var out = form.querySelector('[data-calc-result]');
    if (out) {
      out.innerHTML = 'Estimated loss: <span class="amount">' + money(monthly) + '/month</span>' +
        ' &nbsp;·&nbsp; ' + money(monthly * 12) + '/year';
    }
  }
  document.querySelectorAll('form[data-calc]').forEach(function (form) {
    form.addEventListener('input', function () { run(form); });
    form.addEventListener('submit', function (ev) { ev.preventDefault(); run(form); });
    run(form);
  });
})();
