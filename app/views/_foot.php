<hr class="rule">
<footer class="site">
  <?php if (!empty($mainNav)): ?>
  <p><?= $footerNote ?? '© 2027 Media Squad Marketing · Media Squad LLC · Working with clients across the USA' ?></p>
  <nav>
    <a href="#cmo">Fractional CMO</a>
    <a href="#get-found">Get Found</a>
    <a href="#ai-plan">2027 AI Plan</a>
    <a href="<?= e(config()['booking_url']) ?>">Book a call</a>
  </nav>
  <p class="small">Agentic Marketing Squad · Technical. Digital. Creative.</p>
  <?php else: ?>
  <p><?= $footerNote ?? 'Media Squad Marketing · Squad AI' ?> · <a href="https://squadaiteam.com">Squad AI</a> · <a href="https://mediasquad.marketing">Media Squad Marketing</a> · <a href="/blog">Blog</a> · <a href="<?= e(config()['booking_url']) ?>">Book a Google Meet</a></p>
  <?php endif; ?>
</footer>
</div>
<script src="/assets/calc.js"></script>
</body>
</html>
