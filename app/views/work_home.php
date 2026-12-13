<?php
$title = 'Media Squad Marketing — Built for Modern Marketing';
$brand = 'Agentic <span class="grad">Media Squad</span>';
$previewBadge = true;
require __DIR__ . '/_head.php';
$levels = [
    1 => ['Focus: one channel, done properly', 'A single service at full quality — e.g. Local SEO foundations or one social channel.', 'Counts: the one agreed channel, reporting monthly.', 'Doesn\'t count: extra channels, ads management, or AI systems — those are higher levels.'],
    2 => ['Focus: two channels that feed each other', 'E.g. Local SEO + review engine, or social + email basics.', 'Counts: both agreed channels, one combined report.', 'Doesn\'t count: paid ads, automations, or strategy leadership.'],
    3 => ['Focus: a working growth system', 'Channels plus the connective tissue: tracking, follow-up flows, content engine.', 'Counts: system build + monthly running and reporting.', 'Doesn\'t count: full AI agent builds or CMO-level leadership.'],
    4 => ['Focus: system + AI leverage', 'Everything in Level 3 plus AI workflows and agents working under human approval.', 'Counts: agent builds scoped in writing, training for your team.', 'Doesn\'t count: unlimited requests — hours are capped and stated.'],
    5 => ['Focus: the whole function, led', 'Fractional CMO territory: strategy, team direction, every channel accountable to one plan.', 'Counts: leadership, planning, and execution oversight in one capped block.', 'Doesn\'t count: being on call 24/7 — boundaries are part of the deal.'],
];
?>
<section class="hero">
  <?php if (empty($__isPublic)): ?><span class="badge preview">Preview — this site replaces mediasquad.marketing at go-live</span><?php endif; ?>
  <h1>Fractional CMO, <span class="grad-text">first</span></h1>
  <p class="sub">Media Squad is a full-stack marketing practice — technical, digital and creative — led by Amy Oman, 28+ years in marketing. The flagship offer is Fractional CMO leadership; everything else plugs into it.</p>
  <p><a class="btn grad" href="<?= e(config()['booking_url']) ?>">Book a Google Meet</a> <a class="btn ghost" href="https://squadaiteam.com">Meet Squad AI — our AI practice</a></p>
</section>

<section>
  <h2>What we do</h2>
  <hr class="rule">
  <div class="grid">
    <div class="card"><h3>Get Found — all the AOs</h3><p>SEO, Local SEO, AEO and GEO: get found on Google, and get found on ChatGPT. The defining service of 2027 — search is now an answer, and your business needs to be in it.</p></div>
    <div class="card"><h3>2027 AI Business Consultation</h3><p>No AI plan yet? We find your repeatable work, build the automations worth building, and hand you a roadmap for the rest. Delivered by Squad AI.</p></div>
    <div class="card"><h3>Social Media Packages</h3><p>Strategy-led social that supports the plan — not daily posting for its own sake.</p></div>
    <div class="card"><h3>Fractional CMO</h3><p>One capped block of senior leadership covering every marketing bucket, scoped in writing.</p></div>
  </div>
</section>

<section>
  <h2>Levels 1–5 — depth set by budget</h2>
  <hr class="rule">
  <p class="small">Every engagement is a level. The level is set by your budget and your cost per customer — and each level states plainly what counts and what doesn't, so nobody expects an AI phone agent from a local SEO package.</p>
  <div class="grid">
    <?php foreach ($levels as $n => $L): ?>
    <div class="card">
      <h3>Level <?= $n ?></h3>
      <p><strong><?= e($L[0]) ?></strong></p>
      <p><?= e($L[1]) ?></p>
      <p><?= e($L[2]) ?></p>
      <p class="not-included"><?= e($L[3]) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section>
  <h2>What are lost leads costing you?</h2>
  <hr class="rule">
  <form class="calc card" data-calc>
    <label>Leads / inquiries per month
      <input type="number" name="units" value="100" min="0">
    </label>
    <label>% that never get a proper follow-up
      <input type="number" name="pctA" value="35" min="0" max="100">
    </label>
    <label>% of those who would have become customers
      <input type="number" name="pctB" value="25" min="0" max="100">
    </label>
    <label>Average customer value ($)
      <input type="number" name="value" value="800" min="0">
    </label>
    <p class="result" data-calc-result>Estimated loss: —</p>
  </form>
</section>

<section>
  <h2>Rated 5.0 stars on Google</h2>
  <hr class="rule">
  <div class="grid">
    <div class="card"><p>"Amy got me on the map. Before her none of my social media efforts really went anywhere... I would give her 6 stars if I could. She is the real deal and worth every penny."</p><p class="small">— JoAnne Jones · Posted on Google</p></div>
    <div class="card"><p>"I hired Media Squad to revamp my entire website & create a social media presence on IG that previously didn't exist... Amy's follow-through & attention to detail is second to none."</p><p class="small">— LF Development LLC · Posted on Google</p></div>
    <div class="card"><p>"Media Squad has been absolutely great for us. They are experts that definitely know how to increase the visibility of our business."</p><p class="small">— Daniel Stevens · Posted on Google</p></div>
    <div class="card"><p>"Amy Oman and the Media Squad team are beyond professional... She gave me white glove service for my events, sent reports and showed serious results. She is a gem!"</p><p class="small">— Sally Golan · Posted on Google</p></div>
  </div>
</section>

<section>
  <h2>From the blog</h2>
  <hr class="rule">
  <?php $teaser = blog_posts('work')[0] ?? null; ?>
  <?php if ($teaser !== null): ?>
  <div class="card">
    <h3><a href="/blog/<?= e((string)$teaser['slug']) ?>"><?= e((string)$teaser['title']) ?></a></h3>
    <p><?= e((string)$teaser['excerpt']) ?></p>
    <p><a href="/blog">More from the blog →</a></p>
  </div>
  <?php else: ?>
  <p>Plain-English notes on getting found — on Google and on ChatGPT. <a href="/blog">Read the blog</a>.</p>
  <?php endif; ?>
</section>

<section>
  <h2>Brands Amy has worked with</h2>
  <hr class="rule">
  <p>Banner Team at Compass · Empire Plumbing · Pamplemousse on the Bay · InList · Cone Amore · Details Paint Co · and a decade of Media Squad client work across real estate, trades, hospitality and brands.</p>
  <p style="margin-top:14px"><a class="btn grad" href="<?= e(config()['booking_url']) ?>">Book a Google Meet</a></p>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
