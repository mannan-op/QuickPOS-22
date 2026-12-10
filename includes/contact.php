<?php
$contact_errors = $contact_errors ?? [];
$contact_old = $contact_old ?? ['name' => '', 'email' => '', 'message' => ''];
$has_errors = $contact_errors !== [];

/** aria / css helper for one field */
$field_attrs = static function (string $field) use ($contact_errors): string {
    return isset($contact_errors[$field])
        ? ' aria-invalid="true" aria-describedby="' . $field . '-error"'
        : '';
};
?>
<section class="section section--light" id="contact" aria-labelledby="contact-title">
  <div class="container contact">
    <div class="contact__info">
      <p class="eyebrow">Contact</p>
      <h2 id="contact-title">Let&rsquo;s set up your counter</h2>
      <p class="section__lead">Tell us about your shop and we&rsquo;ll reply within one business day with a plan and a free demo.</p>
      <ul class="contact__facts">
        <li>
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 7l8.5 6 8.5-6"/></svg>
          <span><strong>Email</strong><br>hello@quickpos.example</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
          <span><strong>Hours</strong><br>Mon&ndash;Sat, 9am&ndash;6pm (PKT)</span>
        </li>
        <li>
          <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
          <span><strong>Office</strong><br>Chiniot-Faisalabad, Pakistan</span>
        </li>
      </ul>
    </div>

    <form class="form" action="contact.php#contact" method="post" novalidate>
      <h3 class="form__title">Send us a message</h3>

      <?php if ($has_errors): ?>
        <div class="alert" role="alert" tabindex="-1" id="form-alert">
          <strong>Please fix the <?= count($contact_errors) === 1 ? 'problem' : count($contact_errors) . ' problems' ?> below and try again.</strong>
        </div>
      <?php endif; ?>

      <div class="field<?= isset($contact_errors['name']) ? ' field--error' : '' ?>">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" autocomplete="name" maxlength="120" required
               value="<?= e($contact_old['name']) ?>"<?= $field_attrs('name') ?>>
        <?php if (isset($contact_errors['name'])): ?><p class="field__error" id="name-error"><?= e($contact_errors['name']) ?></p><?php endif; ?>
      </div>

      <div class="field<?= isset($contact_errors['email']) ? ' field--error' : '' ?>">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" maxlength="300" required
               value="<?= e($contact_old['email']) ?>"<?= $field_attrs('email') ?>>
        <?php if (isset($contact_errors['email'])): ?><p class="field__error" id="email-error"><?= e($contact_errors['email']) ?></p><?php endif; ?>
      </div>

      <div class="field<?= isset($contact_errors['message']) ? ' field--error' : '' ?>">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="5" required<?= $field_attrs('message') ?>><?= e($contact_old['message']) ?></textarea>
        <?php if (isset($contact_errors['message'])): ?><p class="field__error" id="message-error"><?= e($contact_errors['message']) ?></p><?php endif; ?>
        <p class="field__hint"><span id="message-count">0</span> / 1000 characters</p>
      </div>

      <button class="btn btn--primary btn--lg btn--block" type="submit">Send message</button>
    </form>
  </div>
</section>
