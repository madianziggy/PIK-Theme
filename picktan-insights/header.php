<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://vc.gypo.site/_next/static/css/e3ee1f23b0baf9a3.css">
  <link rel="stylesheet" href="https://vc.gypo.site/_next/static/css/d947155c15d27f54.css">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="siteHeader">
  <div class="site-header__inner">
    <div class="site-header__brand">
      <a href="https://vc.gypo.site/home.html" class="site-logo-link">
        <img src="https://vc.gypo.site/images/logo-white.svg" alt="Picktan Capital Limited" class="site-logo">
      </a>
    </div>

    <nav class="site-header__quicknav" aria-label="Primary">
      <a href="https://vc.gypo.site/platform-overview.html">Investment Platform</a>
      <a href="https://vc.gypo.site/about-us.html">About Us</a>
      <a href="https://login.vc.gypo.site/" target="_blank" rel="noopener">Sign In</a>
      <a href="https://vc.gypo.site/open-account.html" class="btn btn--primary" target="_blank" rel="noopener">Open Account</a>
      <a href="https://vc.gypo.site/connect-with-us.html">Contact Us</a>
    </nav>

    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="siteMenuOverlay" id="menuToggle">
      <span class="menu-toggle__label">Menu</span>
      <span class="menu-toggle__dots" aria-hidden="true">
        <span></span><span></span><span></span><span></span><span></span>
      </span>
    </button>
  </div>
</header>

<div class="site-menu-overlay" id="siteMenuOverlay" hidden>
  <div class="site-menu-overlay__inner">
    <div class="site-menu-overlay__top">
      <a href="https://vc.gypo.site/home.html" class="site-logo-link">
        <img src="https://vc.gypo.site/images/logo-white.svg" alt="Picktan Capital Limited" class="site-logo">
      </a>

      <button class="menu-close" type="button" aria-label="Close menu" id="menuClose">×</button>
    </div>

    <div class="mega-menu">
      <div class="mega-menu__col">
        <h3>Investment Platform</h3>
        <ul>
          <li><a href="https://vc.gypo.site/platform-overview.html">Platform Overview</a></li>
          <li><a href="https://vc.gypo.site/portfolio-tracker.html">Portfolio Tracker</a></li>
          <li><a href="https://vc.gypo.site/open-account.html">Open Account</a></li>
          <li><a href="https://vc.gypo.site/frequently-asked-questions.html">Frequently Asked Questions</a></li>
        </ul>
      </div>

      <div class="mega-menu__col">
        <h3>Financial Products</h3>
        <ul>
          <li><a href="https://vc.gypo.site/stocks-and-shares.html">Stocks and Shares</a></li>
          <li><a href="https://vc.gypo.site/private-equity.html">Private Equity</a></li>
          <li><a href="https://vc.gypo.site/fixed-income-&-bonds.html">Fixed Income &amp; Bonds</a></li>
          <li><a href="https://vc.gypo.site/digital-assets.html">Digital Assets</a></li>
          <li><a href="https://vc.gypo.site/mutual-funds-and-efts.html">Mutual Funds and ETFs</a></li>
        </ul>
      </div>

      <div class="mega-menu__col">
        <h3>Company Overview</h3>
        <ul>
          <li><a href="https://vc.gypo.site/about-us.html">About Us</a></li>
          <li><a href="https://vc.gypo.site/managed-funds.html">Managed funds</a></li>
          <li><a href="https://vc.gypo.site/risk-center.html">Risk Center</a></li>
          <li><a href="https://vc.gypo.site/security-features.html">Security Features</a></li>
          <li><a href="https://vc.gypo.site/connect-with-us.html">Contact Us</a></li>
        </ul>
      </div>

      <div class="mega-menu__col">
        <h3>Legal Policies</h3>
        <ul>
          <li><a href="https://vc.gypo.site/login-support.html">Support</a></li>
          <li><a href="https://vc.gypo.site/trust.html">Trust</a></li>
          <li><a href="https://vc.gypo.site/copyright.html">Copyright</a></li>
          <li><a href="https://vc.gypo.site/privacy-policy.html">Privacy Policy</a></li>
          <li><a href="https://vc.gypo.site/terms-conditions.html">Terms &amp; Conditions</a></li>
        </ul>
      </div>
    </div>
  </div>
</div>
