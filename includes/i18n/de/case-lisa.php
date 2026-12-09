<?php
// Projekt Prof. Dr. Lisa Y. Haller (/projekte/lisa/). Stand 09.12.2026: Redesign Nov./Dez. 2026 (vorher Relaunch März 2024).
// Quellen: Repo C:\Dev\lisa-yashodhara-haller.de (README, Git-Verlauf, docs/todo-gesamtliste.md mit PageSpeed-Messungen vom 02. und 07.12.2026,
// docs/a11ty-summery.md), Briefing von Lisa vom 24.11.2026, Angaben des Inhabers. TODO Inhaber: Texte gegenlesen.
return [
  'crumb.lisa'          => 'Prof. Dr. Lisa Y. Haller',

  'lisa.meta.title'     => 'Prof. Dr. Lisa Y. Haller: Redesign mit Admin-Bereich – Projekt',
  'lisa.meta.desc'      => 'Neuer Webauftritt für Prof. Dr. Lisa Y. Haller: akademisches Design, eigener Admin-Bereich, barrierefrei nach WCAG 2.2 AA. PageSpeed 97 mobil, 100 Desktop.',

  'lisa.eyebrow'        => 'Kundenprojekt',
  'lisa.title'          => 'Prof. Dr. Lisa Y. Haller: Ein Webauftritt, der zur Professorin passt',
  'lisa.lead'           => 'Mit der Professur bekam die Website eine neue Aufgabe: Sie sollte das akademische Profil zeigen und Publikationen, Lehre und Vorträge in den Mittelpunkt stellen. In knapp zwei Wochen habe ich sie neu gestaltet und umgesetzt, mit eigenem Admin-Bereich und barrierefrei nach WCAG 2.2 AA.',

  'lisa.facts.period'   => 'Zeitraum',
  'lisa.facts.period.v' => 'Redesign Nov./Dez. 2026, erster Relaunch März 2024',
  'lisa.facts.role'     => 'Rolle',
  'lisa.facts.role.v'   => 'Konzept, Design, Frontend, PHP-Backend',
  'lisa.facts.live'     => 'Live',

  'lisa.shot.alt'       => 'Startseite der Website von Prof. Dr. Lisa Y. Haller: Name als Überschrift und Einleitungstext links, Porträtfoto rechts',
  'lisa.shot.caption'   => 'Startseite nach dem Redesign',

  'lisa.results.title'  => 'Auf einen Blick',
  'lisa.results.1.v'    => '97 / 100',
  'lisa.results.1.t'    => 'PageSpeed-Performance mobil und am Desktop; mobil lädt das größte Element nach 2,6 statt 4,4 Sekunden',
  'lisa.results.2.v'    => 'WCAG 2.2 AA',
  'lisa.results.2.t'    => 'alle 55 Kriterien einzeln geprüft, Textkontraste sogar auf AAA-Niveau (7 : 1)',
  'lisa.results.3.v'    => 'Admin-Bereich',
  'lisa.results.3.t'    => 'Vorträge, Presse, Publikationen und Lehre pflegt sie selbst, ohne CMS',
  'lisa.results.4.v'    => '2 Wochen',
  'lisa.results.4.t'    => 'vom ersten Entwurf bis zum Livegang am 07.12.2026',
  'lisa.results.note'   => 'PageSpeed Insights, Startseite, gemessen am 02.12.2026 (alte Seite) und 07.12.2026 (neue Seite). Barrierefreiheit: eigene Prüfung, keine Zertifizierung.',

  'lisa.start.title'    => 'Ausgangslage',
  'lisa.start.1'        => 'Im März 2024 hatte ich die Website von WordPress auf handgebautes PHP umgestellt: deutlich schneller und ohne CMS. Inzwischen ist Lisa Y. Haller Professorin für Sozialpolitik an der Hochschule Neubrandenburg. Die Seite von 2024 funktionierte gut, war aber vor der Professur entstanden. Der Auftritt sollte die neue Rolle sichtbar machen, und Inhalte sollte sie künftig selbst pflegen können, statt jede Änderung über mich laufen zu lassen.',
  'lisa.start.2'        => 'Gesucht war ein Auftritt, der zu einer Professorin passt: klar und ruhig, mit Publikationen, Lehre, Vorträgen und Medien im Mittelpunkt, gut auffindbar, für alle zugänglich und von ihr selbst pflegbar.',

  'lisa.steps.title'    => 'Vorgehen',
  'lisa.steps.1.t'      => 'Entwurf & Abstimmung',
  'lisa.steps.1.x'      => 'Ausgehend von Logo und vorhandenen Inhalten entstand ein Entwurf für Startseite, Profil, Publikationen, Forschung, Lehre, Medien und Kontakt, jeweils auch mobil. Nach der Präsentation habe ich ihn als verdeckte Vorschau umgesetzt und Lisa Y. Hallers Rückmeldungen in mehreren Runden eingearbeitet.',
  'lisa.steps.2.t'      => 'Design & Frontend',
  'lisa.steps.2.x'      => 'Eine ruhige, akademische Gestaltung mit der Serifenschrift Newsreader und Public Sans, Rot als Markenfarbe, Petrol und Gold für die Bereiche. Ein Stylesheet, Vanilla JS nur als Ergänzung: Alle Inhalte stehen im ersten HTML, Filter, Suche und Videos funktionieren auch ohne JavaScript. Ein interner Styleguide hält die Regeln fest.',
  'lisa.steps.3.t'      => 'Inhalte & Admin-Bereich',
  'lisa.steps.3.x'      => 'Rund 50 Publikationen mit Covern, Suche und Zitierfunktion, 78 Vorträge, 11 Projektseiten und eine Suche über die ganze Website. Vorträge, Presse und Medien, Publikationen und Lehre pflegt sie selbst in einem Admin-Bereich mit PHP und SQLite: mit Rollen, Bild-Upload, Backups und Änderungsprotokoll.',
  'lisa.steps.4.t'      => 'Barrierefreiheit, Leistung & Livegang',
  'lisa.steps.4.x'      => 'Geprüft nach WCAG 2.2 AA mit pa11y-ci, eigenen Puppeteer-Skripten für Reflow, Textabstände und Tastatur sowie mit dem Screenreader NVDA. Eine GitHub Action prüft seitdem jede Änderung. Livegang am 07.12.2026 mit 301-Weiterleitungen, Sitemap und llms.txt.',

  'lisa.stack' => 'Tech-Stack',
  'lisa.slider.label' => 'Bilder der Website und des Admin-Bereichs',

  'lisa.pubs.alt'       => 'Die Seite „Publikationen“: Überschrift und Einleitung, darunter der Bereich „Bücher“ mit Karten aus Cover, Art, Titel, Untertitel, Verlag und Jahr',
  'lisa.pubs.caption'   => 'Publikationen: Bücher, Beiträge und Policy Paper seit 2009',
  'lisa.media.alt'      => 'Die Seite „Presse und Medien“: Einleitung auf petrolfarbener Fläche, darunter drei Beitragskarten mit Bild, Art, Datum und Quelle',
  'lisa.media.caption'  => 'Presse und Medien: Beiträge zum Lesen, Sehen und Hören',
  'lisa.project.alt'     => 'Projektseite „KKK – Körper, Kinder, Kassensturz“: Titel und Untertitel links, Illustration einer Familie rechts, darunter Einleitung und Projektdaten',
  'lisa.project.caption' => 'Projektseite mit Einleitung und Projektdaten',
  'lisa.guide.alt'      => 'Styleguide der Website: Einleitung mit einer Grafik der Gestaltungsebenen, darunter Inhaltsverzeichnis und Farbmuster',
  'lisa.guide.caption'  => 'Styleguide mit Farben, Schrift und Bausteinen',
  'lisa.admin.alt'      => 'Startseite des Admin-Bereichs: Karten für Vorträge, Presse, Publikationen und Lehre, darunter für Änderungsprotokoll, Konto und Benutzer',
  'lisa.admin.caption'  => 'Admin-Bereich: Inhalte und Verwaltung auf einen Blick',
  'lisa.adminpub.alt'     => 'Publikationen im Admin-Bereich: Suche mit Filter, Liste mit Cover, Jahr und Aktionen, rechts die Backups',
  'lisa.adminpub.caption' => 'Publikationen verwalten: suchen, bearbeiten, kopieren, ausblenden, sichern',
];
