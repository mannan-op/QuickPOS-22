<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
$prefix = home_prefix();
?>
<footer class="site-footer">
  <div class="container">
    <div class="site-footer__grid">
      <div class="site-footer__about">
        <a class="brand brand--light" href="<?= e($prefix) ?>#top" aria-label="QuickPOS back to top">
          <span class="brand__mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" width="32" height="32"><rect width="32" height="32" rx="9" fill="#14b8a6"/><path d="M18.2 5.5 9 18h6.2l-1.4 8.5L23 14h-6.3z" fill="#0b1f2e"/></svg>
          </span>
          <span class="brand__name">Quick<span>POS</span></span>
        </a>
        <p>Billing, stock and customers in one calm screen. Built for shops, cafes and pharmacies that want to serve the next customer faster.</p>
      </div>

      <nav class="site-footer__col" aria-label="Product">
        <h2>Product</h2>
        <ul>
          <li><a href="<?= e($prefix) ?>#features">Features</a></li>
          <li><a href="<?= e($prefix) ?>#pricing">Pricing</a></li>
          <li><a href="<?= e($prefix) ?>#contact">Contact sales</a></li>
        </ul>
      </nav>

      <nav class="site-footer__col" aria-label="Support">
        <h2>Support</h2>
        <ul>
          <li><a href="mailto:hello@quickpos.example">hello@quickpos.example</a></li>
          <li><a href="<?= e($prefix) ?>#contact">Send us a message</a></li>
          <li><a href="<?= e($prefix) ?>#top">Back to top</a></li>
        </ul>
      </nav>

      <div class="site-footer__col">
        <h2>Follow us</h2>
        <ul class="social">
          <li><a href="#" aria-label="QuickPOS on GitHub (placeholder)" title="GitHub (placeholder)">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.34-3.37-1.34-.45-1.15-1.11-1.46-1.11-1.46-.9-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.9.83.09-.64.35-1.08.63-1.33-2.22-.25-4.55-1.11-4.55-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.64 0 0 .84-.27 2.75 1.02a9.5 9.5 0 0 1 5 0c1.91-1.29 2.75-1.02 2.75-1.02.55 1.37.2 2.39.1 2.64.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.69-4.57 4.93.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10 10 0 0 0 12 2z"/></svg></a></li>
          <li><a href="#" aria-label="QuickPOS on LinkedIn (placeholder)" title="LinkedIn (placeholder)">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4V21H3zM9.5 9.75h3.83v1.54h.05c.53-1 1.84-2.05 3.78-2.05 4.04 0 4.79 2.66 4.79 6.1V21h-4v-4.9c0-1.17-.02-2.67-1.63-2.67-1.63 0-1.88 1.27-1.88 2.58V21h-4z"/></svg></a></li>
          <li><a href="#" aria-label="QuickPOS on X (placeholder)" title="X (placeholder)">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M17.75 3h3.07l-6.7 7.66L22 21h-6.17l-4.83-6.32L5.47 21H2.4l7.17-8.2L2 3h6.33l4.37 5.78L17.75 3zm-1.08 16.16h1.7L7.4 4.74H5.58z"/></svg></a></li>
        </ul>
      </div>
    </div>

    <div class="site-footer__bottom">
      <p>&copy; <?= e(date('Y')) ?> QuickPOS. A CS4002 semester project at FAST-NUCES Chiniot-Faisalabad. All rights reserved.</p>
    </div>
  </div>
</footer>
</body>
</html>
