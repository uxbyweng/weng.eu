<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/helpers.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/head.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/case-study.php';

// Konzeptentwurf (nicht beauftragt) für den Website-Relaunch eines Architektur- und Ingenieurbüros. Aufbau wie der Master
// projekte/park-klinik/index.php. ANONYM halten, Regeln im Kopf von includes/i18n/de/case-arch.php.
// Verbergen bei Bedarf: HIDDEN_PAGES in includes/config.php (noindex, nicht in der Übersicht).
// Texte: includes/i18n/<de|en>/case-arch.php. Der Name des Büros steht in 'arch.client'.
// Bilder: src/img/projects/architekturbuero/ (Dummys 1200 × 800 aus docs/architekturbuero-dummys/). Ersetzen ohne Code:
// echtes Bild mit demselben Namen ablegen (PNG, JPG oder WebP), den Dummy löschen (ein Name = eine Datei), `bun run build`.
$img = 'projects/architekturbuero/';
$client = t('arch.client');
$meta = [
    'title'    => t('arch.meta.title'),
    'desc'     => t('arch.meta.desc'),
    'og_image' => img_url($img . 'architekturbuero-01-hauptscreen', '.jpg'), // Fallback immer JPG (Regel in scripts/images.ts)
    // Brotkrume selbst vorgeben, damit der Name des Büros nur in 'arch.client' steht
    'trail'    => [
        ['label' => t('crumb.home'), 'href' => url('/')],
        ['label' => t('crumb.projekte'), 'href' => url('/projekte/')],
        ['label' => $client, 'href' => null],
    ],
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
            $shot = ['dir' => $img, 'base' => 'architekturbuero-01-hauptscreen', 'alt' => t('arch.shot.alt'), 'caption' => t('arch.shot.caption')];
            case_head(t('arch.eyebrow'), t('arch.title'), t('arch.short'), [
                [t('arch.facts.client'), e($client)],
                [t('arch.facts.period'), e(t('arch.facts.period.v'))],
                [t('arch.facts.role'), e(t('arch.facts.role.v'))],
                [t('arch.facts.status'), e(t('arch.facts.status.v'))],
            ], $shot);

            case_glance(t('arch.glance.title'), [
                ['icon' => 'grid', 'value' => t('arch.glance.1.v'), 'text' => t('arch.glance.1.t')],
                ['icon' => 'sliders', 'value' => t('arch.glance.2.v'), 'text' => t('arch.glance.2.t')],
                ['icon' => 'languages', 'value' => t('arch.glance.3.v'), 'text' => t('arch.glance.3.t')],
                ['icon' => 'database', 'value' => t('arch.glance.4.v'), 'text' => t('arch.glance.4.t')],
            ], ['Next.js 16', 'React 19', 'TypeScript', 'Sanity', 'Payload', 'GROQ', 'Portable Text', 'CSS'], t('arch.stack'));

            // Ausgangslage (bestehende Website) und Vorgaben des Büros getrennt von meinem Beitrag (case_steps)
            $pairs = fn(string $prefix, int $count): array => array_map(
                fn(int $n): array => [t("$prefix.g$n.l"), t("$prefix.g$n.t")],
                range(1, $count)
            );
            case_start(t('arch.start.title'), [t('arch.start.1')], $pairs('arch.start', 5), e(t('arch.start.after')));
            case_start(t('arch.brief.title'), [t('arch.brief.1')], $pairs('arch.brief', 8), e(t('arch.brief.after')), 'case-brief');

            case_steps(t('arch.approach.title'), array_map(
                fn(int $n): array => ['t' => t("arch.approach.$n.t"), 'x' => t("arch.approach.$n.x")],
                range(1, 6)
            ));

            case_start(t('arch.cms.title'), [t('arch.cms.1'), t('arch.cms.2'), t('arch.cms.3')], [], '', 'case-cms');
            case_start(t('arch.learn.title'), [t('arch.learn.1')], [], '', 'case-learn');

            case_slider(t('arch.slider.label'), $img, [
                case_shot_slide($shot),
                ['base' => 'architekturbuero-02-sanity-cms', 'alt' => t('arch.cms.alt'), 'caption' => t('arch.cms.caption')],
                ['base' => 'architekturbuero-03-unterseite-1', 'alt' => t('arch.page1.alt'), 'caption' => t('arch.page1.caption')],
                ['base' => 'architekturbuero-04-unterseite-2', 'alt' => t('arch.page2.alt'), 'caption' => t('arch.page2.caption')],
            ]);
            ?>
        </article>
    </main>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
