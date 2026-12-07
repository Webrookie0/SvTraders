<?php
declare(strict_types=1);

$products = [
    'industrial-heaters' => [
        'name' => 'Industrial Heaters',
        'image' => 'industrial-heater.webp',
        'alt' => 'Illustration of a flanged industrial heater',
        'description' => 'Heater assemblies for process equipment, tanks and commercial heating systems.',
        'details' => 'Share the heating medium, operating temperature, power supply and mounting arrangement.',
    ],
    'heating-elements' => [
        'name' => 'Heating Elements',
        'image' => 'heating-elements.webp',
        'alt' => 'Illustration of three U-shaped tubular heating elements',
        'description' => 'Custom elements for industrial machinery and replacement requirements.',
        'details' => 'Use an existing drawing, sample or dimensions to specify the element shape and terminal arrangement.',
    ],
    'immersion-rods' => [
        'name' => 'Immersion Rods',
        'image' => 'immersion-rod.webp',
        'alt' => 'Illustration of a threaded immersion rod with tubular ends',
        'description' => 'Direct liquid heating for tanks, vessels and commercial equipment.',
        'details' => 'Specify the liquid, immersion depth, mounting thread and available power supply.',
    ],
];

$productOptions = array_map(static fn (array $product): string => $product['name'], $products);
$productOptions['other'] = 'Other / Not sure';

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$labels = [
    'name' => 'Full name',
    'company' => 'Company',
    'email' => 'Email',
    'phone' => 'Phone',
    'product' => 'Product',
    'quantity' => 'Quantity',
    'specifications' => 'Application and specifications',
];
$values = array_fill_keys(array_keys($labels), '');
$errors = [];
$enquiry = '';

$selectedProduct = $_GET['product'] ?? '';
if (is_string($selectedProduct) && isset($products[$selectedProduct])) {
    $values['product'] = $selectedProduct;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    header('Cache-Control: no-store');
    $limits = ['name' => 100, 'company' => 120, 'email' => 160, 'phone' => 40, 'specifications' => 3000];
    foreach ($labels as $field => $label) {
        $submitted = $_POST[$field] ?? '';
        if (!is_string($submitted)) {
            $errors[$field] = 'Enter a valid value for ' . strtolower($label) . '.';
            continue;
        }

        $value = trim($submitted);
        $limit = $limits[$field] ?? 32;
        if (strlen($value) > $limit * 4 || preg_match('/\A.{0,' . $limit . '}\z/us', $value) !== 1) {
            $errors[$field] = $label . ' must be valid text up to ' . $limit . ' characters.';
            continue;
        }

        if ($field !== 'specifications' && strpbrk($value, "\r\n") !== false) {
            $errors[$field] = $label . ' must be on a single line.';
            continue;
        }
        $values[$field] = $value;
    }

    if ($values['name'] === '') {
        $errors['name'] ??= 'Enter your full name.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] ??= 'Enter a valid email address.';
    }
    if (!isset($productOptions[$values['product']])) {
        $errors['product'] ??= 'Select a product.';
    }
    if ($values['quantity'] !== '' && preg_match('/\A0*[1-9][0-9]*\z/', $values['quantity']) !== 1) {
        $errors['quantity'] ??= 'Enter a whole number of 1 or more.';
    }
    if ($values['specifications'] === '') {
        $errors['specifications'] ??= 'Enter your application and specifications.';
    }

    if ($errors === []) {
        $lines = ['S.V. Traders — Product Enquiry', ''];
        foreach ($labels as $field => $label) {
            if ($field !== 'specifications' && $values[$field] !== '') {
                $value = $field === 'product' ? $productOptions[$values[$field]] : $values[$field];
                $lines[] = $label . ': ' . $value;
            }
        }
        $lines[] = '';
        $lines[] = $labels['specifications'];
        $lines[] = $values['specifications'];
        $enquiry = implode("\n", $lines);
    } else {
        http_response_code(422);
    }
}
?>
<!doctype html>
<html lang="en-IN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#111e32">
  <meta name="description" content="S.V. Traders, Delhi, designs industrial heaters, heating elements and immersion rods to your requirements and coordinates production and dispatch.">
  <title>S.V. Traders | Industrial Heating Solutions, Delhi</title>
  <link rel="icon" href="assets/mark.svg" type="image/svg+xml">
  <link rel="preload" href="assets/hero.webp" as="image">
  <link rel="stylesheet" href="styles.css">
  <script src="site.js" defer></script>
