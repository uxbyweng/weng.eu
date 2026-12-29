<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/helpers.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/head.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/case-study.php';

// Aufbau wie der Master projekte/park-klinik/index.php (Bausteine: includes/case-study.php). Texte: includes/i18n/<de|en>/case-hausarzt.php
$img = 'projects/hausarztpraxis-mengel/';
// Screenshots ohne Browser-UI, den Rahmen zeichnet screen_frame() (includes/screen.php, Option 'frame')
$site = ['url' => 'hausarztpraxis-rosslau.de'];
$meta = [
    'title'    => t('hpcase.meta.title'),
    'desc'     => t('hpcase.meta.desc'),
    'og_image' => img_url($img . 'screen-startseite-hausarztpraxis-mengel', '.jpg'),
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
            $shot = ['dir' => $img, 'base' => 'screen-startseite-hausarztpraxis-mengel', 'alt' => t('hpcase.shot.alt'), 'caption' => t('hpcase.shot.caption'), 'frame' => $site];
            case_head(t('hpcase.eyebrow'), t('hpcase.title'), t('hpcase.lead'), [
                [t('hpcase.facts.period'), e(t('hpcase.facts.period.v'))],
                [t('hpcase.facts.role'), e(t('hpcase.facts.role.v'))],
                [t('hpcase.facts.live'), case_ext_link('https://www.hausarztpraxis-rosslau.de/', 'hausarztpraxis-rosslau.de', true)],
            ], $shot);

            case_glance(t('hpcase.results.title'), [
                ['icon' => 'gauge', 'value' => t('hpcase.results.1.v'), 'text' => t('hpcase.results.1.t')],
                ['icon' => 'shield', 'value' => t('hpcase.results.2.v'), 'text' => t('hpcase.results.2.t')],
                ['icon' => 'languages', 'value' => t('hpcase.results.3.v'), 'text' => t('hpcase.results.3.t')],
                ['icon' => 'lock', 'value' => t('hpcase.results.4.v'), 'text' => t('hpcase.results.4.t')],
            ], ['PHP 8.4', 'SQLite', 'HTML', 'CSS', 'Vanilla JS', 'JSON-LD', 'GitHub Actions'], t('hpcase.stack'));

            case_start(t('hpcase.start.title'), [t('hpcase.start.1')]);

            case_steps(t('hpcase.work.title'), array_map(
                fn(int $n): array => ['t' => t("hpcase.work.$n.t"), 'x' => t("hpcase.work.$n.x")],
                [1, 2, 3, 4]
            ));

            case_slider(t('hpcase.slider.label'), $img, array_merge([case_shot_slide($shot)], [
                ['base' => 'screen-startseite-mobile-hausarztpraxis-mengel', 'alt' => t('hpcase.mobile.alt'), 'caption' => t('hpcase.mobile.caption'), 'frame' => ['variant' => 'mobile']],
                ['base' => 'screen-sprechzeiten-hausarztpraxis-mengel', 'alt' => t('hpcase.hours.alt'), 'caption' => t('hpcase.hours.caption'), 'frame' => $site],
                ['base' => 'screen-sprechzeiten-mobile-hausarztpraxis-mengel', 'alt' => t('hpcase.hoursmobile.alt'), 'caption' => t('hpcase.hoursmobile.caption'), 'frame' => ['variant' => 'mobile']],
                ['base' => 'screen-admin-uebersicht-hausarztpraxis-mengel', 'alt' => t('hpcase.admin.alt'), 'caption' => t('hpcase.admin.caption'), 'frame' => $site],
                ['base' => 'screen-admin-news-hausarztpraxis-mengel', 'alt' => t('hpcase.admin2.alt'), 'caption' => t('hpcase.admin2.caption'), 'frame' => $site],
            ]));
            ?>

        </article>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
