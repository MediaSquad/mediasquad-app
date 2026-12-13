<?php
$title = 'Squad AI — your squad of AI agents, ready to join your team';
$brand = 'Squad <span class="grad">AI</span>';
require __DIR__ . '/_head.php';
$sent = flash_get('sent');
?>
<section class="hero">
  <div class="hero-flex">
    <div class="copy">
      <h1>Squad AI — your squad of <span class="grad-text">AI agents</span>, ready to join your team</h1>
      <p class="sub">Built for trades businesses. Your squad answers the calls you'd miss, follows up the leads you'd lose, and keeps reviews and scheduling moving — with a human in the loop, always.</p>
      <p>
        <a class="btn grad" href="<?= e(config()['booking_url']) ?>">Book your free 15-minute evaluation</a>
        <a class="btn ghost" href="/calculator">See what missed calls cost you</a>
      </p>
    </div>
    <div class="hero-face">
      <img src="/ai-amy.php" alt="AI Amy, the face of Squad AI">
      <div class="bubble">Hi, I'm AI Amy — I'm the face.</div>
    </div>
  </div>
</section>

<section>
  <h2>What your squad does</h2>
  <hr class="rule">
  <div class="grid">
    <div class="card"><h3>Missed calls, caught</h3><p>After-hours and overflow calls answered and turned into booked jobs or captured leads — not voicemail.</p></div>
    <div class="card"><h3>Follow-ups that happen</h3><p>Quotes, estimates and no-shows followed up on a schedule, so leads stop going cold.</p></div>
    <div class="card"><h3>Reviews on autopilot</h3><p>Happy customers get asked for a review at the right moment, the way Empire Plumbing's text flow already works.</p></div>
    <div class="card"><h3>Scheduling handled</h3><p>Appointments booked, confirmed and reminded — your calendar fills without phone tag.</p></div>
  </div>
</section>

<section>
  <h2>What are missed calls costing you?</h2>
  <hr class="rule">
  <?php require __DIR__ . '/_calc_missed.php'; ?>
</section>

<section>
  <h2>How working with Squad AI works</h2>
  <hr class="rule">
  <div class="grid">
    <div class="card"><h3>1 · Free evaluation</h3><p>A 15-minute look at where your business leaks calls, leads and hours. No pitch, no pressure.</p></div>
    <div class="card"><h3>2 · The Audit — $1,500</h3><p>A full map of your repeatable work: what to automate, what AI can help with under human approval, and what stays human. This is the only price we publish — everything after is scoped from your Audit.</p></div>
    <div class="card"><h3>3 · Setup Sprint</h3><p>We build your squad: the agents, workflows and guardrails, set up inside your business.</p></div>
    <div class="card"><h3>4 · Managed Retainer</h3><p>We run and tune your squad month to month, with reporting you can actually read.</p></div>
    <div class="card"><h3>Workshops</h3><p>Hands-on training so your own team can work with AI confidently.</p></div>
    <div class="card"><h3>Fractional CMO</h3><p>Senior marketing leadership for businesses that need the whole function led, not just tools installed.</p></div>
  </div>
  <p class="small">One client per trade per region — territory protection. When your competitor calls, we say no.</p>
</section>

<section>
  <h2>Backed by Media Squad Marketing</h2>
  <hr class="rule">
  <p>Squad AI is the AI practice of Media Squad Marketing — a full-stack marketing practice rated <strong>5.0 stars on Google</strong>, led by Amy Oman. The AI is new. The marketing judgment behind it isn't.</p>
  <p style="margin-top:14px"><a class="btn ghost" href="https://work.mediasquad.marketing">Visit Media Squad Marketing</a></p>
</section>

<section>
  <h2>From the blog</h2>
  <hr class="rule">
  <?php $teaser = blog_posts('squad')[0] ?? null; ?>
  <?php if ($teaser !== null): ?>
  <div class="card">
    <h3><a href="/blog/<?= e((string)$teaser['slug']) ?>"><?= e((string)$teaser['title']) ?></a></h3>
    <p><?= e((string)$teaser['excerpt']) ?></p>
    <p><a href="/blog">More from the blog →</a></p>
  </div>
  <?php else: ?>
  <p>Plain-English notes on missed calls and follow-up — <a href="/blog">read the blog</a>.</p>
  <?php endif; ?>
</section>

<section>
  <h2>Start with the free evaluation</h2>
  <hr class="rule">
  <?php if ($sent): ?><div class="notice">Thank you — your request is in. Amy will get back to you shortly. Want a time now? <a href="<?= e(config()['booking_url']) ?>">Grab a slot here</a>.</div><?php endif; ?>
  <form class="lead" method="post" action="/">
    <label>Your name <input name="name" required></label>
    <label>Business name <input name="business" required></label>
    <label>Phone <input name="phone" type="tel"></label>
    <label>Email <input name="email" type="email" required></label>
    <label>Trade
      <select name="trade">
        <option>Plumbing</option><option>HVAC</option><option>Electrical</option><option>Other trade</option>
      </select>
    </label>
    <label>What eats your time? <textarea name="message"></textarea></label>
    <button class="btn grad" type="submit">Request my evaluation</button>
  </form>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
