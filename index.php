<?php
// ─── Load content data ───────────────────────────────────────────────
$json = file_get_contents(__DIR__ . '/data/content.json');
$data = json_decode($json, true);
if (!$data) {
    die('Error: Could not load content.json');
}

// ─── Page-view stats tracking ────────────────────────────────────────
$statsFile = __DIR__ . '/data/stats.json';
$today     = date('Y-m-d');
$month     = date('Y-m');

$fp = fopen($statsFile, 'c+');
if ($fp && flock($fp, LOCK_EX)) {
    $raw   = stream_get_contents($fp);
    $stats = $raw ? json_decode($raw, true) : null;
    if (!is_array($stats)) {
        $stats = ['total_views' => 0, 'daily' => [], 'monthly' => []];
    }
    $stats['total_views'] = ($stats['total_views'] ?? 0) + 1;
    $stats['daily'][$today] = ($stats['daily'][$today] ?? 0) + 1;
    $stats['monthly'][$month] = ($stats['monthly'][$month] ?? 0) + 1;

    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($stats, JSON_PRETTY_PRINT));
    fflush($fp);
    flock($fp, LOCK_UN);
}
if ($fp) {
    fclose($fp);
}

// ─── Helper: HTML-escape shorthand ───────────────────────────────────
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ─── SVG icon helper ─────────────────────────────────────────────────
function svg_icon(string $id, string $strokeWidth = '2'): string {
    $icons = [
        'clock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'license' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>',
        'star' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'star-filled' => '<svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" fill="currentColor"/></svg>',
        'price' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
        'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'drywall' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="12" y1="3" x2="12" y2="21"/><line x1="3" y1="12" x2="21" y2="12"/></svg>',
        'paint' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M19 3H5a2 2 0 0 0-2 2v4l9 4 9-4V5a2 2 0 0 0-2-2z"/><path d="M3 9v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9"/><line x1="12" y1="13" x2="12" y2="19"/></svg>',
        'bathroom' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16a1 1 0 0 1 1 1v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3a1 1 0 0 1 1-1z"/><path d="M6 12V5a2 2 0 0 1 2-2h1"/><circle cx="12" cy="8" r="0.5" fill="currentColor"/></svg>',
        'electrical' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
        'concrete' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="1"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="8" y1="6" x2="8" y2="12"/><line x1="16" y1="12" x2="16" y2="18"/></svg>',
        'basement' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V8l9-5 9 5v13"/><line x1="3" y1="21" x2="21" y2="21"/><rect x="8" y="13" width="8" height="8"/><line x1="12" y1="13" x2="12" y2="21"/></svg>',
        'closet' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="2" width="18" height="20" rx="1"/><line x1="12" y1="2" x2="12" y2="22"/><line x1="8" y1="10" x2="10" y2="10"/><line x1="14" y1="10" x2="16" y2="10"/></svg>',
        'valve' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="8"/><line x1="4" y1="12" x2="8" y2="12"/><line x1="16" y1="12" x2="20" y2="12"/><line x1="12" y1="16" x2="12" y2="22"/><line x1="8" y1="4" x2="16" y2="4"/></svg>',
        'shield' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'tools' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
        'phone' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'menu' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'close' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'check' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        'x' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'arrow-right' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'map-pin' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{sw}" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    ];
    $svg = $icons[$id] ?? '';
    return str_replace('{sw}', $strokeWidth, $svg);
}

// ─── Shorthand references ────────────────────────────────────────────
$biz  = $data['business'];
$meta = $data['meta'];
$hero = $data['hero'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($meta['title']) ?> | <?= e($biz['name']) ?></title>
    <meta name="description" content="<?= e($meta['description']) ?>">
    <meta name="keywords" content="<?= e($meta['keywords']) ?>">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= e($meta['title']) ?>">
    <meta property="og:description" content="<?= e($meta['description']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/favicon.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Schema.org LocalBusiness -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": <?= json_encode($biz['name']) ?>,
        "alternateName": <?= json_encode($biz['dba']) ?>,
        "description": <?= json_encode($meta['description']) ?>,
        "telephone": <?= json_encode($biz['phone']) ?>,
        "address": {
            "@type": "PostalAddress",
            "streetAddress": <?= json_encode($biz['address']['street']) ?>,
            "addressLocality": <?= json_encode($biz['address']['city']) ?>,
            "addressRegion": <?= json_encode($biz['address']['state']) ?>,
            "postalCode": <?= json_encode($biz['address']['zip']) ?>,
            "addressCountry": "US"
        },
        "openingHours": "Mo-Su 00:00-23:59",
        "priceRange": "$$",
        "aggregateRating": {
            "@type": "AggregateRating",
            "ratingValue": "5.0",
            "bestRating": "5",
            "worstRating": "1"
        }
    }
    </script>
</head>
<body>

    <!-- ==================== HEADER ==================== -->
    <header class="header" id="header">
        <div class="header__container container">
            <a href="#" class="header__logo">
                <img src="images/logo.png" alt="<?= e($biz['name']) ?>" class="header__logo-img" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                <span class="header__logo-text" style="display:none;flex-direction:column;">
                    <?= e($biz['name']) ?>
                    <small>Licensed General Contractor</small>
                </span>
            </a>

            <nav class="header__nav" id="nav">
                <ul class="header__nav-list">
                    <li><a href="#services" class="header__nav-link">Services</a></li>
                    <li><a href="#differentiator" class="header__nav-link">Why Us</a></li>
                    <li><a href="#gallery" class="header__nav-link">Our Work</a></li>
                    <li><a href="#about" class="header__nav-link">About</a></li>
                    <li><a href="#service-areas" class="header__nav-link">Areas</a></li>
                </ul>
                <a href="tel:<?= e($biz['phone_raw']) ?>" class="btn btn--secondary header__nav-cta">
                    <?= e($hero['cta_primary']) ?>
                </a>
            </nav>

            <div class="header__right">
                <a href="tel:<?= e($biz['phone_raw']) ?>" class="header__phone">
                    <span class="header__phone-icon"><?= svg_icon('phone') ?></span>
                    <span class="header__phone-text"><?= e($biz['phone']) ?></span>
                </a>
                <button class="header__toggle" id="nav-toggle" aria-label="Toggle navigation">
                    <span class="header__toggle-open"><?= svg_icon('menu') ?></span>
                    <span class="header__toggle-close"><?= svg_icon('close') ?></span>
                </button>
            </div>
        </div>
    </header>

<main>

    <!-- ==================== HERO ==================== -->
    <section class="hero" id="hero">
        <div class="hero__bg"></div>
        <div class="hero__pattern"></div>
        <div class="hero__glow"></div>
        <div class="hero__content container">
            <span class="hero__badge">
                <span class="hero__badge-star"><?= svg_icon('star-filled') ?></span>
                <?= e($hero['badge']) ?>
            </span>
            <h1 class="hero__headline">Your <span class="hero__headline-accent">24/7</span> Handyman Emergency Response</h1>
            <p class="hero__subheadline"><?= e($hero['subheadline']) ?></p>
            <div class="hero__ctas">
                <a href="tel:<?= e($biz['phone_raw']) ?>" class="btn btn--secondary btn--lg btn--icon">
                    <?= svg_icon('phone') ?>
                    Call <?= e($biz['phone']) ?>
                </a>
                <a href="#services" class="btn btn--outline-light btn--lg">
                    View Our Services
                </a>
            </div>
            <div class="hero__stats">
                <div class="hero__stat">
                    <div class="hero__stat-number"><?= (int)$biz['years_in_business'] ?>+</div>
                    <div class="hero__stat-label">Years Experience</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-number">5.0</div>
                    <div class="hero__stat-label">Star Rating</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-number">24/7</div>
                    <div class="hero__stat-label">Availability</div>
                </div>
                <div class="hero__stat">
                    <div class="hero__stat-number"><?= count($data['services']['items']) ?>+</div>
                    <div class="hero__stat-label">Service Types</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== VALUE PROPOSITIONS ==================== -->
    <section class="value-props" id="value-props">
        <div class="container">
            <div class="value-props__grid stagger-children">
                <?php foreach ($data['value_props']['items'] as $vp): ?>
                <div class="value-prop__item">
                    <div class="value-prop__icon-wrap">
                        <div class="value-prop__icon"><?= svg_icon($vp['icon']) ?></div>
                    </div>
                    <h3 class="value-prop__title"><?= e($vp['title']) ?></h3>
                    <p class="value-prop__desc"><?= e($vp['description']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ==================== SERVICES ==================== -->
    <section class="services" id="services">
        <div class="container">
            <span class="section-label" style="display:flex;justify-content:center;">What We Do</span>
            <h2 class="section-heading"><?= e($data['services']['heading']) ?></h2>
            <p class="section-subheading"><?= e($data['services']['subheading']) ?></p>
            <div class="services__grid stagger-children">
                <?php foreach ($data['services']['items'] as $svc): ?>
                <div class="service-card">
                    <div class="service-card__icon-wrap">
                        <div class="service-card__icon"><?= svg_icon($svc['icon']) ?></div>
                    </div>
                    <h3 class="service-card__title"><?= e($svc['name']) ?></h3>
                    <p class="service-card__desc"><?= e($svc['description']) ?></p>
                    <a href="tel:<?= e($biz['phone_raw']) ?>" class="service-card__link">
                        Get Free Estimate <span class="service-card__arrow"><?= svg_icon('arrow-right') ?></span>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ==================== DIFFERENTIATOR ==================== -->
    <section class="differentiator" id="differentiator">
        <div class="container">
            <span class="section-label" style="display:flex;justify-content:center;">The Difference</span>
            <h2 class="section-heading"><?= e($data['differentiators']['heading']) ?></h2>
            <p class="section-subheading"><?= e($data['differentiators']['subheading']) ?></p>
            <div class="diff__table-wrap fade-up">
                <table class="diff__table">
                    <thead>
                        <tr>
                            <th></th>
                            <th class="diff__col-header">Typical<br>Handyman</th>
                            <th class="diff__col-header">General<br>Contractor</th>
                            <th class="diff__col-header diff__col-header--us">A Very Handy Man<br>to Know</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $features  = $data['differentiators']['features'];
                        $colHandy  = $data['differentiators']['columns']['typical_handyman'];
                        $colGC     = $data['differentiators']['columns']['general_contractor'];
                        $colUs     = $data['differentiators']['columns']['us'];
                        foreach ($features as $i => $feature):
                        ?>
                        <tr>
                            <td class="diff__feature"><?= e($feature) ?></td>
                            <td class="diff__cell"><span class="<?= $colHandy[$i] ? 'diff__yes' : 'diff__no' ?>"><?= $colHandy[$i] ? svg_icon('check', '2.5') : svg_icon('x', '2.5') ?></span></td>
                            <td class="diff__cell"><span class="<?= $colGC[$i] ? 'diff__yes' : 'diff__no' ?>"><?= $colGC[$i] ? svg_icon('check', '2.5') : svg_icon('x', '2.5') ?></span></td>
                            <td class="diff__cell diff__cell--us"><span class="<?= $colUs[$i] ? 'diff__yes' : 'diff__no' ?>"><?= $colUs[$i] ? svg_icon('check', '2.5') : svg_icon('x', '2.5') ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ==================== PROCESS ==================== -->
    <section class="process" id="process">
        <div class="container">
            <span class="section-label" style="display:flex;justify-content:center;">Simple Process</span>
            <h2 class="section-heading"><?= e($data['process']['heading']) ?></h2>
            <p class="section-subheading"><?= e($data['process']['subheading']) ?></p>
            <div class="process__steps">
                <?php foreach ($data['process']['steps'] as $step): ?>
                <div class="process__step fade-up">
                    <div class="process__number"><?= (int) $step['number'] ?></div>
                    <h3 class="process__title"><?= e($step['title']) ?></h3>
                    <p class="process__desc"><?= e($step['description']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ==================== GALLERY ==================== -->
    <section class="gallery" id="gallery">
        <div class="container">
            <span class="section-label" style="display:flex;justify-content:center;">Our Portfolio</span>
            <h2 class="section-heading"><?= e($data['gallery']['heading']) ?></h2>
            <p class="section-subheading"><?= e($data['gallery']['subheading']) ?></p>
            <div class="gallery__grid stagger-children">
                <?php foreach ($data['gallery']['projects'] as $project): ?>
                <div class="gallery__item">
                    <div class="gallery__pair">
                        <div class="gallery__image-wrap">
                            <span class="gallery__label">Before</span>
                            <div class="gallery__placeholder">
                                <img src="<?= e($project['before']) ?>" alt="<?= e($project['name']) ?> - Before" onerror="this.style.display='none';">
                                <span class="gallery__placeholder-text">Before Photo</span>
                            </div>
                        </div>
                        <div class="gallery__image-wrap">
                            <span class="gallery__label gallery__label--after">After</span>
                            <div class="gallery__placeholder">
                                <img src="<?= e($project['after']) ?>" alt="<?= e($project['name']) ?> - After" onerror="this.style.display='none';">
                                <span class="gallery__placeholder-text">After Photo</span>
                            </div>
                        </div>
                    </div>
                    <p class="gallery__caption"><?= e($project['name']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ==================== ABOUT ==================== -->
    <section class="about" id="about">
        <div class="container">
            <div class="about__grid">
                <div class="about__image-wrap fade-up">
                    <div class="about__placeholder">
                        <img src="images/owner.jpg" alt="<?= e($biz['owner']) ?> - Owner of <?= e($biz['name']) ?>" onerror="this.style.display='none';">
                        <span class="about__placeholder-text">Owner Photo</span>
                    </div>
                </div>
                <div class="about__content fade-up">
                    <span class="section-label">About Us</span>
                    <h2 class="section-heading section-heading--left">Meet <?= e($biz['owner']) ?></h2>
                    <div class="about__highlight">
                        <div class="about__highlight-item">
                            <div class="about__highlight-number"><?= (int)$biz['years_in_business'] ?>+</div>
                            <div class="about__highlight-label">Years in Business</div>
                        </div>
                        <div class="about__highlight-item">
                            <div class="about__highlight-number">5.0</div>
                            <div class="about__highlight-label">Star Rating</div>
                        </div>
                        <div class="about__highlight-item">
                            <div class="about__highlight-number"><?= count($data['services']['items']) ?>+</div>
                            <div class="about__highlight-label">Services Offered</div>
                        </div>
                    </div>
                    <div class="about__text">
                        <?php foreach ($data['about']['paragraphs'] as $paragraph): ?>
                        <p><?= e($paragraph) ?></p>
                        <?php endforeach; ?>
                    </div>
                    <a href="tel:<?= e($biz['phone_raw']) ?>" class="btn btn--primary btn--icon">
                        <?= svg_icon('phone') ?>
                        Call <?= e($biz['phone']) ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== SERVICE AREAS ==================== -->
    <section class="areas" id="service-areas">
        <div class="container">
            <span class="section-label" style="display:flex;justify-content:center;">Coverage Area</span>
            <h2 class="section-heading"><?= e($data['service_areas']['heading']) ?></h2>
            <p class="section-subheading"><?= e($data['service_areas']['subheading']) ?></p>
            <ul class="areas__grid stagger-children">
                <?php foreach ($data['service_areas']['cities'] as $city): ?>
                <li class="areas__item">
                    <span class="areas__pin"><?= svg_icon('map-pin') ?></span>
                    <?= e($city) ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="areas__cta"><?= e($data['service_areas']['cta']) ?></p>
        </div>
    </section>

    <!-- ==================== CTA BANNER ==================== -->
    <section class="cta-banner" id="contact">
        <div class="cta-banner__pattern"></div>
        <div class="cta-banner__content container">
            <h2 class="cta-banner__heading"><?= e($data['cta_banner']['heading']) ?></h2>
            <p class="cta-banner__subheading"><?= e($data['cta_banner']['subheading']) ?></p>
            <a href="tel:<?= e($biz['phone_raw']) ?>" class="btn btn--secondary btn--lg btn--icon">
                <?= svg_icon('phone') ?>
                <?= e($data['cta_banner']['button_text']) ?>
            </a>
            <p class="cta-banner__secondary"><?= e($data['cta_banner']['secondary_text']) ?></p>
        </div>
    </section>

</main>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer">
        <div class="footer__container container">
            <div class="footer__grid">
                <div class="footer__col">
                    <h3 class="footer__brand"><?= e($biz['name']) ?></h3>
                    <p class="footer__tagline"><?= e($data['footer']['tagline']) ?>. Licensed, insured, and ready when you need us.</p>
                    <div class="footer__social">
                        <?php if (!empty($biz['social_media']['nextdoor'])): ?>
                        <a href="<?= e($biz['social_media']['nextdoor']) ?>" target="_blank" rel="noopener" class="footer__social-link" aria-label="Nextdoor">
                            <?= svg_icon('home') ?>
                            Nextdoor
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="footer__col">
                    <h4 class="footer__heading">Contact</h4>
                    <p class="footer__text"><a href="tel:<?= e($biz['phone_raw']) ?>" class="footer__link"><?= e($biz['phone']) ?></a></p>
                    <p class="footer__text"><?= e($biz['address']['street']) ?><br><?= e($biz['address']['city']) ?>, <?= e($biz['address']['state']) ?> <?= e($biz['address']['zip']) ?></p>
                    <p class="footer__text"><?= e($biz['hours_display']) ?></p>
                </div>
                <div class="footer__col">
                    <h4 class="footer__heading">Quick Links</h4>
                    <ul class="footer__links">
                        <li><a href="#services" class="footer__link">Services</a></li>
                        <li><a href="#differentiator" class="footer__link">Why Us</a></li>
                        <li><a href="#gallery" class="footer__link">Our Work</a></li>
                        <li><a href="#about" class="footer__link">About</a></li>
                        <li><a href="#contact" class="footer__link">Contact</a></li>
                    </ul>
                </div>
                <div class="footer__col">
                    <h4 class="footer__heading">Services</h4>
                    <ul class="footer__links">
                        <?php foreach (array_slice($data['services']['items'], 0, 5) as $svc): ?>
                        <li><a href="#services" class="footer__link"><?= e($svc['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="footer__bottom">
                <p>&copy; <?= date('Y') ?> <?= e($data['footer']['copyright']) ?>. All rights reserved. &nbsp;|&nbsp; Licensed &amp; Insured &nbsp;|&nbsp; Accepting <?= e(implode(', ', $biz['payments'])) ?></p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
