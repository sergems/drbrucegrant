<?php
require_once __DIR__ . '/includes/site.php';
$pageTitle = 'Real Google Reviews | ' . $site['name'];
$pageDescription = 'Read real Google reviews for Dr Bruce Grant, chiropractor in Durban North. See what patients, athletes and professional colleagues say about their care.';
$activePage = 'reviews.php';
include __DIR__ . '/includes/header.php';
?>


<section class="reviews-library section-pad">
  <div class="container">
    <div class="reviews-page-title">
      <div>
        <p class="reviews-kicker">Real Google reviews</p>
        <h1>Care that patients <em>talk about.</em></h1>
        <p class="reviews-page-lede">Read feedback from people who have worked with Dr Bruce Grant in Durban North. The live Google profile always has the latest activity.</p>
      </div>
      <a class="google-review-summary" href="<?= e($site['googleSearch']) ?>" target="_blank" rel="noopener" aria-label="Open Dr Bruce Grant's Google reviews">
        <?= google_icon() ?>
        <span class="google-summary-copy"><strong>4.9 <span aria-hidden="true">★</span></strong><b>174 Google reviews</b><small>Read the live profile on Google ↗</small></span>
      </a>
    </div>
    <div class="reviews-library-head">
      <div>
        <p class="reviews-kicker">From the Google profile</p>
        <h2>What people say about their care.</h2>
      </div>
      <div class="review-controls" aria-label="Review carousel controls">
        <button class="slider-button" type="button" data-review-prev aria-label="Show previous Google reviews">←</button>
        <button class="slider-button" type="button" data-review-next aria-label="Show next Google reviews">→</button>
      </div>
    </div>

    <div class="reviews-carousel" data-review-carousel tabindex="0" aria-label="Real Google reviews. Hover or focus to pause automatic scrolling.">
      <div class="reviews-carousel-window">
        <div class="reviews-track" data-review-track>
          <?php foreach ($testimonials as $testimonial): ?>
            <article class="review-slide">
              <div class="review-slide-source"><span class="review-source-brand"><?= google_icon() ?><span><strong>Google review</strong><small>Posted on Google</small></span></span><span class="google-stars" aria-label="5 out of 5 stars">★★★★★</span></div>
              <span class="quote-mark" aria-hidden="true">“</span>
              <p><?= e($testimonial['quote']) ?></p>
              <footer><strong><?= e($testimonial['name']) ?></strong><span><?= e($testimonial['role']) ?></span></footer>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="reviews-carousel-meta">
        <p><span aria-hidden="true">●</span> Automatically scrolling · Hover or focus to pause</p>
        <div class="testimonial-dots review-dots" data-review-dots aria-label="Choose a group of Google reviews"></div>
      </div>
    </div>

    <div class="reviews-note">
      <strong>Looking for the latest review?</strong>
      <p>Google reviews can change over time. <a class="text-link link-dark" href="<?= e($site['googleSearch']) ?>" target="_blank" rel="noopener">Open the live Google profile <span aria-hidden="true">↗</span></a> for the newest patient feedback, rating and review count.</p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
