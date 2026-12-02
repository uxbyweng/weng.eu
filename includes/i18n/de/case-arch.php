<?php
// Konzeptentwurf: Website-Relaunch für ein Architektur- und Ingenieurbüro (/projekte/architekturbuero/). Ohne Auftrag in der
// Angebotsphase entstanden, nicht umgesetzt. ANONYM: kein Büroname, keine Projektnamen, keine Personen, kein Ort, keine Zahlen
// zur bestehenden Website, keine Preise, nichts aus dem Sanity-Projekt (IDs, Dataset).
// Belege für „Ich habe …“: Code des Sanity-Prototyps (lokales Repo, Stand 02.12.2026), Punkte nur so weit beschrieben, wie sie umgesetzt sind.
// Der Name des Büros steht in 'arch.client' (Steckbrief, Brotkrume, Kachel). Bei Freigabe des Namens zusätzlich Titel und
// Meta-Texte anpassen (sie sagen „ein Architektur- und Ingenieurbüro“) und den Schlüssel in en/case-arch.php löschen.
return [
  'arch.client' => 'Architektur- und Ingenieurbüro',

  'arch.meta.title' => 'Kuratiert statt chronologisch: Website-Konzept für ein Architektur- und Ingenieurbüro – Projekt',
  'arch.meta.desc'  => 'Konzept für den Relaunch der Website eines Architektur- und Ingenieurbüros: kuratierte Startseite, kombinierbare Filter, News mit Projektbezug. Zwei Prototypen mit Payload und Sanity im Vergleich.',

  // Kachel in der Projektübersicht (Name = arch.client, Text = arch.short)
  'arch.card.meta' => 'Konzeptentwurf · November 2026 · Analyse, Konzept, Gestaltung, Umsetzung',

  'arch.eyebrow' => 'Konzeptentwurf',
  'arch.title'   => 'Kuratiert statt chronologisch: Website-Konzept für ein Architektur- und Ingenieurbüro',
  'arch.short'   => 'Ein Architektur- und Ingenieurbüro plante den Relaunch seiner Website. Ich habe die Vorgaben des Büros weitergedacht und in zwei Prototypen mit unterschiedlichen Redaktionssystemen umgesetzt, um das passende System zu finden.',

  'arch.facts.client'   => 'Entwurf für',
  'arch.facts.period'   => 'Zeitraum',
  'arch.facts.period.v' => 'November 2026',
  'arch.facts.role'     => 'Rolle',
  'arch.facts.role.v'   => 'Analyse, Konzept, Gestaltung und technische Umsetzung, allein',
  'arch.facts.status'   => 'Status',
  'arch.facts.status.v' => 'Freier Konzeptentwurf, nicht beauftragt. Demo mit Beispielinhalten, lief nur lokal.',

  'arch.glance.title' => 'Auf einen Blick',
  'arch.glance.1.v'   => 'Kuratiert',
  'arch.glance.1.t'   => 'Die Redaktion bestimmt, was auf der Startseite steht, nicht das Datum.',
  'arch.glance.2.v'   => 'Filterbar',
  'arch.glance.2.t'   => 'Fünf Kategorien lassen sich kombinieren, jede Option zeigt ihre Trefferzahl.',
  'arch.glance.3.v'   => 'Zweisprachig',
  'arch.glance.3.t'   => 'Jedes Textfeld gibt es auf Deutsch und Englisch, mit Deutsch als Rückfall.',
  'arch.glance.4.v'   => 'Verglichen',
  'arch.glance.4.t'   => 'Zwei Redaktionssysteme mit demselben Inhaltsmodell als Prototyp gebaut.',
  'arch.stack'        => 'Tech-Stack',

  'arch.start.title' => 'Ausgangslage',
  'arch.start.1'     => 'Die bestehende Website des Büros enthält viele Projekte und Beiträge. So stellt sie sie heute dar:',
  'arch.start.g1.l'  => 'Startseite',
  'arch.start.g1.t'  => 'ein chronologischer Feed ohne Gewichtung.',
  'arch.start.g2.l'  => 'Filter',
  'arch.start.g2.t'  => 'Ort, Status und Typologie sind einzelne Archivseiten und lassen sich nicht kombinieren.',
  'arch.start.g3.l'  => 'Themen',
  'arch.start.g3.t'  => 'Es gibt keine Themen-Ebene, obwohl das Büro an Themen wie Holzbau oder Bauen im Bestand arbeitet.',
  'arch.start.g4.l'  => 'Bilder und Sprachen',
  'arch.start.g4.t'  => 'Viele Bilder haben keinen Alt-Text, die englische Fassung ist lückenhaft.',
  'arch.start.g5.l'  => 'Daten',
  'arch.start.g5.t'  => 'Die Inhalte sind besser als ihre Darstellung: viel Substanz, ausführliche Projektfakten, teils schon Verknüpfungen zwischen Projekten und Beiträgen.',
  'arch.start.after' => 'Daraus folgt: Der Relaunch ist zu einem großen Teil ein Daten- und Redaktionsprojekt.',

  'arch.brief.title' => 'Vorgaben des Büros',
  'arch.brief.1'     => 'Das Büro hat einen Anforderungskatalog und einen HTML-Prototyp mitgeliefert. Darin waren gesetzt:',
  'arch.brief.g1.l'  => 'Startseite',
  'arch.brief.g1.t'  => 'kuratiert statt chronologisch',
  'arch.brief.g2.l'  => 'Navigation',
  'arch.brief.g2.t'  => 'neu aufgebaut',
  'arch.brief.g3.l'  => 'Redaktionssystem',
  'arch.brief.g3.t'  => 'strukturiert, auf Deutsch und Englisch',
  'arch.brief.g4.l'  => 'Barrierefreiheit',
  'arch.brief.g4.t'  => 'als Anforderung an die ganze Website',
  'arch.brief.g5.l'  => 'Einordnung',
  'arch.brief.g5.t'  => 'Leistung, Thema, Typologie, Status und Ort, dazu ein Facettenfilter',
  'arch.brief.g6.l'  => 'Projektseiten',
  'arch.brief.g6.t'  => 'als Geschichte aus Bild und Text',
  'arch.brief.g7.l'  => 'News',
  'arch.brief.g7.t'  => 'als Tabelle',
  'arch.brief.g8.l'  => 'KI-Funktionen',
  'arch.brief.g8.t'  => 'optional',
  'arch.brief.after' => 'Diese Punkte stammen vom Büro. Was ich daraus gemacht habe, steht im nächsten Abschnitt.',

  'arch.approach.title' => 'Was ich weitergedacht habe',
  'arch.approach.1.t'   => 'Startseite aus Vorlagen statt festem Raster',
  'arch.approach.1.x'   => 'Im Prototyp des Büros hatte jedes Modul feste Spalten. So kann eine Redaktion nicht arbeiten. Ich habe drei Vorlagen mit Plätzen für Projekte, News und Themen gebaut, die Redaktion legt nur die Reihenfolge fest. Passt das Bildformat eines Projekts nicht zum Platz, erscheint es als Textzelle. Die Website beschneidet kein Bild. Sind mehr Projekte gesetzt, als die Vorlage Plätze hat, wiederholt sie sich. Auf dem Smartphone stehen zwei Hochformate nebeneinander. In der Demo lässt sich die Vorlage umschalten.',
  'arch.approach.2.t'   => 'Eine Logik für die Navigation',
  'arch.approach.2.x'   => 'Im Prototyp führten manche Navigationspunkte zu Filtern, andere zu eigenen Seiten, und es gab drei verschiedene Leistungslisten. Bei mir führt jede Leistung und jedes Thema auf die Projektübersicht mit dem passenden Filter. Die Leistungen stehen an einer Stelle im Redaktionssystem und erscheinen von dort im Kopf, im Filter und auf der Projektseite.',
  'arch.approach.3.t'   => 'Filter mit Trefferzahl',
  'arch.approach.3.x'   => 'Die fünf Kategorien lassen sich kombinieren. Jede Option zeigt, wie viele Projekte sie bei der aktuellen Auswahl findet, Optionen ohne Treffer sind markiert. Führt eine Auswahl doch ins Leere, bietet die Seite das Zurücksetzen an. Der Filterzustand steht in der Adresse, eine Auswahl lässt sich also als Link teilen. Die Ergebnisse gibt es als Galerie oder als Liste.',
  'arch.approach.4.t'   => 'News mit Projektbezug',
  'arch.approach.4.x'   => 'Die News-Tabelle zeigt zu jeder Meldung die verknüpften Projekte. Die Redaktion setzt die Verknüpfung einmal an der News. Die Projektseite zeigt die passenden News dann von selbst an.',
  'arch.approach.5.t'   => 'Barrierefreiheit im Code',
  'arch.approach.5.x'   => 'Graue Schrift hat einen Kontrast von rund 7 : 1, im Prototyp lag er bei etwa 3,5 : 1. Videos laden erst nach einem Klick, vorher gibt es keine Verbindung zum Videodienst. Die Wiedergabe lässt sich anhalten und schließen. Alle Bedienelemente sind beschriftet, Menü und Filterdialog halten den Fokus und schließen mit Esc. Systematisch getestet habe ich das im Entwurf noch nicht.',
  'arch.approach.6.t'   => 'Vollständigere Projektfakten',
  'arch.approach.6.x'   => 'Jedes Projekt hat Felder für Bauherr, Fertigstellung, Leistungsphasen, Fläche, Baustoffe und externe Beteiligte mit ihrer Rolle. So geht bei der Übernahme der bestehenden Inhalte nichts verloren.',

  'arch.cms.title' => 'Redaktionssystem',
  'arch.cms.1'     => 'Welches Redaktionssystem passt zum Büro? Um das zu klären, habe ich zwei Prototypen mit demselben Inhaltsmodell und derselben Gestaltung gebaut: einen mit Payload, einen mit Sanity.',
  'arch.cms.2'     => 'Das Modell hat sechs Inhaltstypen: Projekt, News, Leistung, Thema, Startseite und Medien. Projekte bestehen aus Blöcken für Bild, Text, Bildpaar, Plan und Video, die Reihenfolge ist frei. Jedes Textfeld hat eine deutsche und eine englische Fassung. Fehlt die englische, erscheint die deutsche. Bilder sind eigene Einträge mit Alt-Text in beiden Sprachen und lassen sich mehrfach verwenden.',
  'arch.cms.3'     => 'Meine Empfehlung war Sanity: Die kleine Redaktion bekommt eine fertige Oberfläche mit Entwürfen und automatischem Speichern, und niemand muss einen eigenen Server betreiben. Als Bedingung habe ich eine schriftliche Klärung des Datenschutzes genannt. Payload wäre die bessere Wahl, wenn das Büro alles selbst betreiben und kontrollieren will.',

  'arch.learn.title' => 'Was ich daraus mitnehme',
  'arch.learn.1'     => 'Ein Relaunch ist zu einem großen Teil Daten- und Redaktionsarbeit. Ist das Inhaltsmodell klar, hängt die Oberfläche kaum am Redaktionssystem: Beim Wechsel von Payload zu Sanity habe ich vor allem die Datenschicht neu geschrieben, die Gestaltung blieb gleich.',

  // Bilder: Bildunterschrift erklärt, Alt-Text beschreibt. Alt-Texte erst mit den echten Screenshots schreiben.
  'arch.shot.alt'     => '[Platzhalter] Startseite des Entwurfs: was auf dem Bild zu sehen ist',
  'arch.shot.caption' => 'Startseite: Projekte, News und Themen in einem Raster aus Vorlagen',

  'arch.slider.label' => 'Bilder des Entwurfs: Startseite, Redaktionssystem und zwei Unterseiten',
  'arch.cms.alt'      => '[Platzhalter] Ansicht im Redaktionssystem: was auf dem Bild zu sehen ist',
  'arch.cms.caption'  => 'Im Redaktionssystem legt die Redaktion Projekte, News, Leistungen und Themen an und verknüpft sie.',
  'arch.page1.alt'     => '[Platzhalter] Unterseite 1 des Entwurfs: was auf dem Bild zu sehen ist',
  'arch.page1.caption' => '[Platzhalter] Unterseite 1: was das Bild erklärt',
  'arch.page2.alt'     => '[Platzhalter] Unterseite 2 des Entwurfs: was auf dem Bild zu sehen ist',
  'arch.page2.caption' => '[Platzhalter] Unterseite 2: was das Bild erklärt',
];
