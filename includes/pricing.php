<?php
// Prices in PKR per month. data-monthly / data-annual are read by assets/js/main.js (billing toggle).
$plans = [
    [
        'name' => 'Basic', 'tagline' => 'For a single small shop just getting started.',
        'monthly' => 2999, 'annual' => 2399, 'featured' => false, 'cta' => 'Choose Basic',
        'items' => ['1 register', 'Up to 500 products', 'Daily sales report', 'Email support'],
    ],
    [
        'name' => 'Pro', 'tagline' => 'For busy shops and growing cafes.',
        'monthly' => 7999, 'annual' => 6399, 'featured' => true, 'cta' => 'Choose Pro',
        'items' => ['Up to 5 registers', 'Unlimited products', 'Analytics and profit reports', 'Customer loyalty points', 'Priority chat support'],
    ],
    [
        'name' => 'Enterprise', 'tagline' => 'For chains with many branches.',
        'monthly' => null, 'annual' => null, 'featured' => false, 'cta' => 'Contact sales',
        'items' => ['Unlimited registers and branches', 'Custom integrations', 'Roles and permissions', 'Dedicated account manager'],
    ],
];
?>
<section class="section section--tint" id="pricing" aria-labelledby="pricing-title">
  <div class="container">
    <header class="section__head">
      <p class="eyebrow">Pricing</p>
      <h2 id="pricing-title">Simple plans that grow with your shop</h2>
      <p class="section__lead">Pick a plan, change it any time. No setup fees and no payment details needed to talk to us.</p>

      <div class="billing" role="group" aria-label="Billing period">
        <button type="button" class="billing__btn is-active" data-billing="monthly" aria-pressed="true">Monthly</button>
        <button type="button" class="billing__btn" data-billing="annual" aria-pressed="false">Yearly <span class="badge">Save 20%</span></button>
      </div>
    </header>

    <ul class="plans">
      <?php foreach ($plans as $p): ?>
        <li class="plan<?= $p['featured'] ? ' plan--featured' : '' ?>">
          <?php if ($p['featured']): ?><span class="plan__flag">Most popular</span><?php endif; ?>
          <h3><?= e($p['name']) ?></h3>
          <p class="plan__tag"><?= e($p['tagline']) ?></p>

          <?php if ($p['monthly'] !== null): ?>
            <p class="plan__price" data-monthly="<?= (int) $p['monthly'] ?>" data-annual="<?= (int) $p['annual'] ?>">
              <span class="plan__cur">PKR</span>
              <span class="plan__amount"><?= e(number_format($p['monthly'])) ?></span>
              <span class="plan__per">/ month</span>
            </p>
          <?php else: ?>
            <p class="plan__price plan__price--custom"><span class="plan__amount">Custom</span></p>
          <?php endif; ?>

          <ul class="plan__list">
            <?php foreach ($p['items'] as $item): ?>
              <li>
                <svg viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 10.5l4 4 8-9"/></svg>
                <?= e($item) ?>
              </li>
            <?php endforeach; ?>
          </ul>

          <a class="btn <?= $p['featured'] ? 'btn--primary' : 'btn--outline' ?> btn--block" href="#contact"><?= e($p['cta']) ?><span class="sr-only"> plan</span></a>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="pricing__note">Prices are in Pakistani rupees (PKR), excluding tax. Yearly billing is shown as the monthly equivalent.</p>
  </div>
</section>
