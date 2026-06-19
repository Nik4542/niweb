<?php
$videoPath = 'assets/videos/Create_a_clean_professional_an-ping-pong.mp4';
$videoVersion = (string) filemtime(__DIR__ . '/' . $videoPath);
$cssVersion = (string) filemtime(__DIR__ . '/assets/css/style.css');
$jsVersion = (string) filemtime(__DIR__ . '/assets/js/main.js');

$services = [
    [
        'title' => 'Landingpages',
        'text' => 'Einseitige Websites für Angebote, Dienstleistungen, Produkte oder Kampagnen – klar aufgebaut und auf Anfragen ausgerichtet.',
    ],
    [
        'title' => 'Portfolios',
        'text' => 'Persönliche Websites für Selbstständige, Kreative und Fachleute, die ihre Arbeit professionell präsentieren möchten.',
    ],
    [
        'title' => 'Websites für Unternehmen',
        'text' => 'Moderne Websites für kleine Unternehmen, Studios, lokale Anbieter und Dienstleister – mit Leistungen, Kontaktbereich und Anfrageformular.',
    ],
    [
        'title' => 'Animationen für Websites',
        'text' => 'Dezente Bewegungen, Hero-Animationen, Scroll-Effekte und interaktive Elemente, die die Website lebendiger machen.',
    ],
    [
        'title' => 'Mobile Optimierung',
        'text' => 'Lesbare Texte, passende Abstände, klare Buttons und eine saubere Darstellung auf kleinen Bildschirmen.',
    ],
    [
        'title' => 'Redesign bestehender Websites',
        'text' => 'Überarbeitung veralteter Websites mit moderner Optik, klarerer Struktur und besserer mobiler Nutzerführung.',
    ],
    [
        'title' => 'KI-Visuals',
        'text' => 'Individuelle Bilder, Hintergründe, Grafiken und visuelle Elemente, passend zum Stil Ihrer Website.',
    ],
    [
        'title' => 'KI-Videos',
        'text' => 'Kurze animierte Videos für den ersten Eindruck, den Hero-Bereich oder die Präsentation einer Dienstleistung.',
    ],
    [
        'title' => 'Anfrageformulare',
        'text' => 'Formulare, über die Kundenanfragen später direkt per E-Mail oder Telegram weitergeleitet werden können.',
    ],
];

