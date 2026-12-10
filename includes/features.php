<?php
$features = [
    [
        'title' => 'Inventory',
        'text'  => 'Live stock counts across every counter, low-stock alerts and barcode scanning keep your shelves full and your records honest.',
        'icon'  => '<path d="M3 8l9-5 9 5v8l-9 5-9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
    ],
    [
        'title' => 'Analytics',
        'text'  => 'See best sellers, peak hours and daily profit at a glance. Clear reports, no spreadsheet gymnastics.',
        'icon'  => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/><path d="M4 10l6-6 6 9" opacity=".5"/>',
    ],
    [
        'title' => 'Customers',
        'text'  => 'Save customer details, track purchase history and reward regulars with loyalty points and quick repeat orders.',
        'icon'  => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18.5 14.2A6.5 6.5 0 0 1 21.5 20"/>',
    ],
    [
        'title' => 'Integrations',
        'text'  => 'Connect card terminals, receipt printers, accounting tools and your online store, so data flows where it should.',
        'icon'  => '<path d="M9 7V3M15 7V3M7 7h10v4a5 5 0 0 1-10 0z"/><path d="M12 16v5"/>',
    ],
];
?>
<section class="section section--light" id="features" aria-labelledby="features-title">
  <div class="container">
    <header class="section__head">
      <p class="eyebrow">Features</p>
      <h2 id="features-title">Everything the counter needs, nothing it doesn&rsquo;t</h2>
      <p class="section__lead">Four tools that work together from the first sale to the end-of-day report.</p>
    </header>

    <ul class="cards">
      <?php foreach ($features as $i => $f): ?>
        <li class="card">
          <span class="card__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?= $f['icon'] ?></svg>
          </span>
          <h3><?= e($f['title']) ?></h3>
          <p><?= e($f['text']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
