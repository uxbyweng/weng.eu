<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/helpers.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/head.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/case-study.php';

// Aufbau wie der Master projekte/park-klinik/index.php (Bausteine: includes/case-study.php).
$img = 'projects/lisa/';
// Screenshots ohne Browser-UI, den Rahmen zeichnet screen_frame() (includes/screen.php, Option 'frame')
$site = ['url' => 'lisa-yashodhara-haller.de'];
$meta = [
    'title'    => t('lisa.meta.title'),
    'desc'     => t('lisa.meta.desc'),
    'og_image' => img_url($img . 'screen-lisa-startseite', '.jpg'),
];
$cspNonce = $_SERVER['CSP_NONCE'] ?? null;
echo render_head($meta, $cspNonce);
?>

<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

    <main id="main">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/breadcrumb.php'; ?>

        <article aria-labelledby="case-title">
            <?php
            $shot = ['dir' => $img, 'base' => 'screen-lisa-startseite', 'alt' => t('lisa.shot.alt'), 'caption' => t('lisa.shot.caption'), 'frame' => $site];
            case_head(t('lisa.eyebrow'), t('lisa.title'), t('lisa.lead'), [
                [t('lisa.facts.period'), e(t('lisa.facts.period.v'))],
                [t('lisa.facts.role'), e(t('lisa.facts.role.v'))],
                [t('lisa.facts.live'), case_ext_link('https://www.lisa-yashodhara-haller.de/', 'lisa-yashodhara-haller.de')],
            ], $shot);

            case_glance(t('lisa.results.title'), [
                ['icon' => 'gauge', 'value' => t('lisa.results.1.v'), 'text' => t('lisa.results.1.t')],
                ['icon' => 'shield', 'value' => t('lisa.results.2.v'), 'text' => t('lisa.results.2.t')],
                ['icon' => 'database', 'value' => t('lisa.results.3.v'), 'text' => t('lisa.results.3.t')],
                ['icon' => 'calendar', 'value' => t('lisa.results.4.v'), 'text' => t('lisa.results.4.t')],
            ], ['PHP 8', 'SQLite', 'HTML', 'CSS', 'Vanilla JS', 'pa11y-ci', 'GitHub Actions'], t('lisa.stack'), e(t('lisa.results.note')));

            case_start(t('lisa.start.title'), [t('lisa.start.1'), t('lisa.start.2')]);

            case_steps(t('lisa.steps.title'), array_map(
                fn(int $n): array => ['t' => t("lisa.steps.$n.t"), 'x' => t("lisa.steps.$n.x")],
                [1, 2, 3, 4]
            ));

            case_slider(t('lisa.slider.label'), $img, array_merge([case_shot_slide($shot)], [
                ['base' => 'screen-lisa-publikationen', 'alt' => t('lisa.pubs.alt'), 'caption' => t('lisa.pubs.caption'), 'frame' => $site],
                ['base' => 'screen-lisa-presse-media', 'alt' => t('lisa.media.alt'), 'caption' => t('lisa.media.caption'), 'frame' => $site],
                ['base' => 'screen-lisa-projekt-details', 'alt' => t('lisa.project.alt'), 'caption' => t('lisa.project.caption'), 'frame' => $site],
                ['base' => 'screen-lisa-styleguide', 'alt' => t('lisa.guide.alt'), 'caption' => t('lisa.guide.caption'), 'frame' => $site],
                // Admin-Bereich: Adresse bewusst leer (nicht öffentlich)
                ['base' => 'screen-lisa-admin', 'alt' => t('lisa.admin.alt'), 'caption' => t('lisa.admin.caption'), 'frame' => true],
                ['base' => 'screen-lisa-admin-publikationen', 'alt' => t('lisa.adminpub.alt'), 'caption' => t('lisa.adminpub.caption'), 'frame' => true],
            ]));
            ?>
            <?php // Kundenstimme: bewusst keine – das Zitat von 2023 war ein Dank vor Projektstart, kein Urteil über das Ergebnis ?>

        </article>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
