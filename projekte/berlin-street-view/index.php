<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/helpers.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/head.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/case-study.php';

// Aufbau wie der Master projekte/park-klinik/index.php (Bausteine: includes/case-study.php).
$img = 'projects/berlin-street-view/';
// Screenshots ohne Browser-UI, den Rahmen zeichnet screen_frame() (includes/screen.php, Option 'frame')
$site = ['url' => 'berlin-street-view.de'];
$mobile = ['variant' => 'mobile'];
$meta = [
    'title'    => t('bsv.meta.title'),
    'desc'     => t('bsv.meta.desc'),
    'og_image' => img_url($img . 'screen-berlin-street-view-home-01', '.jpg'),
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
            $shot = ['dir' => $img, 'base' => 'screen-berlin-street-view-home-01', 'alt' => t('bsv.shot.alt'), 'caption' => t('bsv.shot.caption'), 'frame' => $site];
            case_head(t('bsv.eyebrow'), t('bsv.title'), t('bsv.lead'), [
                [t('bsv.facts.period'), e(t('bsv.facts.period.v'))],
                [t('bsv.facts.role'), e(t('bsv.facts.role.v'))],
                [t('bsv.facts.live'), case_ext_link('https://www.berlin-street-view.de/', 'berlin-street-view.de')],
                [t('bsv.facts.code'), case_ext_link('https://github.com/uxbyweng/berlin-street-view', 'GitHub')],
            ], $shot);

            case_glance(t('bsv.glance.title'), [
                ['icon' => 'map-pin', 'value' => t('bsv.glance.1.v'), 'text' => t('bsv.glance.1.t')],
                ['icon' => 'upload', 'value' => t('bsv.glance.2.v'), 'text' => t('bsv.glance.2.t')],
                ['icon' => 'lock', 'value' => t('bsv.glance.3.v'), 'text' => t('bsv.glance.3.t')],
                ['icon' => 'smartphone', 'value' => t('bsv.glance.4.v'), 'text' => t('bsv.glance.4.t')],
            ], ['Next.js', 'React', 'TypeScript', 'Tailwind CSS', 'shadcn/ui', 'MongoDB', 'Mongoose', 'Auth.js', 'MapLibre GL', 'Cloudinary', 'Vercel'], t('bsv.stack'));

            case_start(t('bsv.idea.title'), [t('bsv.idea.1'), t('bsv.idea.2')], array_map(
                fn(int $n): array => [t("bsv.goals.$n.t"), t("bsv.goals.$n.x")],
                [1, 2, 3, 4]
            ));

            case_steps(t('bsv.steps.title'), array_map(
                fn(int $n): array => ['t' => t("bsv.steps.$n.t"), 'x' => t("bsv.steps.$n.x")],
                [1, 2, 3, 4]
            ));

            case_slider(t('bsv.slider.label'), $img, array_merge([case_shot_slide($shot)], [
                ['base' => 'screen-berlin-street-view-home-02', 'alt' => t('bsv.home2.alt'), 'caption' => t('bsv.home2.caption'), 'frame' => $site],
                ['base' => 'screen-berlin-street-view-map-view', 'alt' => t('bsv.map.alt'), 'caption' => t('bsv.map.caption'), 'frame' => ['url' => 'berlin-street-view.de/map']],
                ['base' => 'screen-berlin-street-view-map-view-artwork-preview', 'alt' => t('bsv.mappreview.alt'), 'caption' => t('bsv.mappreview.caption'), 'frame' => ['url' => 'berlin-street-view.de/map']],
                ['base' => 'screen-berlin-street-view-artworks', 'alt' => t('bsv.artworks.alt'), 'caption' => t('bsv.artworks.caption'), 'frame' => ['url' => 'berlin-street-view.de/artworks']],
                ['base' => 'screen-berlin-street-view-artworks-detail', 'alt' => t('bsv.detail.alt'), 'caption' => t('bsv.detail.caption'), 'frame' => ['url' => 'berlin-street-view.de/artworks']],
                ['base' => 'screen-berlin-street-view-artworks-detail-fullscreen', 'alt' => t('bsv.fullscreen.alt'), 'caption' => t('bsv.fullscreen.caption'), 'frame' => ['url' => 'berlin-street-view.de/artworks']],
                // Smartphone-Ansichten gesammelt am Ende des Sliders
                ['base' => 'screen-berlin-street-view-mobile-home', 'alt' => t('bsv.m.home.alt'), 'caption' => t('bsv.m.home.caption'), 'frame' => $mobile],
                ['base' => 'screen-berlin-street-view-mobile-map', 'alt' => t('bsv.m.map.alt'), 'caption' => t('bsv.m.map.caption'), 'frame' => $mobile],
                ['base' => 'screen-berlin-street-view-mobile-map-preview', 'alt' => t('bsv.m.mappreview.alt'), 'caption' => t('bsv.m.mappreview.caption'), 'frame' => $mobile],
                ['base' => 'screen-berlin-street-view-mobile-artworks', 'alt' => t('bsv.m.artworks.alt'), 'caption' => t('bsv.m.artworks.caption'), 'frame' => $mobile],
                ['base' => 'screen-berlin-street-view-mobile-artwork-detail', 'alt' => t('bsv.m.detail.alt'), 'caption' => t('bsv.m.detail.caption'), 'frame' => $mobile],
                ['base' => 'screen-berlin-street-view-mobile-menu', 'alt' => t('bsv.m.menu.alt'), 'caption' => t('bsv.m.menu.caption'), 'frame' => $mobile],
            ]));

            case_start(t('bsv.next.title'), [t('bsv.next.1')], [], '', 'case-next');
            ?>

        </article>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
