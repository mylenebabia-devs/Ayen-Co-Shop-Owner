  </main>
</div>

<footer class="site-foot" aria-label="Ayen and Co. footer">
  <div class="footer-brand">
    <div class="footer-brand-mark" aria-hidden="true">
      <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M22 34H78C81 34 83 36 84 40L94 82C96 89 92 93 85 93H15C8 93 4 89 6 82L16 40C17 36 19 34 22 34Z"
              stroke="currentColor" stroke-width="3.2" stroke-linejoin="round"/>
        <path d="M34 35V24C34 11 41 5 50 5C59 5 66 11 66 24V35"
              stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/>
        <path d="M44 62C47 65 53 65 56 62"
              stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
      </svg>
    </div>
    <span class="footer-brand-divider" aria-hidden="true"></span>
    <div class="footer-brand-copy">
      <strong>Ayen <span>&amp;</span> Co.</strong>
      <small><?= e(SHOP_SLOGAN) ?></small>
      <span class="footer-flourish" aria-hidden="true"><i></i>✦<i></i></span>
    </div>
  </div>

  <div class="footer-links">
    <h2>Quick Links</h2>
    <nav aria-label="Footer navigation">
      <a href="index.php#shop-story">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5M5.5 9v11h13V9M9 20v-6h6v6"/></svg>
        <span>About the Shop</span>
      </a>
      <a href="index.php#bagCarousel">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h16l1 13H3L4 8Z"/><path d="M8 8V6a4 4 0 0 1 8 0v2"/></svg>
        <span>Featured Bags</span>
      </a>
      <a href="mailto:mylenesalise17@gmail.com">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
        <span>mylenesalise17@gmail.com</span>
      </a>
    </nav>
  </div>

  <div class="footer-meta" aria-label="Owner and copyright information">
    <p class="footer-meta-row footer-created">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg>
      <span>Created by: <strong>Mylene Salise Babia</strong></span>
    </p>
    <p class="footer-meta-row footer-system">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
      <span>Boutique Management System</span>
    </p>
    <p class="footer-meta-row footer-copyright">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M15.5 8.5a4.5 4.5 0 1 0 0 7"/></svg>
      <small>&copy; <?= date('Y') ?> Ayen &amp; Co. All Rights Reserved.</small>
    </p>
  </div>
</footer>

<?php if (!empty($_SESSION['flash'])): ?>
<div class="modal-back" id="flashModal">
  <div class="modal" role="dialog" aria-modal="true">
    <div class="check">✓</div>
    <h3><?= e($_SESSION['flash']) ?></h3>
    <button class="btn primary" id="flashOk" type="button">OK</button>
  </div>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<script src="assets/js/app.js?v=20261031-footer1"></script>
</body>
</html>
