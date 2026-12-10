<?php
declare(strict_types=1);

/**
 * Screen-Komponente: setzt einen reinen Screenshot (ohne Browser-UI) in einen gezeichneten Rahmen.
 *   desktop  Browserfenster: Leiste mit drei Punkten und Adressfeld (Schloss + URL)
 *   mobile   Smartphone: schlanker Gehäuserand mit Kamera-Punkt
 *
 * Der Rahmen ist reine Deko (aria-hidden). Lesbar sind nur alt-Text und Bildunterschrift. Ist die URL inhaltlich wichtig,
 * gehört sie deshalb in die caption, nicht nur in die Adressleiste. CSS: src/css/screen.css.
 *
 * Das Bild läuft über die Bild-Pipeline (img_picture() in helpers.php): WebP-Varianten, srcset, Fallback sowie
 * width/height kommen aus dem Manifest. Der Screenshot liegt dafür als Original in src/img/ (PNG oder JPG, ohne Browserrahmen).
 *
 * Beispiel:
 *   echo screen_frame('projects/lisa/screen-lisa-startseite', 'Startseite mit Porträt und Einleitung', [
 *       'url'     => 'lisa-yashodhara-haller.de',
 *       'caption' => 'Startseite, Desktop',
 *   ]);
 */

require_once __DIR__ . '/helpers.php';

if (!function_exists('screen_frame')) {
  /**
   * @param string $key Bildschlüssel: Pfad ab src/img ohne Endung, z. B. 'projects/lisa/screen-lisa-startseite'
   * @param string $alt Alternativtext ('' nur, wenn ein umgebender Link den Namen trägt, siehe href/label)
   * @param array{
   *   variant?: 'desktop'|'mobile',
   *   url?: string,
   *   caption?: string,
   *   lazy?: bool,
   *   priority?: string,
   *   crop?: bool,
   *   sizes?: string,
   *   small_below?: int,
   *   width?: int,
   *   height?: int,
   *   class?: string,
   *   href?: string,
   *   label?: string
   * } $opt
   *   variant      'desktop' (Standard) oder 'mobile'
   *   url          Text in der Adressleiste (nur desktop, optional)
   *   caption      Bildunterschrift (<figcaption>)
   *   lazy         Standard true; false für Bilder im ersten Bildschirm
   *   priority     'high' für das LCP-Bild (fetchpriority)
   *   crop         true = feste Höhe, oben angeschnitten (lange Ganzseiten-Screenshots)
   *   sizes, small_below, width, height  werden an img_picture() durchgereicht
   *   class        zusätzliche Klassen am <figure>
   *   href, label  Rahmen und Bild als Link (label = aria-label des Links)
   */
  function screen_frame(string $key, string $alt, array $opt = []): string {
    // Ohne Manifest-Eintrag kein leerer Rahmen, sondern nur der Hinweis-Kommentar aus img_picture()
    if (!isset(img_manifest()[$key])) return img_picture($key, $alt);

    $variant = ($opt['variant'] ?? 'desktop') === 'mobile' ? 'mobile' : 'desktop';
    $classes = 'screen screen--' . $variant;
    if (!empty($opt['crop'])) $classes .= ' screen--crop';
    if (!empty($opt['class'])) $classes .= ' ' . $opt['class'];

    $imgOpts = ['class' => 'screen__img', 'lazy' => $opt['lazy'] ?? true];
    foreach (['sizes', 'priority', 'small_below', 'width', 'height'] as $name) {
      if (isset($opt[$name])) $imgOpts[$name] = $opt[$name];
    }

    $inner = '';
    if ($variant === 'desktop') {
      $url = (string) ($opt['url'] ?? '');
      $inner .= '<div class="screen__bar" aria-hidden="true">'
        . '<span class="screen__dots"><span></span><span></span><span></span></span>'
        . '<span class="screen__url">';
      if ($url !== '') {
        // Schloss in derselben Form wie case_icon('lock') (Lucide, 24er Raster, Strich 2)
        $inner .= '<svg class="screen__lock" viewBox="0 0 24 24" aria-hidden="true" focusable="false">'
          . '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>'
          . '<span class="screen__url-text">' . e($url) . '</span>';
      }
      $inner .= '</span></div>';
    }
    $inner .= img_picture($key, $alt, $imgOpts);

    $frame = '<div class="screen__frame">' . $inner . '</div>';
    if (!empty($opt['href'])) {
      $label = isset($opt['label']) ? ' aria-label="' . e($opt['label']) . '"' : '';
      $frame = '<a class="screen__link" href="' . e($opt['href']) . '"' . $label . '>' . $frame . '</a>';
    }

    $caption = (string) ($opt['caption'] ?? '');
    $figcaption = $caption !== '' ? '<figcaption class="screen__caption">' . e($caption) . '</figcaption>' : '';

    return '<figure class="' . e($classes) . '">' . $frame . $figcaption . '</figure>';
  }
}

if (!function_exists('project_screen')) {
  /**
   * Projekt-Kachel (Startseite, Projektübersicht, Einfache Sprache) mit gezeichnetem Browserrahmen.
   * Gegenstück zu project_picture() in helpers.php für Screenshots ohne Browser-UI. $base = Schlüssel ab projects/.
   */
  function project_screen(string $base, string $alt, string $url = '', bool $lazy = true): string {
    return screen_frame('projects/' . $base, $alt, [
      'class' => 'project-screen', 'url' => $url, 'sizes' => '(min-width: 800px) 40vw, 100vw', 'lazy' => $lazy,
    ]);
  }
}
