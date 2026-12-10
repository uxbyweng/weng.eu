<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/helpers.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/head.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/text-blocks.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/screen.php';

$meta = [
    'title' => t('easy.meta.title'),
    'desc'  => t('easy.meta.desc'),
];
$cspNonce = $_SERVER['CSP_NONCE'] ?? null;
echo render_head($meta, $cspNonce);

// Platzhalter in den Texten (bereits sicheres HTML)
$replace = [
    '{email}' => '<a href="mailto:' . e(SITE_EMAIL) . '">' . e(SITE_EMAIL) . '</a>',
    '{form}'  => '<a href="' . e(url('/kontakt/')) . '">' . e(t('easy.contact.form')) . '</a>',
];

// Beispiele (gleiche Reihenfolge wie auf der Projektseite): Kürzel (Textschlüssel easy.ex.<id>.*), Bildpfad ohne Endung, Projektseite,
// Domain für den gezeichneten Browserrahmen (leer = der Screenshot enthält den Rahmen schon)
$examples = [
    ['pk',     'park-klinik/screen-park-klinik-home',           '/projekte/park-klinik/', 'park-klinik-birkenwerder.de'],
    ['pd',     'pangolin-doxx/screen-startseite-pangolin-doxx', '/projekte/pangolin-doxx/', 'pangolin-doxx.com'],
    ['lisa',   'lisa/screen-lisa-startseite',                   '/projekte/lisa/', 'lisa-yashodhara-haller.de'],
    ['strato', 'strato/screen-strato-home-2024',                '/projekte/strato/', 'strato.de'],
];
?>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

    <main id="main">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/breadcrumb.php'; ?>

        <!-- Hero: Text + Foto (Aufbau wie bei "Über mich") -->
        <section class="about-hero about-hero--square" aria-labelledby="easy-title">
            <div class="wrap about-hero__inner">
                <div class="about-hero__text">
                    <p class="eyebrow"><?= e(t('easy.eyebrow')) ?></p>
                    <h1 id="easy-title"><?= e(t('easy.title')) ?></h1>
                    <div class="easy-text easy-text--lead">
                        <?= render_text_blocks('easy.intro', $replace) ?>
                    </div>
                    <p class="easy-hero__link"><a class="more-link" href="<?= e(url('/')) ?>"><?= e(t('easy.normal')) ?> <?= chevron_icon() ?></a></p>
                </div>
                <figure class="about-hero__figure">
                    <?= img_picture('home/weng_profile_square', t('easy.portrait.alt'), ['sizes' => '(max-width: 899px) 250px, 320px', 'lazy' => false, 'priority' => 'high']) ?>
                </figure>
            </div>
        </section>

        <!-- Wer bin ich? -->
        <section class="section easy-section" aria-labelledby="easy-who">
            <div class="wrap">
                <h2 id="easy-who"><?= e(t('easy.who.title')) ?></h2>
                <div class="easy-text"><?= render_text_blocks('easy.who', $replace) ?></div>
            </div>
        </section>

        <!-- Was mache ich? + Erklärung "barrierefrei" -->
        <section class="section section--surface easy-section" aria-labelledby="easy-work">
            <div class="wrap">
                <h2 id="easy-work"><?= e(t('easy.work.title')) ?></h2>
                <div class="easy-text"><?= render_text_blocks('easy.work', $replace) ?></div>

                <?php /* div statt aside: der Kasten gehört zum Abschnitt und ist keine eigenständige Ergänzung (complementary-Landmark in main) */ ?>
                <div class="easy-box">
                    <h3 id="easy-barrier"><?= e(t('easy.barrier.title')) ?></h3>
                    <div class="easy-text"><?= render_text_blocks('easy.barrier', $replace) ?></div>
                </div>
            </div>
        </section>

        <!-- Beispiele -->
        <section class="section easy-section" aria-labelledby="easy-examples">
            <div class="wrap">
                <h2 id="easy-examples"><?= e(t('easy.examples.title')) ?></h2>
                <div class="easy-examples">
                    <?php foreach ($examples as [$id, $image, $href, $domain]): ?>
                        <article class="easy-example">
                            <?= $domain !== '' ? project_screen($image, t("easy.ex.$id.alt"), $domain) : project_picture($image, t("easy.ex.$id.alt")) ?>
                            <h3><?= e(t("easy.ex.$id.title")) ?></h3>
                            <div class="easy-text"><?= render_text_blocks("easy.ex.$id", $replace) ?></div>
                            <a class="project-link" href="<?= e(url($href)) ?>"><?= e(t('easy.examples.link')) ?><span class="visually-hidden">: <?= e(t("easy.ex.$id.title")) ?></span> <?= chevron_icon() ?></a>
                        </article>
                    <?php endforeach; ?>
                </div>
                <p class="easy-examples__note easy-text"><?= nl2br(e(t('easy.examples.note')), false) ?></p>
            </div>
        </section>

        <!-- Kontakt -->
        <section class="section section--surface easy-section easy-contact" aria-labelledby="easy-contact">
            <div class="wrap">
                <h2 id="easy-contact"><?= e(t('easy.contact.title')) ?></h2>
                <div class="easy-text"><?= render_text_blocks('easy.contact', $replace) ?></div>
            </div>
        </section>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