$concepts = [
    [
        'title' => 'Landingpage-Konzept',
        'text' => 'Für Angebote, Dienstleistungen oder Produkte, die klar erklärt und überzeugend präsentiert werden sollen.',
        'class' => 'concept-preview-landing',
    ],
    [
        'title' => 'Portfolio-Konzept',
        'text' => 'Für persönliche Marken, Kreative oder Selbstständige, die ihre Arbeit professionell zeigen möchten.',
        'class' => 'concept-preview-portfolio',
    ],
    [
        'title' => 'Business-Website-Konzept',
        'text' => 'Für kleine Unternehmen, Studios oder lokale Anbieter mit Leistungen, Kontaktbereich und klarer Struktur.',
        'class' => 'concept-preview-business',
    ],
    [
        'title' => 'Animiertes Hero-Konzept',
        'text' => 'Für einen starken ersten Eindruck mit Bewegung, visueller Wirkung und moderner Darstellung.',
        'class' => 'concept-preview-animated',
    ],
];
?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Moderne, mobile Websites für Selbstständige und kleine Unternehmen in Deutschland.">
    <title>Nikita Web – Webdesign für Selbstständige und kleine Unternehmen</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo htmlspecialchars($cssVersion, ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body>
    <a class="skip-link" href="#main">Zum Inhalt springen</a>

    <header class="site-header" data-header>
        <div class="container nav-shell">
            <a class="brand" href="#start" aria-label="Nikita Web – Startseite">
                <span class="brand-mark" aria-hidden="true">N</span>
                <span class="brand-text">Nikita Web</span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Menü öffnen" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="site-nav" id="primary-nav" aria-label="Hauptnavigation" data-nav>
                <a href="#services">Leistungen</a>
                <a href="#concepts">Konzepte</a>
                <a href="#contact">Kontakt</a>
                <a class="nav-cta" href="#contact">Anfrage senden</a>
            </nav>
        </div>
    </header>

    <main id="main">
        <section class="hero section" id="start">
            <div class="hero-background" aria-hidden="true">
                <video class="hero-bg-video is-active" autoplay muted loop playsinline preload="auto">
                    <source src="<?php echo htmlspecialchars($videoPath, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo htmlspecialchars($videoVersion, ENT_QUOTES, 'UTF-8'); ?>" type="video/mp4">
                </video>
                <div class="hero-video-shade"></div>
            </div>

            <div class="container hero-grid">
                <div class="hero-copy" data-reveal>
                    <p class="eyebrow">Webdesign · Animationen · Mobile Optimierung</p>
                    <h1>Moderne Websites für Selbstständige und kleine Unternehmen.</h1>
                    <p class="hero-subtitle">
                        Ich erstelle klare, mobile Websites mit modernen Animationen – für einen professionellen
                        ersten Eindruck und einfache Kontaktanfragen.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#services">Leistungen ansehen</a>
                        <a class="button button-secondary" href="#contact">Projekt anfragen</a>
                    </div>
                    <p class="hero-trust">Mobile-first · Klares Design · Moderne Animationen</p>
                </div>
            </div>
        </section>

        <section class="section section-soft" id="services">
            <div class="container">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">Leistungen</p>
                    <h2>Was ich für Sie umsetzen kann</h2>
                    <p>
                        Von Landingpages bis zu animierten Website-Konzepten – klar strukturiert,
                        modern gestaltet und für mobile Geräte optimiert.
                    </p>
                </div>

                <div class="services-grid">
                    <?php foreach ($services as $index => $service): ?>
                        <article class="service-card" data-reveal>
                            <span class="card-number"><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                            <h3><?php echo htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($service['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section" id="concepts">
            <div class="container">
                <div class="section-heading" data-reveal>
                    <p class="eyebrow">Konzepte</p>
                    <h2>So könnte Ihre Website aussehen</h2>
                    <p>
                        Einige visuelle Konzepte zeigen, welche Richtung für Ihr Projekt möglich wäre –
                        modern, klar und passend zur jeweiligen Branche.
                    </p>
                </div>

                <div class="concepts-grid">
                    <?php foreach ($concepts as $index => $concept): ?>
                        <article class="concept-card" data-reveal>
                            <div class="concept-preview <?php echo htmlspecialchars($concept['class'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true">
                                <span class="preview-bar"></span>
                                <span class="preview-title"></span>
                                <span class="preview-copy"></span>
                                <span class="preview-action"></span>
                            </div>
                            <span class="concept-number">Konzept <?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                            <h3><?php echo htmlspecialchars($concept['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($concept['text'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section section-soft contact-section" id="contact">
            <div class="container contact-grid">
                <div class="contact-intro" data-reveal>
                    <div class="section-heading section-heading-left">
                        <p class="eyebrow">Kontakt</p>
                        <h2>Lassen Sie uns über Ihr Projekt sprechen</h2>
                        <p>
                            Beschreiben Sie kurz, welche Website Sie benötigen. Ich melde mich zurück
                            und sage Ihnen, welche Lösung am besten passt.
                        </p>
                    </div>

                    <div class="quick-contact" aria-label="Schnellkontakt">
                        <button type="button" class="quick-contact-button" data-contact-channel="Telegram">Telegram</button>
                        <button type="button" class="quick-contact-button" data-contact-channel="E-Mail">E-Mail</button>
                        <button type="button" class="quick-contact-button" data-contact-channel="WhatsApp">WhatsApp</button>
                    </div>
                </div>

                <form class="contact-form" id="contact-form" action="api/contact.php" method="post" novalidate data-contact-form data-reveal>
                    <div class="form-row">
                        <label for="name">Ihr Name</label>
                        <input id="name" name="name" type="text" autocomplete="name" placeholder="Vor- und Nachname" required minlength="2">
                        <small class="field-error" data-error-for="name"></small>
                    </div>

                    <div class="form-row">
                        <label for="contact_method">E-Mail oder Telegram</label>
                        <input id="contact_method" name="contact_method" type="text" autocomplete="email" placeholder="name@beispiel.de oder @telegramname" required minlength="3">
                        <small class="field-error" data-error-for="contact_method"></small>
                    </div>

                    <div class="form-row">
                        <label for="service_type">Gewünschte Leistung</label>
                        <select id="service_type" name="service_type" required>
                            <option value="">Bitte auswählen</option>
                            <option value="landing">Landingpage</option>
                            <option value="portfolio">Portfolio</option>
                            <option value="business">Website für ein Unternehmen</option>
                            <option value="animation">Animationen für eine Website</option>
                            <option value="mobile">Mobile Optimierung</option>
                            <option value="redesign">Redesign einer bestehenden Website</option>
                            <option value="ai-visuals">KI-Visuals</option>
                            <option value="ai-video">KI-Video</option>
                            <option value="form">Anfrageformular</option>
                            <option value="other">Andere Anfrage</option>
                        </select>
                        <small class="field-error" data-error-for="service_type"></small>
                    </div>

                    <div class="form-row">
                        <label for="message">Ihre Nachricht</label>
                        <textarea id="message" name="message" rows="5" placeholder="Was möchten Sie umsetzen und was ist Ihnen dabei wichtig?" required minlength="10"></textarea>
                        <small class="field-error" data-error-for="message"></small>
                    </div>

                    <button class="button button-primary form-submit" type="submit">Anfrage senden</button>
                    <p class="form-status" role="status" aria-live="polite" data-form-status></p>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>© 2026 Nikita Web</p>
            <nav class="footer-links" aria-label="Rechtliche Informationen">
                <a href="#footer-notice" data-legal-link="Impressum">Impressum</a>
                <a href="#footer-notice" data-legal-link="Datenschutz">Datenschutz</a>
                <a href="#footer-notice" data-legal-link="Cookie-Einstellungen">Cookie-Einstellungen</a>
            </nav>
            <p class="footer-notice" id="footer-notice" aria-live="polite" data-footer-notice></p>
        </div>
    </footer>

    <script src="assets/js/main.js?v=<?php echo htmlspecialchars($jsVersion, ENT_QUOTES, 'UTF-8'); ?>" defer></script>
</body>
</html>