</head>
<body>
  <svg class="icon-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></symbol>
    <symbol id="i-diagonal" viewBox="0 0 24 24"><path d="M6 18 18 6M7 6h11v11"/></symbol>
    <symbol id="i-location" viewBox="0 0 24 24"><path d="M19 10c0 5-7 10-7 10S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="i-design" viewBox="0 0 24 24"><path d="m3 16 13-13 5 5L8 21l-5-5Zm10-10 2 2m-5 1 2 2m-5 1 2 2"/></symbol>
    <symbol id="i-factory" viewBox="0 0 24 24"><path d="M3 21V10l6 3V9l6 4V3h4l2 18H3Zm4-4h1m3 0h1m3 0h1"/></symbol>
    <symbol id="i-truck" viewBox="0 0 24 24"><path d="M2 6h13v12H8m7-9h4l3 4v5h-2m-5 0h1M2 18h2"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></symbol>
    <symbol id="i-list" viewBox="0 0 24 24"><path d="M9 4H5a1 1 0 0 0-1 1v15h16V5a1 1 0 0 0-1-1h-4M9 3h6v4H9zM8 11h8m-8 4h8"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></symbol>
    <symbol id="i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M5 12h14m-7-7v14"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M12 3v12m-5-5 5 5 5-5M4 16v4h16v-4"/></symbol>
  </svg>

  <a class="skip-link" href="#main">Skip to content</a>
  <header id="home">
    <div class="topbar">
      <div class="wrap topbar-row">
        <span><svg class="icon" aria-hidden="true"><use href="#i-location"/></svg> Delhi, India</span>
        <a href="#contact">Product enquiries <svg class="icon" aria-hidden="true"><use href="#i-diagonal"/></svg></a>
      </div>
    </div>
    <div class="navbar">
      <div class="wrap nav-row">
        <a href="#home" class="brand" aria-label="S.V. Traders home">
          <img src="assets/mark.svg" width="48" height="48" alt="">
          <span><strong>S.V. TRADERS</strong><small>Industrial Heating</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Open menu">
          <svg class="icon" aria-hidden="true"><use href="#i-menu"/></svg>
        </button>
        <nav class="nav" id="site-nav" aria-label="Main navigation">
          <a href="#home" aria-current="location">Home</a>
          <a href="#about">About Us</a>
          <a href="#products">Products</a>
          <a href="#process">Our Process</a>
          <a href="#contact">Contact</a>
        </nav>
        <a href="#contact" class="button button-red nav-quote">Request a Quote <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
    </div>
  </header>

  <main id="main" tabindex="-1">
    <section class="hero" aria-labelledby="hero-title">
      <div class="hero-visual">
        <img src="assets/hero.webp" width="1320" height="840" fetchpriority="high" alt="Illustration of an industrial flange heater with bent metal heating tubes">
      </div>
      <div class="wrap hero-row">
        <div class="hero-copy">
          <p class="eyebrow">Custom industrial heating</p>
          <h1 id="hero-title">Industrial Heating,<br>Made to Order.</h1>
          <p class="hero-description">Industrial heaters, heating elements and immersion rods designed to your specifications. From requirement to dispatch.</p>
          <div class="hero-actions">
            <a class="button button-red" href="#products">Explore Products <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></a>
            <a class="button button-outline" href="#contact">Discuss Your Requirement</a>
          </div>
        </div>
        <p class="hero-caption"><span></span> Flanged immersion heater <span class="caption-divider"></span> Product illustration</p>
      </div>
    </section>

    <div class="capabilities">
      <div class="wrap capability-row">
        <div class="capability">
          <span class="icon-box"><svg class="icon" aria-hidden="true"><use href="#i-design"/></svg></span>
          <div><strong>Designed to Specification</strong><p>Built around your application</p></div>
        </div>
        <div class="capability">
          <span class="icon-box"><svg class="icon" aria-hidden="true"><use href="#i-factory"/></svg></span>
          <div><strong>Partner Manufacturing</strong><p>Production coordinated by us</p></div>
        </div>
        <div class="capability">
          <span class="icon-box"><svg class="icon" aria-hidden="true"><use href="#i-truck"/></svg></span>
          <div><strong>Order &amp; Dispatch Support</strong><p>Updates through to delivery</p></div>
        </div>
      </div>
    </div>

    <section class="section products" id="products" aria-labelledby="products-title">
      <div class="wrap">
        <div class="section-intro">
          <div><p class="eyebrow">Our Products</p><h2 id="products-title">What We Supply</h2></div>
          <p>Heating products designed to fit your equipment, operating conditions and order quantity.</p>
        </div>
        <div class="product-grid">
          <?php foreach ($products as $id => $product): ?>
          <article class="product-card">
            <img class="product-image" src="assets/<?= escapeHtml($product['image']) ?>" width="690" height="400" alt="<?= escapeHtml($product['alt']) ?>" loading="lazy">
            <div class="product-body">
              <h3><?= escapeHtml($product['name']) ?></h3>
              <p><?= escapeHtml($product['description']) ?></p>
              <details>
                <summary>Product details <svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg></summary>
                <p><?= escapeHtml($product['details']) ?></p>
                <a class="text-link" href="?product=<?= escapeHtml($id) ?>#contact" data-product="<?= escapeHtml($id) ?>">Enquire about <?= escapeHtml(strtolower($product['name'])) ?> <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></a>
              </details>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="about" id="about" aria-labelledby="about-title">
      <div class="wrap about-row">
        <div>
          <p class="eyebrow">About S.V. Traders</p>
          <h2 id="about-title">Heating design and supply from Delhi.</h2>
        </div>
        <div class="about-copy">
          <p>S.V. Traders designs industrial heaters, heating elements and immersion rods around the way customers use them. We turn your application and specifications into a design for your order.</p>
          <p>Our manufacturing partner makes the product at its plant. We manage the order, track production and coordinate dispatch so you have one point of contact in Delhi.</p>
          <a class="text-link" href="#process">See how we work <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>
    </section>

    <section class="section process" id="process" aria-labelledby="process-title">
      <div class="wrap">
        <p class="eyebrow">Our Process</p>
        <h2 id="process-title">From Requirement to Dispatch</h2>
        <ol class="process-grid">
          <li><span class="step-number">01</span><h3>Understand the Requirement</h3><p>We review the application, specifications and quantity with you.</p></li>
          <li><span class="step-number">02</span><h3>Prepare the Design</h3><p>We develop the product design and technical specifications for your order.</p></li>
          <li><span class="step-number">03</span><h3>Coordinate Manufacturing</h3><p>Our partner manufactures the product at its plant. We track progress and the delivery timeline.</p></li>
          <li><span class="step-number">04</span><h3>Arrange Dispatch</h3><p>We coordinate shipment and keep you updated on delivery.</p></li>
        </ol>
      </div>
    </section>

    <section class="section contact" id="contact" aria-labelledby="contact-title">
      <div class="wrap contact-grid">
        <div class="contact-copy">
          <p class="eyebrow">Product Enquiries</p>
          <h2 id="contact-title">Request a Quote</h2>
          <p>Tell us what you need to heat and how many units you need. Share dimensions, voltage or a drawing reference if you have them.</p>
          <div class="contact-location"><svg class="icon" aria-hidden="true"><use href="#i-location"/></svg><span><strong>S.V. Traders</strong><br>Delhi, India</span></div>
        </div>
        <form class="quote-form" id="quote-form" method="post" action="index.php#contact">
          <?php if ($errors): ?>
          <div class="form-errors" role="alert">
            <strong>Check your enquiry details</strong>
            <ul>
              <?php foreach ($errors as $field => $message): ?>
              <li><a href="#quote-<?= escapeHtml($field) ?>"><?= escapeHtml($message) ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <?php endif; ?>
          <div class="form-grid">
            <label>Full name <span class="required">*</span><input id="quote-name" name="name" autocomplete="name" type="text" required maxlength="100" value="<?= escapeHtml($values['name']) ?>"<?= isset($errors['name']) ? ' aria-invalid="true"' : '' ?>></label>
            <label>Company<input id="quote-company" name="company" autocomplete="organization" type="text" maxlength="120" value="<?= escapeHtml($values['company']) ?>"<?= isset($errors['company']) ? ' aria-invalid="true"' : '' ?>></label>
            <label>Email <span class="required">*</span><input id="quote-email" name="email" autocomplete="email" type="email" required maxlength="160" value="<?= escapeHtml($values['email']) ?>"<?= isset($errors['email']) ? ' aria-invalid="true"' : '' ?>></label>
            <label>Phone<input id="quote-phone" name="phone" autocomplete="tel" type="tel" maxlength="40" value="<?= escapeHtml($values['phone']) ?>"<?= isset($errors['phone']) ? ' aria-invalid="true"' : '' ?>></label>
            <label>Product <span class="required">*</span>
              <select id="quote-product" name="product" required<?= isset($errors['product']) ? ' aria-invalid="true"' : '' ?>>
                <option value="">Select a product</option>
                <?php foreach ($productOptions as $id => $name): ?>
                <option value="<?= escapeHtml($id) ?>"<?= $id === $values['product'] ? ' selected' : '' ?>><?= escapeHtml($name) ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>Quantity<input id="quote-quantity" name="quantity" type="number" inputmode="numeric" min="1" step="1" value="<?= escapeHtml($values['quantity']) ?>"<?= isset($errors['quantity']) ? ' aria-invalid="true"' : '' ?>></label>
            <label class="full-field">Application &amp; specifications <span class="required">*</span><textarea id="quote-specifications" name="specifications" required rows="4" maxlength="3000" placeholder="What do you need to heat? Include any dimensions, voltage or drawing references."<?= isset($errors['specifications']) ? ' aria-invalid="true"' : '' ?>><?= escapeHtml($values['specifications']) ?></textarea></label>
          </div>
          <button class="button button-red" type="submit">Prepare Enquiry <svg class="icon" aria-hidden="true"><use href="#i-arrow"/></svg></button>
          <p class="form-note">Prepare a copy of your enquiry to share with S.V. Traders.</p>
          <?php if ($enquiry !== ''): ?>
          <div class="enquiry-result" id="enquiry-result">
            <h3>Your enquiry is ready</h3>
            <textarea id="enquiry-preview" aria-label="Enquiry preview" rows="6" readonly><?= escapeHtml($enquiry) ?></textarea>
            <div class="enquiry-actions">
              <a class="button button-red" id="download-enquiry" download="sv-traders-enquiry.txt" href="data:text/plain;charset=utf-8;base64,<?= base64_encode($enquiry) ?>">Download <svg class="icon" aria-hidden="true"><use href="#i-download"/></svg></a>
              <button class="button button-dark-outline" id="copy-enquiry" type="button" hidden>Copy enquiry</button>
            </div>
            <p class="form-status" id="form-status" role="status"></p>
          </div>
          <?php endif; ?>
        </form>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="wrap footer-main">
      <a href="#home" class="brand" aria-label="S.V. Traders home">
        <img src="assets/mark.svg" width="48" height="48" alt="">
        <span><strong>S.V. TRADERS</strong><small>Industrial Heating</small></span>
      </a>
      <nav aria-label="Footer navigation">
        <a href="#about">About Us</a><a href="#products">Products</a><a href="#process">Our Process</a><a href="#contact">Contact</a>
      </nav>
      <span class="footer-location"><svg class="icon" aria-hidden="true"><use href="#i-location"/></svg> Delhi, India</span>
    </div>
    <div class="wrap footer-bottom"><small>&copy; <?= date('Y') ?> S.V. Traders. All rights reserved.</small><a href="#home">Back to top ↑</a></div>
  </footer>
</body>
</html>
