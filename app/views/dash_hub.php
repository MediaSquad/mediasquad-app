<?php
$title = 'Dash — hub';
require __DIR__ . '/_head.php';
$views = $proposalViews ?? 0;
?>
<section class="hero">
  <h1>Today, <span class="grad-text">Amy</span></h1>
  <p class="sub">v1 hub — panels are placeholders while the wiring lands. <a href="/logout">Sign out</a></p>
</section>

<section>
  <div class="grid">
    <div class="card"><h3>Today</h3><p>v1 — wiring in progress. Your daily brief and check-ins will land here.</p></div>
    <div class="card"><h3>Clients</h3><p>v1 — wiring in progress. <a href="https://bannerteam.mediasquad.marketing">Open the Banner Team dashboard →</a></p></div>
    <div class="card"><h3>Proposals</h3><p>Tracked proposal views so far: <strong><?= e((string)$views) ?></strong>. Send links as proposals.mediasquad.marketing/p/&lt;token&gt;.</p></div>
    <div class="card"><h3>Money</h3><p>v1 — wiring in progress. Invoices and the monthly scorecard will land here.</p></div>
  </div>
</section>

<section>
  <h2>Quick links</h2>
  <hr class="rule">
  <ul class="clean">
    <li><a href="https://bannerteam.mediasquad.marketing">Banner Team client dashboard (preview)</a></li>
    <li><a href="https://proposals.mediasquad.marketing/p/sample">Sample tracked proposal</a></li>
    <li><a href="https://work.mediasquad.marketing">Media Squad 2027 site preview</a></li>
    <li><a href="https://squadaiteam.com">Squad AI site</a></li>
  </ul>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
