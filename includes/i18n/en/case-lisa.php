<?php
// Project Prof. Dr. Lisa Y. Haller (/en/projekte/lisa/). TODO Inhaber: Übersetzung prüfen – das ist die Außendarstellung auf Englisch.
return [
  'crumb.lisa'          => 'Prof. Dr. Lisa Y. Haller',

  'lisa.meta.title'     => 'Prof. Dr. Lisa Y. Haller: Redesign with admin area – Project',
  'lisa.meta.desc'      => 'A new web presence for Prof. Dr. Lisa Y. Haller: academic design, a custom admin area, accessible to WCAG 2.2 AA. PageSpeed 97 on mobile, 100 on desktop.',

  'lisa.eyebrow'        => 'Client project',
  'lisa.title'          => 'Prof. Dr. Lisa Y. Haller: a web presence that fits a professor',
  'lisa.lead'           => 'With the professorship, the website took on a new role: it should show her academic profile and put publications, teaching and talks at the centre. In just under two weeks I redesigned and rebuilt it, with a custom admin area and accessible to WCAG 2.2 AA.',

  'lisa.facts.period'   => 'Period',
  'lisa.facts.period.v' => 'Redesign Nov/Dec 2026, first relaunch March 2024',
  'lisa.facts.role'     => 'Role',
  'lisa.facts.role.v'   => 'Concept, design, frontend, PHP backend',
  'lisa.facts.live'     => 'Live',

  'lisa.shot.alt'       => 'Home page of the website of Prof. Dr. Lisa Y. Haller: name as headline and intro text on the left, portrait photo on the right',
  'lisa.shot.caption'   => 'Home page after the redesign',

  'lisa.results.title'  => 'At a glance',
  'lisa.results.1.v'    => '97 / 100',
  'lisa.results.1.t'    => 'PageSpeed performance on mobile and desktop; on mobile the largest element now loads after 2.6 instead of 4.4 seconds',
  'lisa.results.2.v'    => 'WCAG 2.2 AA',
  'lisa.results.2.t'    => 'all 55 criteria checked one by one, text contrast even at AAA level (7:1)',
  'lisa.results.3.v'    => 'Admin area',
  'lisa.results.3.t'    => 'she maintains talks, press, publications and teaching herself, without a CMS',
  'lisa.results.4.v'    => '2 weeks',
  'lisa.results.4.t'    => 'from the first draft to the launch on 7 December 2026',
  'lisa.results.note'   => 'PageSpeed Insights, home page, measured on 2 December 2026 (old site) and 7 December 2026 (new site). Accessibility: own assessment, not a certification.',

  'lisa.start.title'    => 'Starting point',
  'lisa.start.1'        => 'In March 2024 I had moved the website from WordPress to hand-built PHP: much faster and without a CMS. Lisa Y. Haller has since become professor of social policy at Hochschule Neubrandenburg. The 2024 site worked well, but it predated the professorship. The new web presence should make that role visible, and she should be able to maintain the content herself instead of every change going through me.',
  'lisa.start.2'        => 'The goal was a web presence that fits a professor: clear and calm, with publications, teaching, talks and media at the centre, easy to find, accessible to everyone and maintainable by herself.',

  'lisa.steps.title'    => 'Approach',
  'lisa.steps.1.t'      => 'Draft & feedback',
  'lisa.steps.1.x'      => 'Starting from the logo and the existing content, I drafted the home page, profile, publications, research, teaching, media and contact, each for mobile as well. After the presentation I built it as a hidden preview and worked Lisa Y. Haller’s feedback in over several rounds.',
  'lisa.steps.2.t'      => 'Design & frontend',
  'lisa.steps.2.x'      => 'A calm, academic design with the serif Newsreader and Public Sans, red as the brand colour, petrol and gold for the sections. One stylesheet, vanilla JS only as an enhancement: all content is in the first HTML, and filters, search and videos also work without JavaScript. An internal styleguide documents the rules.',
  'lisa.steps.3.t'      => 'Content & admin area',
  'lisa.steps.3.x'      => 'Around 50 publications with covers, search and a citation function, 78 talks, 11 project pages and a search across the whole site. She maintains talks, press and media, publications and teaching herself in an admin area built with PHP and SQLite: with roles, image upload, backups and a change log.',
  'lisa.steps.4.t'      => 'Accessibility, performance & launch',
  'lisa.steps.4.x'      => 'Tested against WCAG 2.2 AA with pa11y-ci, my own Puppeteer scripts for reflow, text spacing and keyboard use, and the NVDA screen reader. Since then a GitHub Action checks every change. Launched on 7 December 2026 with 301 redirects, a sitemap and llms.txt.',

  'lisa.stack' => 'Tech stack',
  'lisa.slider.label' => 'Images of the website and the admin area',

  'lisa.pubs.alt'       => 'The “Publications” page: heading and introduction, below it the “Books” section with cards showing cover, type, title, subtitle, publisher and year',
  'lisa.pubs.caption'   => 'Publications: books, articles and policy papers since 2009',
  'lisa.media.alt'      => 'The “Press and media” page: introduction on a petrol-coloured background, below it three article cards with image, type, date and source',
  'lisa.media.caption'  => 'Press and media: articles to read, watch and listen to',
  'lisa.project.alt'     => 'Project page “KKK – Körper, Kinder, Kassensturz”: title and subtitle on the left, an illustration of a family on the right, below it the introduction and project data',
  'lisa.project.caption' => 'Project page with introduction and project data',
  'lisa.guide.alt'      => 'Styleguide of the website: introduction with a graphic of the design layers, below it a table of contents and colour swatches',
  'lisa.guide.caption'  => 'Styleguide with colours, type and components',
  'lisa.admin.alt'      => 'Dashboard of the admin area: cards for talks, press, publications and teaching, below them for the change log, account and users',
  'lisa.admin.caption'  => 'Admin area: content and administration at a glance',
  'lisa.adminpub.alt'     => 'Publications in the admin area: search with filter, list with cover, year and actions, backups on the right',
  'lisa.adminpub.caption' => 'Managing publications: search, edit, copy, hide, back up',
];
