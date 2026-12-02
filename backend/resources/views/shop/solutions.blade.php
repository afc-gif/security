<!DOCTYPE html>
<html lang="en">
<head>
  @php
    $canonicalUrl = url('/solutions');
    $seoTitle = 'Security Products, CCTV, Solar & Access Control Solutions | ARTSCI Nigeria';
    $seoDescription = 'Browse ARTSCI security and power products including CCTV systems, solar power equipment, access control devices, perimeter security, and smart automation solutions in Nigeria.';
    $seoImage = asset('images/survelliance.webp');
    $seoSchema = [
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'CollectionPage',
          '@id' => $canonicalUrl . '#collection',
          'url' => $canonicalUrl,
          'name' => $seoTitle,
          'description' => $seoDescription,
          'isPartOf' => [
            '@id' => url('/') . '#website',
          ],
          'about' => [
            ['@type' => 'Thing', 'name' => 'CCTV systems'],
            ['@type' => 'Thing', 'name' => 'Solar power systems'],
            ['@type' => 'Thing', 'name' => 'Access control systems'],
            ['@type' => 'Thing', 'name' => 'Perimeter security'],
            ['@type' => 'Thing', 'name' => 'Smart automation'],
          ],
        ],
        [
          '@type' => 'BreadcrumbList',
          'itemListElement' => [
            [
              '@type' => 'ListItem',
              'position' => 1,
              'name' => 'Home',
              'item' => url('/'),
            ],
            [
              '@type' => 'ListItem',
              'position' => 2,
              'name' => 'Solutions',
              'item' => $canonicalUrl,
            ],
          ],
        ],
      ],
    ];
  @endphp
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $seoTitle }}</title>
  <meta name="description" content="{{ $seoDescription }}">
  <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
  <link rel="canonical" href="{{ $canonicalUrl }}">
  <meta property="og:locale" content="en_NG">
  <meta property="og:type" content="website">
  <meta property="og:title" content="{{ $seoTitle }}">
  <meta property="og:description" content="{{ $seoDescription }}">
  <meta property="og:url" content="{{ $canonicalUrl }}">
  <meta property="og:site_name" content="ARTSCI Security & Power Solutions">
  <meta property="og:image" content="{{ $seoImage }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $seoTitle }}">
  <meta name="twitter:description" content="{{ $seoDescription }}">
  <meta name="twitter:image" content="{{ $seoImage }}">
  <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('modern-design.css') }}">
  <script type="application/ld+json">{!! json_encode($seoSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
  <style>
    /* ============================================
       SOLUTIONS PAGE SPECIFIC STYLES
       ============================================ */

    .solutions-hero {
      margin-top: 60px;
      padding: 60px 24px;
      background: linear-gradient(135deg, var(--primary-blue), #0285C2);
      color: var(--white);
      text-align: center;
    }

    .solutions-hero h1 {
      font-size: clamp(32px, 5vw, 48px);
      font-weight: 900;
      margin-bottom: 12px;
    }

    .solutions-hero p {
      font-size: 16px;
      opacity: 0.95;
      max-width: 600px;
      margin: 0 auto;
    }

    .solution-nav {
      position: sticky;
      top: 60px;
      background: var(--white);
      border-bottom: 1px solid var(--border-color);
      z-index: 100;
      box-shadow: var(--shadow-sm);
      width: 100%;
      box-sizing: border-box;
      overflow-x: hidden;
    }

    .solution-nav-menu {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
      display: flex;
      gap: 8px;
      overflow-x: auto;
      scroll-behavior: smooth;
      width: 100%;
      box-sizing: border-box;
    }

    .solution-nav-menu::-webkit-scrollbar {
      height: 4px;
    }

    .solution-nav-menu::-webkit-scrollbar-track {
      background: transparent;
    }

    .solution-nav-menu::-webkit-scrollbar-thumb {
      background: var(--primary-blue);
      border-radius: 2px;
    }

    #category-nav {
      display: flex;
      gap: 8px;
    }

    .solution-nav-item {
      padding: 12px 20px;
      white-space: nowrap;
      font-weight: 600;
      color: var(--gray-medium);
      cursor: pointer;
      border-bottom: 3px solid transparent;
      transition: var(--transition);
      font-size: 14px;
    }

    .solution-nav-item:hover,
    .solution-nav-item.active {
      color: var(--primary-blue);
      border-bottom-color: var(--primary-blue);
    }

    .solution-section {
      scroll-margin-top: 180px;
      width: 100%;
      box-sizing: border-box;
      overflow-x: hidden;
    }

    .solution-section-header {
      padding: 60px 24px 40px;
      background: linear-gradient(135deg, #f5f9ff 0%, #fffbf0 100%);
      border-bottom: 2px solid var(--border-color);
      width: 100%;
      box-sizing: border-box;
    }

    .solution-section-header h2 {
      font-size: clamp(28px, 4vw, 40px);
      font-weight: 900;
      color: var(--dark);
      margin-bottom: 12px;
    }

    .solution-section-header p {
      font-size: 16px;
      color: var(--gray-medium);
      max-width: 700px;
    }

    .category-section {
      margin-bottom: 80px;
      scroll-margin-top: 180px;
    }

    .category-header {
      padding: 40px 0 30px;
      border-bottom: 3px solid var(--primary-blue);
      margin-bottom: 40px;
    }

    .category-header h2 {
      font-size: clamp(24px, 3vw, 36px);
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .category-header p {
      font-size: 14px;
      color: var(--gray-medium);
      font-weight: 500;
    }

    .products-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 24px;
      padding: 60px 0;
      width: 100%;
      box-sizing: border-box;
      overflow-x: hidden;
    }

    .product-card {
      background: var(--white);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      overflow: hidden;
      transition: var(--transition);
      display: flex;
      flex-direction: column;
      height: 100%;
      box-shadow: var(--shadow-sm);
    }

    .product-card:hover {
      border-color: var(--primary-blue);
      box-shadow: var(--shadow-lg);
      transform: translateY(-8px);
    }

    .product-image {
      width: 100%;
      height: 240px;
      overflow: hidden;
      background: var(--gray-light);
    }

    .product-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .product-card:hover .product-image img {
      transform: scale(1.05);
    }

    .product-info {
      padding: 20px;
      display: flex;
      flex-direction: column;
      flex-grow: 1;
    }

    .product-name {
      font-size: 16px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 10px;
      line-height: 1.4;
    }

    .product-description {
      font-size: 13px;
      color: var(--gray-medium);
      margin-bottom: 12px;
      line-height: 1.6;
      flex-grow: 1;
    }

    .product-specs {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-bottom: 14px;
    }

    .product-specs span {
      font-size: 11px;
      background: rgba(3, 169, 244, 0.1);
      color: var(--primary-blue);
      padding: 4px 10px;
      border-radius: 4px;
      font-weight: 500;
    }

    .product-price {
      font-size: 20px;
      font-weight: 700;
      color: var(--primary-blue);
      margin-bottom: 12px;
    }

    .product-card .btn {
      width: 100%;
      padding: 10px 16px;
      font-size: 13px;
      font-weight: 600;
      border-radius: 8px;
      cursor: pointer;
      transition: var(--transition);
    }

    .add-to-cart {
      background: var(--primary-blue);
      color: var(--white);
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      position: relative;
      overflow: hidden;
    }

    .add-to-cart::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255, 255, 255, 0.3);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.5s, height 0.5s;
    }

    .add-to-cart:hover {
      background: #0285C2;
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(3, 169, 244, 0.3);
    }

    .add-to-cart:active::before {
      width: 300px;
      height: 300px;
    }

    /* Cart notification */
    .cart-notification {
      position: fixed;
      top: 80px;
      right: 20px;
      background: var(--success);
      color: var(--white);
      padding: 14px 20px;
      border-radius: 8px;
      box-shadow: var(--shadow-lg);
      opacity: 0;
      transform: translateY(-20px);
      transition: all 0.3s ease;
      z-index: 200;
      font-size: 13px;
      font-weight: 600;
    }

    .cart-notification.show {
      opacity: 1;
      transform: translateY(0);
    }

    /* CTA Section */
    .cta-premium {
      background: linear-gradient(135deg, var(--primary-blue), #0285C2);
      color: var(--white);
      padding: 60px 24px;
      text-align: center;
    }

    .cta-content h2 {
      font-size: clamp(28px, 4vw, 40px);
      font-weight: 900;
      margin-bottom: 12px;
    }

    .cta-content p {
      font-size: 16px;
      margin-bottom: 30px;
      opacity: 0.95;
    }

    .cta-actions {
      display: flex;
      gap: 16px;
      justify-content: center;
      flex-wrap: wrap;
    }

    /* ============================================
       RESPONSIVE DESIGN - SOLUTIONS PAGE
       ============================================ */

    @media (max-width: 1024px) {
      .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        padding: 40px 0;
      }
    }

    @media (max-width: 768px) {
      .solutions-hero {
        padding: 40px 24px;
      }

      .solutions-hero h1 {
        font-size: 28px;
      }

      .solution-nav-menu {
        gap: 0;
        padding: 0;
      }

      .solution-nav-item {
        padding: 12px 16px;
        font-size: 12px;
      }

      .solution-section-header {
        padding: 40px 24px;
      }

      .solution-section-header h2 {
        font-size: 24px;
      }

      .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 16px;
        padding: 40px 0;
      }

      .product-image {
        height: 200px;
      }

      .product-info {
        padding: 16px;
      }

      .product-name {
        font-size: 14px;
      }

      .product-price {
        font-size: 18px;
      }
    }

    @media (max-width: 480px) {
      .solutions-hero {
        padding: 30px 16px;
        margin-top: 80px;
      }

      .solutions-hero h1 {
        font-size: 24px;
      }

      .solutions-hero p {
        font-size: 14px;
      }

      .solution-nav {
        top: 60px;
      }

      .solution-nav-item {
        padding: 10px 12px;
        font-size: 11px;
      }

      .solution-section-header {
        padding: 30px 16px;
      }

      .solution-section-header h2 {
        font-size: 20px;
      }

      .solution-section-header p {
        font-size: 14px;
      }

      .products-grid {
        grid-template-columns: 1fr;
        gap: 14px;
        padding: 30px 0;
      }

      .product-image {
        height: 180px;
      }

      .product-info {
        padding: 14px;
      }

      .product-name {
        font-size: 13px;
        margin-bottom: 8px;
      }

      .product-description {
        font-size: 12px;
        margin-bottom: 10px;
      }

      .product-specs {
        margin-bottom: 10px;
        gap: 6px;
      }

      .product-specs span {
        font-size: 10px;
        padding: 3px 8px;
      }

      .product-price {
        font-size: 16px;
        margin-bottom: 10px;
      }

      .product-card .btn {
        padding: 8px 12px;
        font-size: 12px;
      }

      .cart-notification {
        left: 20px;
        right: 20px;
        top: 70px;
      }

      .cta-content h2 {
        font-size: 24px;
      }

      .cta-actions {
        flex-direction: column;
      }

      .cta-actions .btn {
        width: 100%;
      }
    }

    /* Compact storefront scale across desktop, tablet, and mobile. */
    .solutions-hero {
      margin-top: 64px;
      padding: 34px 20px;
    }

    .solutions-hero h1 {
      font-size: clamp(24px, 3vw, 34px);
      margin-bottom: 6px;
    }

    .solutions-hero p {
      font-size: 14px;
      line-height: 1.5;
    }

    .solution-nav-menu {
      padding: 0 20px;
      gap: 4px;
    }

    .solution-nav-item {
      padding: 10px 13px;
      font-size: 12px;
    }

    .solution-section-header {
      padding: 28px 20px 24px;
    }

    .solution-section-header h2 {
      font-size: clamp(20px, 2.4vw, 28px);
      margin-bottom: 5px;
    }

    .solution-section-header p {
      font-size: 13px;
      line-height: 1.5;
    }

    .category-section {
      margin-bottom: 38px;
      scroll-margin-top: 130px;
    }

    .category-header {
      padding: 22px 0 12px;
      border-bottom-width: 2px;
      margin-bottom: 16px;
    }

    .category-header h2 {
      font-size: clamp(18px, 2vw, 24px);
      gap: 8px;
      margin-bottom: 3px;
    }

    .category-header p {
      font-size: 12px;
    }

    .products-grid {
      grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
      gap: 16px;
      padding: 8px 0 24px;
    }

    .product-card {
      border-radius: 10px;
      transform: none;
    }

    .product-card:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-md);
    }

    .product-image {
      height: 132px;
    }

    .product-image img {
      object-fit: contain;
      padding: 8px;
    }

    .product-info {
      padding: 13px;
    }

    .product-name {
      font-size: 14px;
      line-height: 1.35;
      margin-bottom: 6px;
      display: -webkit-box;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 2;
      line-clamp: 2;
      overflow: hidden;
      min-height: 38px;
    }

    .product-description {
      font-size: 12px;
      line-height: 1.45;
      margin-bottom: 9px;
      display: -webkit-box;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 2;
      line-clamp: 2;
      overflow: hidden;
      min-height: 34px;
    }

    .product-specs {
      gap: 5px;
      margin-bottom: 9px;
    }

    .product-specs span {
      font-size: 10px;
      padding: 3px 7px;
    }

    .product-price {
      font-size: 17px;
      margin-bottom: 9px;
    }

    .product-card .btn {
      min-height: 38px;
      padding: 8px 10px;
      font-size: 12px;
    }

    .cta-premium {
      padding: 38px 20px;
    }

    .cta-content h2 {
      font-size: clamp(21px, 3vw, 30px);
      margin-bottom: 7px;
    }

    .cta-content p {
      font-size: 14px;
      margin-bottom: 18px;
    }

    @media (max-width: 768px) {
      .solutions-hero {
        margin-top: 64px;
        padding: 28px 18px;
      }

      .solution-nav-menu {
        padding: 0 14px;
      }

      .solution-nav-item {
        padding: 9px 11px;
        font-size: 11px;
      }

      .solution-section-header {
        padding: 24px 18px 20px;
      }

      .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
        gap: 12px;
        padding-bottom: 20px;
      }

      .product-image {
        height: 118px;
      }

      .product-info {
        padding: 11px;
      }
    }

    @media (max-width: 480px) {
      .solutions-hero {
        margin-top: 76px;
        padding: 22px 16px;
      }

      .solutions-hero h1 {
        font-size: 23px;
      }

      .solutions-hero p {
        font-size: 12px;
      }

      .solution-section-header {
        padding: 20px 16px 16px;
      }

      .solution-section-header h2 {
        font-size: 19px;
      }

      .solution-section-header p {
        font-size: 12px;
      }

      .category-section {
        margin-bottom: 28px;
      }

      .category-header {
        padding: 17px 0 10px;
        margin-bottom: 12px;
      }

      .category-header h2 {
        font-size: 18px;
      }

      .products-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        padding: 4px 0 16px;
      }

      .product-image {
        height: 96px;
      }

      .product-image img {
        padding: 5px;
      }

      .product-info {
        padding: 9px;
      }

      .product-name {
        font-size: 12px;
        min-height: 33px;
        margin-bottom: 4px;
      }

      .product-description {
        font-size: 10px;
        min-height: 29px;
        margin-bottom: 7px;
      }

      .product-specs {
        gap: 4px;
        margin-bottom: 7px;
      }

      .product-specs span {
        font-size: 9px;
        padding: 2px 5px;
      }

      .product-price {
        font-size: 14px;
        margin-bottom: 7px;
      }

      .product-card .btn {
        min-height: 34px;
        padding: 7px 5px;
        font-size: 10px;
      }

      .stock-badge {
        padding: 3px 6px;
        font-size: 10px;
      }

      .cta-premium {
        padding: 30px 16px;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="nav-container">
      <div class="nav-logo">
        <img src="{{ asset('Artsci Logo REAL 1.webp') }}" alt="ARTSCI" class="logo-img">
        <span class="brand-name">ARTSCI</span>
      </div>
      <ul class="nav-menu">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="#cctv">CCTV</a></li>
        <li><a href="#solar">Solar</a></li>
        <li><a href="#access">Access</a></li>
        <li><a href="{{ route('home') }}#contact" class="cta-nav">Get Started</a></li>
      </ul>
      <button class="nav-toggle" aria-label="Toggle menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>

  <!-- Solutions Hero -->
  <section class="solutions-hero">
    <div class="container">
      <h1>Enterprise Solutions</h1>
      <p>Comprehensive security and power systems tailored to your enterprise infrastructure</p>
    </div>
  </section>

  <!-- Solutions Navigation -->
  <nav class="solution-nav">
    <div class="solution-nav-menu">
      <a href="#all-products" class="solution-nav-item active">All Products</a>
      <div id="category-nav"></div>
    </div>
  </nav>

  <!-- Products Section - Loaded from Database by Category -->
  <section class="solution-section" id="all-products">
    <div class="solution-section-header">
      <div class="container">
        <h2>📦 Our Products</h2>
        <p>All products are loaded from our database in real-time. Check back frequently for new items!</p>
      </div>
    </div>
    <div id="products-by-category" class="container">
      <!-- Categories and products loaded dynamically -->
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-premium">
    <div class="container">
      <div class="cta-content">
        <h2>Ready to Secure Your Enterprise?</h2>
        <p>Contact our security experts for a free consultation and custom quote</p>
        <div class="cta-actions">
          <a href="tel:+2349160450776" class="btn btn-primary">Call: 09160450776</a>
          <a href="mailto:support@artsci.com.ng" class="btn btn-primary">Email Us</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <div class="footer-logo-section">
          <img src="{{ asset('Artsci Logo REAL 1.webp') }}" alt="ARTSCI Logo" class="footer-logo">
          <div>
            <h3>ARTSCI</h3>
            <p>Enterprise Security & Power Solutions Since 2015</p>
          </div>
        </div>
      </div>

      <div class="footer-divider"></div>

      <div class="footer-middle">
        <div class="footer-column">
          <h4>Solutions</h4>
          <a href="{{ route('solutions.index') }}#products">All Products</a>
        </div>

        <div class="footer-column">
          <h4>Company</h4>
          <a href="{{ route('home') }}#why-artsci">About Us</a>
          <a href="{{ route('home') }}#solutions">Our Services</a>
          <a href="{{ route('home') }}#partners">Our Partners</a>
          <a href="{{ route('home') }}#contact">Contact Us</a>
          <a href="#">Privacy Policy</a>
          <a href="#">Terms & Conditions</a>
        </div>

        <div class="footer-column">
          <h4>Contact</h4>
          <div class="footer-contact">
            <div class="contact-method">
              <span class="method-icon"><i class="fas fa-phone"></i></span>
              <div>
                <div class="method-label">Phone</div>
                <a href="tel:+2349160450776">09160450776</a>
              </div>
            </div>
            <div class="contact-method">
              <span class="method-icon"><i class="fas fa-envelope"></i></span>
              <div>
                <div class="method-label">Email</div>
                <a href="mailto:support@artsci.com.ng">support@artsci.com.ng</a>
              </div>
            </div>
            <div class="contact-method">
              <span class="method-icon"><i class="fab fa-instagram"></i></span>
              <div>
                <div class="method-label">Instagram</div>
                <a href="https://instagram.com/artsci_official">@artsci_official</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="footer-divider"></div>

      <div class="footer-bottom">
        <p>&copy; 2025 ARTSCI Security & Power Solutions. All rights reserved.</p>
        <p class="tagline">Fortress-Level Power, Security And Protection</p>
      </div>
    </div>
  </footer>

  <!-- Cart Notification -->
  <div class="cart-notification" id="cartNotification">
    <i class="fas fa-check-circle"></i> Item added to cart!
  </div>

  <script src="modern-interactions.js"></script>
  <script>
    // Add to Cart functionality
    document.querySelectorAll('.add-to-cart').forEach(btn => {
      btn.addEventListener('click', function(e) {
        e.preventDefault();
        const productCard = this.closest('.product-card');
        const productName = productCard.querySelector('.product-name').textContent;
        const productPrice = productCard.querySelector('.product-price').textContent;
        
        // Show notification
        const notification = document.getElementById('cartNotification');
        notification.innerHTML = `<i class="fas fa-check-circle"></i> ${productName} added to cart!`;
        notification.classList.add('show');
        
        // Hide after 3 seconds
        setTimeout(() => {
          notification.classList.remove('show');
        }, 3000);
      });
    });

    // Solution Navigation Active State
    const solutionNavItems = document.querySelectorAll('.solution-nav-item');
    const solutionSections = document.querySelectorAll('.solution-section');

    window.addEventListener('scroll', () => {
      let current = '';
      solutionSections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (window.scrollY >= sectionTop - 200) {
          current = section.getAttribute('id');
        }
      });

      solutionNavItems.forEach(item => {
        item.classList.remove('active');
        if (item.getAttribute('href').slice(1) === current) {
          item.classList.add('active');
        }
      });
    });
  </script>

  <!-- Floating Cart Icon -->
  <div class="floating-cart" id="floatingCart">
    <button class="cart-button" id="cartButton">
      <i class="fas fa-shopping-cart"></i>
      <span class="cart-count" id="cartCount">0</span>
    </button>
  </div>

  <!-- Cart Modal -->
  <div class="cart-modal" id="cartModal">
    <div class="cart-modal-content">
      <div class="cart-header">
        <h2>Shopping Cart</h2>
        <button class="close-cart" id="closeCart">&times;</button>
      </div>

      <div class="cart-items" id="cartItems">
        <div class="empty-cart">
          <i class="fas fa-shopping-bag"></i>
          <p>Your cart is empty</p>
        </div>
      </div>

      <div class="cart-summary" id="cartSummary" style="display: none;">
        <div class="summary-item">
          <span>Subtotal:</span>
          <span id="subtotal">₦0</span>
        </div>
        <div class="summary-item">
          <span>Items:</span>
          <span id="itemCount">0</span>
        </div>
        <div class="summary-divider"></div>
        <div class="summary-total">
          <span>Total:</span>
          <span id="total">₦0</span>
        </div>

        <!-- Checkout Form -->
        <div class="checkout-form">
          <input 
            type="text" 
            id="userName" 
            placeholder="Full Name" 
            required
            autocomplete="name">
          <input 
            type="email" 
            id="userEmail" 
            placeholder="Email Address (optional)"
            autocomplete="email">
          <input 
            type="text" 
            id="userLocation" 
            placeholder="Delivery Location/Address" 
            required
            autocomplete="street-address">
          <button class="checkout-btn" id="checkoutBtn" type="button">
            <i class="fab fa-whatsapp"></i> Send to WhatsApp
          </button>
          <button class="clear-cart-btn" id="clearCartBtn" type="button">
            Clear Cart
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Cart Modal Overlay -->
  <div class="cart-overlay" id="cartOverlay"></div>

  <style>
    /* ============================================
       FLOATING CART STYLES
       ============================================ */

    .floating-cart {
      position: fixed;
      right: 24px;
      bottom: 24px;
      z-index: 900;
    }

    .whatsapp-sticky {
      right: 24px;
      bottom: 100px;
    }

    .cart-button {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary-blue), #0285C2);
      color: var(--white);
      border: none;
      cursor: pointer;
      font-size: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 24px rgba(3, 169, 244, 0.4);
      transition: all 0.3s ease;
      position: relative;
    }

    .cart-button:hover {
      transform: scale(1.1);
      box-shadow: 0 12px 32px rgba(3, 169, 244, 0.5);
    }

    .cart-button:active {
      transform: scale(0.95);
    }

    .cart-count {
      position: absolute;
      top: -8px;
      right: -8px;
      background: #FF5722;
      color: white;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      font-weight: 700;
      border: 2px solid var(--white);
    }

    /* Cart Modal */
    .cart-modal {
      position: fixed;
      right: -500px;
      top: 0;
      width: 420px;
      height: 100vh;
      background: var(--white);
      box-shadow: -8px 0 32px rgba(10, 20, 40, 0.2);
      z-index: 1200;
      transition: right 0.3s ease;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
    }

    .mobile-close-btn {
      display: none;
    }

    .cart-modal.active {
      right: 0;
    }

    .cart-modal-content {
      display: flex;
      flex-direction: column;
      height: 100%;
    }

    .cart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 24px;
      border-bottom: 1px solid var(--border-color);
      background: var(--gray-light);
      flex-shrink: 0;
    }

    .cart-header h2 {
      font-size: 20px;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
    }

    .close-cart {
      background: var(--primary-blue);
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: var(--white);
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      border-radius: 50%;
      flex-shrink: 0;
      font-weight: bold;
    }

    .close-cart:hover {
      background: #0285C2;
      transform: scale(1.15);
      box-shadow: 0 4px 12px rgba(3, 169, 244, 0.3);
    }

    .close-cart:active {
      transform: scale(0.95);
    }

    .cart-items {
      flex: 1;
      overflow-y: auto;
      padding: 24px;
    }

    .empty-cart {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100%;
      color: var(--gray-medium);
      text-align: center;
    }

    .empty-cart i {
      font-size: 48px;
      margin-bottom: 16px;
      opacity: 0.5;
    }

    .empty-cart p {
      font-size: 16px;
      font-weight: 500;
    }

    .cart-item {
      display: grid;
      grid-template-columns: 1fr auto auto auto;
      gap: 12px;
      align-items: center;
      padding: 16px;
      background: var(--gray-light);
      border-radius: 8px;
      margin-bottom: 12px;
      font-size: 13px;
    }

    .item-details h4 {
      font-size: 13px;
      font-weight: 600;
      color: var(--dark);
      margin: 0 0 4px 0;
      line-height: 1.3;
    }

    .item-details p {
      font-size: 12px;
      color: var(--primary-blue);
      font-weight: 700;
      margin: 0;
    }

    .item-quantity {
      display: flex;
      align-items: center;
      gap: 4px;
      background: var(--white);
      border-radius: 4px;
      border: 1px solid var(--border-color);
    }

    .qty-btn {
      width: 24px;
      height: 24px;
      border: none;
      background: none;
      cursor: pointer;
      font-weight: 600;
      color: var(--primary-blue);
      transition: var(--transition);
    }

    .qty-btn:hover {
      background: var(--gray-light);
    }

    .item-quantity input {
      width: 32px;
      height: 24px;
      border: none;
      background: none;
      text-align: center;
      font-weight: 600;
      font-size: 12px;
    }

    .item-total {
      font-weight: 700;
      color: var(--primary-blue);
      min-width: 80px;
      text-align: right;
    }

    .remove-item {
      background: none;
      border: none;
      cursor: pointer;
      color: #FF5722;
      font-size: 14px;
      transition: var(--transition);
      width: 24px;
      height: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .remove-item:hover {
      transform: scale(1.2);
    }

    .cart-summary {
      padding: 24px;
      border-top: 1px solid var(--border-color);
      background: var(--gray-light);
      flex-shrink: 0;
    }

    .summary-item {
      display: flex;
      justify-content: space-between;
      font-size: 14px;
      color: var(--gray-medium);
      margin-bottom: 12px;
    }

    .summary-divider {
      height: 1px;
      background: var(--border-color);
      margin: 12px 0;
    }

    .summary-total {
      display: flex;
      justify-content: space-between;
      font-size: 18px;
      font-weight: 700;
      color: var(--primary-blue);
      margin-bottom: 24px;
    }

    .checkout-form {
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 2px solid var(--border-color);
    }

    .checkout-form input {
      padding: 14px 16px;
      border: 1.5px solid #e0e0e0;
      border-radius: 8px;
      font-size: 14px;
      font-family: inherit;
      transition: all 0.3s ease;
      background: #f9f9f9;
    }

    .checkout-form input::placeholder {
      color: #999;
      font-weight: 500;
    }

    .checkout-form input:hover {
      border-color: var(--primary-blue);
      background: #fff;
    }

    .checkout-form input:focus {
      outline: none;
      border-color: var(--primary-blue);
      background: #fff;
      box-shadow: 0 0 0 3px rgba(3, 169, 244, 0.1);
    }

    .checkout-btn {
      padding: 14px 24px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      background: var(--primary-blue);
      color: white;
      border: none;
      margin-top: 4px;
    }

    .checkout-btn:hover {
      background: #0285C2;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(3, 169, 244, 0.3);
    }

    .checkout-btn:active {
      transform: translateY(0);
    }

    .clear-cart-btn {
      padding: 12px 16px;
      font-size: 13px;
      background: #f5f5f5;
      color: var(--gray-medium);
      border: 1.5px solid #e0e0e0;
      border-radius: 8px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .clear-cart-btn:hover {
      background: #efefef;
      color: var(--dark);
      border-color: var(--primary-blue);
    }

    .clear-cart-btn:active {
      transform: scale(0.98);
    }

    /* Cart Overlay */
    .cart-overlay {
      position: fixed;
      inset: 0;
      background: rgba(10, 20, 40, 0.5);
      z-index: 1150;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
    }

    .cart-overlay.active {
      opacity: 1;
      pointer-events: auto;
    }

    /* Cart Notification */
    .cart-notification {
      position: fixed;
      top: 80px;
      right: 24px;
      background: var(--success);
      color: var(--white);
      padding: 14px 20px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 600;
      font-size: 14px;
      box-shadow: 0 8px 24px rgba(76, 175, 80, 0.3);
      z-index: 1250;
      transform: translateY(-120px);
      transition: transform 0.3s ease;
    }

    .cart-notification.show {
      transform: translateY(0);
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
      .cart-modal {
        width: 100%;
        right: -100%;
      }

      .close-cart {
        font-size: 24px;
        width: 40px;
        height: 40px;
        background: var(--primary-blue);
        color: var(--white);
      }

      .floating-cart {
        right: 16px;
        bottom: 80px;
      }

      .whatsapp-sticky {
        right: 16px;
        bottom: 152px;
      }

      .cart-button {
        width: 56px;
        height: 56px;
        font-size: 20px;
      }

      .cart-notification {
        right: 16px;
        top: 70px;
        font-size: 13px;
        padding: 12px 16px;
      }
    }

    @media (max-width: 480px) {
      .floating-cart {
        right: 12px;
        bottom: 80px;
      }

      .whatsapp-sticky {
        right: 12px;
        bottom: 144px;
      }

      .cart-button {
        width: 52px;
        height: 52px;
        font-size: 18px;
      }

      .cart-modal {
        width: 100%;
        right: -100%;
      }

      .cart-item {
        grid-template-columns: 1fr auto;
        gap: 8px;
      }

      .item-quantity,
      .item-total,
      .remove-item {
        display: none;
      }

      .item-details {
        grid-column: 1 / -1;
      }
    }
  </style>

  <script>
    let cachedProducts = [];
    let cart = [];
    const POLL_INTERVAL = 5000; // Poll every 5 seconds

    // Load cart from localStorage
    function loadCart() {
      const savedCart = localStorage.getItem('artsci_cart');
      if (savedCart) {
        try {
          cart = JSON.parse(savedCart);
        } catch (e) {
          cart = [];
        }
      }
    }

    // Save cart to localStorage
    function saveCart() {
      localStorage.setItem('artsci_cart', JSON.stringify(cart));
      updateCartCount();
    }

    // Update cart count badge
    function updateCartCount() {
      const cartCount = cart.reduce((sum, item) => sum + item.quantity, 0);
      const countBadge = document.querySelector('.cart-count');
      if (countBadge) {
        countBadge.textContent = cartCount;
        countBadge.style.display = cartCount > 0 ? 'flex' : 'none';
      }
    }

    // Load products from admin database on page load
    async function loadProducts() {
      try {
        // Get the API URL from localStorage or use default (relative URL for same origin)
        const apiUrl = localStorage.getItem('apiUrl') || '/api/pos/products';
        const response = await fetch(apiUrl);
        const products = await response.json();

        // Check if products have changed
        const productsChanged = JSON.stringify(products) !== JSON.stringify(cachedProducts);
        
        if (productsChanged) {
          cachedProducts = products;
          updateProductGrids(products);
        }
      } catch (error) {
        console.error('Error loading products:', error);
      }
    }

    function updateProductGrids(products) {
      const container = document.getElementById('products-by-category');
      const categoryNav = document.getElementById('category-nav');
      
      // Group products by solution/category
      const grouped = {};
      products.forEach(product => {
        const category = product.solution?.name || 'Other';
        if (!grouped[category]) {
          grouped[category] = [];
        }
        grouped[category].push(product);
      });

      // Create category navigation links
      categoryNav.innerHTML = '';
      Object.keys(grouped).forEach(category => {
        const link = document.createElement('a');
        link.href = '#category-' + category.toLowerCase().replace(/\s+/g, '-');
        link.className = 'solution-nav-item';
        link.textContent = category;
        categoryNav.appendChild(link);
      });

      // Create HTML for each category
      let html = '';
      if (Object.keys(grouped).length === 0) {
        html = '<div style="text-align: center; padding: 40px;"><p>No products available yet. Admin will add products soon.</p></div>';
      } else {
        Object.keys(grouped).forEach((category, idx) => {
          const categoryId = 'category-' + category.toLowerCase().replace(/\s+/g, '-');
          const categoryProducts = grouped[category];
          
          // Determine category emoji (fallback to generic)
          const emojiMap = {
            'cctv': '📹',
            'solar': '⚡',
            'access': '🔐',
            'perimeter': '🔌',
            'automation': '🏠',
            'integration': '🔗'
          };
          const categoryLower = category.toLowerCase();
          const emoji = Object.keys(emojiMap).find(key => categoryLower.includes(key)) 
            ? emojiMap[Object.keys(emojiMap).find(key => categoryLower.includes(key))]
            : '📦';
          
          html += `
            <section class="category-section" id="${categoryId}">
              <div class="category-header">
                <h2>${emoji} ${category}</h2>
                <p>${categoryProducts.length} product${categoryProducts.length !== 1 ? 's' : ''}</p>
              </div>
              <div class="products-grid">
                ${categoryProducts.map(product => createProductCard(product)).join('')}
              </div>
            </section>
          `;
        });
      }
      
      container.innerHTML = html;
      updateNavigation();
    }
    
    function updateNavigation() {
      const sectionHeight = window.innerHeight / 2;
      const sections = document.querySelectorAll('.category-section, #all-products');
      
      window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
          const sectionTop = section.offsetTop;
          if (window.scrollY >= sectionTop - sectionHeight) {
            current = section.getAttribute('id');
          }
        });

        document.querySelectorAll('.solution-nav-item').forEach(item => {
          item.classList.remove('active');
          if (item.getAttribute('href') === '#' + (current || 'all-products')) {
            item.classList.add('active');
          }
        });
      });
    }

    document.addEventListener('DOMContentLoaded', async function() {
      // Load cart first
      loadCart();

      // Initial load of products
      await loadProducts();
      
      // Start polling for product updates every 5 seconds
      setInterval(loadProducts, POLL_INTERVAL);
    });

    function createProductCard(product) {
      // Build image URL - prepend /storage/ if it's a local file path
      let imageUrl = 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=500&q=80';
      if (product.image) {
        imageUrl = product.image.startsWith('http') ? product.image : '/storage/' + product.image;
      }
      
      return `
        <div class="product-card">
          <div class="product-image">
            <img src="${imageUrl}" alt="${product.name}" onerror="this.src='https://via.placeholder.com/400x300?text=${encodeURIComponent(product.name)}'">
          </div>
          <div class="product-info">
            <h3 class="product-name">${product.name}</h3>
            <p class="product-description">${product.description || 'Enterprise-grade product'}</p>
            <div class="product-specs">
              <span>${product.solution?.name || 'Solution'}</span>
              <span>Stock: ${product.stock}</span>
            </div>
            <div class="product-price">₦${parseFloat(product.price).toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</div>
            <button class="btn add-to-cart" data-product-id="${product.id}" data-product-name="${product.name}" data-product-price="${product.price}">
              <i class="fas fa-shopping-cart"></i> Add to Cart
            </button>
          </div>
        </div>
      `;
    }

    function addToCart(id, name, price) {
      // Check if product already in cart
      const existingItem = cart.find(item => item.id === id);
      
      if (existingItem) {
        existingItem.quantity += 1;
      } else {
        cart.push({
          id: id,
          name: name,
          price: price,
          quantity: 1
        });
      }
      
      saveCart();
      showNotification(`Added "${name}" to cart`);
      updateCartUI();
    }

    function showNotification(message) {
      const notification = document.createElement('div');
      notification.className = 'cart-notification';
      notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
      document.body.appendChild(notification);

      setTimeout(() => {
        notification.classList.add('show');
      }, 10);

      setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
      }, 3000);
    }

    function updateCartUI() {
      const cartItems = document.querySelector('.cart-items');
      const cartSummary = document.querySelector('.cart-summary');
      if (!cartItems) return;

      if (cart.length === 0) {
        cartItems.innerHTML = `
          <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <p>Your cart is empty</p>
          </div>
        `;
        if (cartSummary) {
          cartSummary.style.display = 'none';
        }
        updateCartCount();
        return;
      }

      // Show cart items
      cartItems.innerHTML = cart.map(item => `
        <div class="cart-item">
          <div class="item-details">
            <h4>${item.name}</h4>
            <p>₦${parseFloat(item.price).toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
          </div>
          <div class="item-quantity">
            <button class="qty-btn" onclick="updateQuantity(${item.id}, -1)">−</button>
            <input type="number" value="${item.quantity}" readonly>
            <button class="qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
          </div>
          <div class="item-total">₦${(parseFloat(item.price) * item.quantity).toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</div>
          <button class="remove-item" onclick="removeFromCart(${item.id})">
            <i class="fas fa-trash"></i>
          </button>
        </div>
      `).join('');
      
      updateCartSummary();
    }

    function updateQuantity(id, change) {
      const item = cart.find(item => item.id === id);
      if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
          removeFromCart(id);
        } else {
          saveCart();
          updateCartUI();
          showNotification(`Updated "${item.name}" quantity to ${item.quantity}`);
        }
      }
    }

    function removeFromCart(id) {
      const item = cart.find(item => item.id === id);
      if (item) {
        cart = cart.filter(item => item.id !== id);
        saveCart();
        updateCartUI();
        showNotification(`Removed "${item.name}" from cart`);
      }
    }

    function updateCartSummary() {
      const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
      const itemCount = cart.reduce((sum, item) => sum + item.quantity, 0);
      
      // Just update the numbers in existing elements - never touch the form!
      const subtotalEl = document.getElementById('subtotal');
      const itemCountEl = document.getElementById('itemCount');
      const totalEl = document.getElementById('total');
      
      if (subtotalEl) subtotalEl.textContent = `₦${subtotal.toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
      if (itemCountEl) itemCountEl.textContent = itemCount;
      if (totalEl) totalEl.textContent = `₦${subtotal.toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;

      // Show the entire summary
      const cartSummary = document.querySelector('.cart-summary');
      if (cartSummary) cartSummary.style.display = 'block';
    }

    function checkout() {
      if (cart.length === 0) {
        alert('Your cart is empty. Please add products before checking out.');
        return;
      }

      const name = document.getElementById('userName')?.value.trim();
      const email = document.getElementById('userEmail')?.value.trim();
      const location = document.getElementById('userLocation')?.value.trim();

      if (!name || !location) {
        alert('Please fill in all required fields:\n- Your Name\n- Delivery Location');
        return;
      }

      // Email is optional, but validate it when the customer provides one.
      if (email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
          alert('Please enter a valid email address');
          return;
        }
      }

      let orderSummary = `* ARTSCI Security Solutions - Order*\n\n`;
      orderSummary += `*Customer Details:*\n`;
      orderSummary += `Name: ${name}\n`;
      if (email) orderSummary += `Email: ${email}\n`;
      orderSummary += `Location: ${location}\n\n`;
      orderSummary += `*📦 Order Items:*\n`;

      cart.forEach((item, index) => {
        const itemTotal = parseFloat(item.price) * item.quantity;
        const priceFormatted = parseFloat(item.price).toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        const totalFormatted = itemTotal.toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        orderSummary += `${index + 1}. ${item.name}\n`;
        orderSummary += `   Qty: ${item.quantity} × ₦${priceFormatted} = ₦${totalFormatted}\n`;
      });

      const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
      const totalFormatted = total.toLocaleString('en-NG', {minimumFractionDigits: 2, maximumFractionDigits: 2});
      
      orderSummary += `\n*💰 Order Summary:*\n`;
      orderSummary += `Subtotal: ₦${totalFormatted}\n`;
      orderSummary += `*Total Amount: ₦${totalFormatted}*\n`;
      orderSummary += `\n✅ Please confirm this order and we will respond with payment details and delivery timeline.`;

      const whatsappNumber = '2349160450776';
      const encodedMessage = encodeURIComponent(orderSummary);
      const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;

      // Open WhatsApp
      window.open(whatsappUrl, '_blank');

      // Clear cart after sending
      setTimeout(() => {
        cart = [];
        saveCart();
        updateCartUI();
        closeCart();
        showNotification('✅ Order sent to WhatsApp! Check your messages for confirmation.');
      }, 1000);
    }

    function clearCart() {
      if (cart.length === 0) {
        showNotification('Cart is already empty');
        return;
      }
      
      if (confirm(`Are you sure you want to clear your cart? (${cart.reduce((sum, item) => sum + item.quantity, 0)} items)`)) {
        cart = [];
        saveCart();
        updateCartUI();
        showNotification('Cart cleared successfully');
      }
    }

    // Cart Modal Functions
    function openCart() {
      const modal = document.querySelector('.cart-modal');
      const overlay = document.querySelector('.cart-overlay');
      if (modal) {
        modal.classList.add('active');
        overlay?.classList.add('active');
        updateCartUI();
      }
    }

    function closeCart() {
      const modal = document.querySelector('.cart-modal');
      const overlay = document.querySelector('.cart-overlay');
      if (modal) {
        modal.classList.remove('active');
        overlay?.classList.remove('active');
      }
    }

    // Event listeners for cart button
    document.addEventListener('DOMContentLoaded', function() {
      const cartButton = document.querySelector('.cart-button');
      const closeBtn = document.querySelector('.close-cart');
      const overlay = document.querySelector('.cart-overlay');
      const productsContainer = document.getElementById('products-by-category');
      const checkoutBtn = document.getElementById('checkoutBtn');
      const clearCartBtn = document.getElementById('clearCartBtn');

      if (cartButton) {
        cartButton.addEventListener('click', openCart);
      }
      if (closeBtn) {
        closeBtn.addEventListener('click', closeCart);
      }
      if (overlay) {
        overlay.addEventListener('click', closeCart);
      }
      if (checkoutBtn) {
        checkoutBtn.addEventListener('click', checkout);
      }
      if (clearCartBtn) {
        clearCartBtn.addEventListener('click', clearCart);
      }
      
      // Event delegation for add-to-cart buttons
      if (productsContainer) {
        productsContainer.addEventListener('click', function(e) {
          if (e.target.closest('.add-to-cart')) {
            const button = e.target.closest('.add-to-cart');
            const id = parseInt(button.getAttribute('data-product-id'));
            const name = button.getAttribute('data-product-name');
            const price = parseFloat(button.getAttribute('data-product-price'));
            addToCart(id, name, price);
          }
        });
      }
    });
  </script>
  
  <!-- Sticky WhatsApp Button -->
  <a href="https://wa.me/2349160450776" target="_blank" class="whatsapp-sticky" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>
</body>
</html>
