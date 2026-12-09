<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/helpers.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/head.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/case-study.php';

// Aufbau wie der Master projekte/park-klinik/index.php (Bausteine: includes/case-study.php).
$img = 'projects/strato/';
// Screenshots ohne Browser-UI, den Rahmen zeichnet screen_frame() (includes/screen.php, Option 'frame')
$site = ['url' => 'strato.de'];
$meta = [
    'title'    => t('strato.meta.title'),
    'desc'     => t('strato.meta.desc'),
    'og_image' => img_url($img . 'screen-strato-home-2024', '.jpg'),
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
            $shot = ['dir' => $img, 'base' => 'screen-strato-home-2024', 'alt' => t('strato.shot.alt'), 'caption' => t('strato.shot.caption'), 'frame' => $site];
            case_head(t('strato.eyebrow'), t('strato.title'), t('strato.lead'), [
                [t('strato.facts.period'), e(t('strato.facts.period.v'))],
                [t('strato.facts.role'), e(t('strato.facts.role.v'))],
                [t('strato.facts.live'), case_ext_link('https://www.strato.de', 'strato.de')],
            ], $shot);

            case_glance(t('strato.results.title'), [
                ['icon' => 'calendar', 'value' => t('strato.results.1.v'), 'text' => t('strato.results.1.t')],
                ['icon' => 'cart', 'value' => t('strato.results.2.v'), 'text' => t('strato.results.2.t')],
                ['icon' => 'smartphone', 'value' => t('strato.results.3.v'), 'text' => t('strato.results.3.t')],
                ['icon' => 'eye', 'value' => t('strato.results.4.v'), 'text' => t('strato.results.4.t')],
            ], ['Bootstrap 5', 'Eleventy', 'Nunjucks', 'Imperia CMS', 'Strapi', 'GitLab', 'Jenkins', 'Figma'], t('strato.stack'));

            case_steps(t('strato.work.title'), array_map(
                fn(int $n): array => ['t' => t("strato.work.$n.t"), 'x' => t("strato.work.$n.x")],
                [1, 2, 3, 4]
            ));

            // Slider: nach dem Kopfbild (2024) rückwärts bis 2014
            case_slider(t('strato.slider.label'), $img, array_merge([case_shot_slide($shot)], [
                ['base' => 'screen-strato-home-2023', 'alt' => t('strato.y2023.alt'), 'caption' => t('strato.y2023.caption'), 'frame' => $site],
                ['base' => 'screen-strato-home-2022', 'alt' => t('strato.y2022.alt'), 'caption' => t('strato.y2022.caption'), 'frame' => $site],
                ['base' => 'screen-strato-shops-2021', 'alt' => t('strato.shops2021.alt'), 'caption' => t('strato.shops2021.caption'), 'frame' => $site],
                ['base' => 'screen-strato-home-2020', 'alt' => t('strato.y2020.alt'), 'caption' => t('strato.y2020.caption'), 'frame' => $site],
                ['base' => 'screen-strato-home-2019', 'alt' => t('strato.y2019.alt'), 'caption' => t('strato.y2019.caption'), 'frame' => $site],
                ['base' => 'screen-strato-sommer-aktion-2019', 'alt' => t('strato.summer2019.alt'), 'caption' => t('strato.summer2019.caption'), 'frame' => $site],
                ['base' => 'screen-strato-home-2018', 'alt' => t('strato.y2018.alt'), 'caption' => t('strato.y2018.caption'), 'frame' => $site],
                ['base' => 'screen-strato-home-2017', 'alt' => t('strato.y2017.alt'), 'caption' => t('strato.y2017.caption'), 'frame' => $site],
                ['base' => 'screen-strato-home-2014', 'alt' => t('strato.y2014.alt'), 'caption' => t('strato.y2014.caption'), 'frame' => $site],
            ]));
            ?>

        </article>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
