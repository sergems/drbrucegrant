</main>
<section class="site-cta-band"><div class="container site-cta-band-inner"><div><h2>Message Bruce about your first visit.</h2></div><div class="site-cta-actions"><a class="button button-light" href="<?= e($site['booking']) ?>" target="_blank" rel="noopener">Book online <span aria-hidden="true">↗</span></a><a class="button button-ghost-light" href="<?= e(wa_url($site)) ?>" target="_blank" rel="noopener"><?= whatsapp_icon() ?><?= e($site['cell']) ?></a></div></div></section>
<footer class="site-footer">
  <div class="container footer-main">
    <div class="footer-brand">
      <a class="brand brand-light" href="/index.php" aria-label="Dr Bruce Grant home"><img class="brand-logo" src="/assets/dr-bruce-grant-logo-transparent.png" alt="Dr Bruce Grant Chiropractor"></a>
      <p>Precise, hands-on care that treats the whole body, not just the complaint.</p>
      <a class="footer-book-link" href="<?= e($site['booking']) ?>" target="_blank" rel="noopener">Book your first visit <span aria-hidden="true">↗</span></a>
    </div>
    <div class="footer-nav"><a href="/conditions.php">Conditions</a><a href="/how-we-treat.php">How we treat</a><a href="/first-visit.php">Your first visit</a><a href="/about-dr-grant.php">About Dr Grant</a></div>
    <div class="footer-nav footer-contact"><a href="/reviews.php">Reviews</a><a href="/contact.php">Locations &amp; contact</a><a href="tel:<?= e($site['phoneHref']) ?>"><?= e($site['phone']) ?></a><a href="<?= e(wa_url($site)) ?>" target="_blank" rel="noopener"><?= whatsapp_icon() ?><?= e($site['cell']) ?></a></div>
  </div>
  <div class="container footer-bottom"><span>© <?= date('Y') ?> Dr Bruce Grant</span><span>Durban North, KwaZulu-Natal</span><a href="#main-content">Back to top ↑</a></div>
</footer>
<div class="mobile-cta" aria-label="Quick contact actions"><a href="<?= e($site['booking']) ?>" target="_blank" rel="noopener"><span aria-hidden="true">↗</span>Book</a><a href="<?= e(wa_url($site)) ?>" target="_blank" rel="noopener"><?= whatsapp_icon() ?><?= e($site['cell']) ?></a><a href="tel:<?= e($site['phoneHref']) ?>"><span aria-hidden="true">⌕</span>Call</a></div>
<script src="/script.js"></script>
</body>
</html>
