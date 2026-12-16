# Changelog

One entry per task, newest date at the bottom. Written by `/task`; used for release notes and technical documentation.

## 2026-12-15

### News content type and /news page
- Why: editors need news items with title, date, text and image, and a page that lists them
- Decision: config — core fields, displays and Views cover everything; no contrib or custom code needed
- Changed: `node.type.news`; fields `field_news_date`, `field_news_image`, `field_news_text`; form, default and teaser displays; `views.view.news` (page `/news`, 10 per page, newest date first)
- Notes: no role can create News yet except the administrator; no menu link to `/news`; the site still uses the admin theme for visitors

### Latest news block
- Why: show the 3 latest news items in a block
- Decision: config — extra block display on the existing `news` view; a custom module would only duplicate what Views does
- Changed: `views.view.news` (display `block_latest`, 3 items, no pager, title "Latest news"); `block.block.default_admin_latest_news` (region content, front page only)
- Notes: the front page is `/admin/welcome`, which returns 403 to anonymous visitors, so they do not see the block until the front page or the block placement changes

### Automatic URL aliases for News
- Why: News items need readable URLs without typing an alias by hand
- Decision: new contrib pathauto 1.16 (with token) — core only supports manual aliases
- Changed: `composer.json`, `composer.lock`; `pathauto.pattern.news` (`/news/[node:title]`), `pathauto.settings`, `core.extension`, token view modes; alias `/news/test` generated for the existing item
- Notes: when a title changes the alias changes too and the old URL stops working (no Redirect module); ctools is downloaded only because Composer requires it and is not enabled

### Security update: composer/installers 2.4.0
- Why: high severity advisory GHSA-cq4x-wmwc-7frq (path traversal) in versions before 2.4.0
- Decision: dependency update within the existing `^2.3` constraint
- Changed: `composer.lock` (2.3.0 → 2.4.0)

## 2026-12-16

### Security update: Symfony 7.4.27
- Why: 34 advisories (1 critical, several high) in 8 Symfony packages
- Decision: dependency update within the existing constraints
- Changed: `composer.lock` (17 Symfony packages to 7.4.27); `composer audit` reports no advisories afterwards

### Redirects for changed News URLs
- Why: when a News title changes, its alias changes and the old URL stopped working
- Decision: new contrib redirect 1.13 — works with pathauto, so titles and URLs stay in step and old links keep working
- Changed: `composer.json`, `composer.lock`; `core.extension`, `redirect.settings`, `views.view.redirect`, `system.action.redirect_delete_action`
- Notes: old aliases answer with a 301 to the new one; `/node/N` now also redirects to its alias

### Public front page
- Why: the front page was `/admin/welcome`, which gives 403 to anonymous visitors
- Decision: config — use the existing `/news` page; the "Latest news" block moved to the single news pages, because on the list it would repeat the same items
- Changed: `system.site` (`page.front: /news`); `block.block.default_admin_latest_news` (shown on `/news/*`)
- Notes: `/news` redirects (301) to `/` while it is the front page

### Content editors can manage News
- Why: only the administrator could create News
- Decision: config — permissions on the existing `content_editor` role
- Changed: `user.role.content_editor` (create, edit own/any, view and revert revisions of News)
- Notes: no permission to delete News

### Front-end theme on ZURB Foundation
- Why: visitors got the admin theme
- Decision: contrib base theme zurb_foundation 9.0.0-beta3 + custom subtheme `mysite`, as requested. There is no stable release, so Drupal security advisories do not cover it
- Changed: `composer.json`, `composer.lock`; `web/themes/custom/mysite`; `system.theme`; `block.block.mysite_*`; "Latest news" block rebuilt in the right sidebar of `/news/*`
- Notes: the admin theme stays `default_admin`; SCSS is built with plain `sass` because the starter's gulp setup is outdated; the subtheme overrides `node.html.twig` (missing classes) and `menu--main.html.twig` (menu button label, nested nav)

### Menu link to News
- Why: visitors need a link to the news list
- Decision: config — menu setting on the `news` view page, so it is exported with the config
- Changed: `views.view.news` (display `page_1`)

### Per-environment settings outside Git
- Why: database login, hash salt and trusted hosts must not be in the repository
- Decision: Drupal's own `settings.local.php` convention; the file is already ignored by Git
- Changed: `web/sites/default/settings.php` (includes `settings.local.php` when it exists); `docs/settings.local.example.php`
- Notes: without the file a server has no hash salt and no database, so Drupal does not start; DDEV works as before

### Tighter Claude Code permissions
- Why: every drush command and `curl -s` ran without a question
- Decision: allow only read commands and cache rebuild; the rest asks
- Changed: `.claude/settings.json` (also blocks reading secret files and database dumps, and the `vendor/bin/drush` form of the blocked commands)

### Contact form
- Why: visitors need a simple way to write to the site owners
- Decision: new contrib webform 6.3 — stores, lists and exports messages without custom code; core Contact only sends email
- Changed: `composer.json`, `composer.lock`; `webform.webform.contact` (name, email, subject, message, consent; path `/contact`), `webform.settings` and the other Webform defaults; `user.role.authenticated` (Webform's own text format); theme `scss/modules/_form.scss`
- Notes: messages are deleted after 180 days by cron and no IP address is stored; email goes to the site address, still `admin@example.com`; the "Contact" menu link is content, so it must be created again on another environment

### Spam protection for the contact form
- Why: a public form without protection fills up with spam
- Decision: new contrib honeypot 2.2 — works inside Webform, no puzzle for visitors and no external service
- Changed: `composer.json`, `composer.lock`, `core.extension`, `honeypot.settings`; `webform.webform.contact` (hidden field and 5 second minimum)
- Notes: only the contact form is protected
