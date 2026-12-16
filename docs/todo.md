# Todo

<!-- Add requests here as "- [ ] ...". /goodmorning suggests from this list; /goodnight ticks finished items. -->

- [x] News content type and `/news` page
- [x] Block with the 3 latest news
- [x] Automatic URL aliases for News (pathauto)
- [x] Security update of composer/installers to 2.4.0
- [x] Security update of Symfony packages to 7.4.27
- [x] Finish testing News, the block and the URL aliases (before the commit)
- [x] Commit the config export, Composer files, docs and `settings.php`
- [x] Set up a Git remote
- [x] Decide what happens to old News URLs when a title changes (Redirect module, or keep the original alias)
- [x] Choose a public front page, or move the "Latest news" block (the current front page gives 403 to anonymous visitors)
- [x] Give a role permission to create and edit News
- [x] Add a menu link to `/news`
- [x] Choose a front-end theme for visitors (they get the admin theme now)
- [x] Review `.claude/settings.json` permissions (`curl -s`, drush write commands, reading secret files)
- [x] Prepare per-environment settings outside Git for `hash_salt`, database settings and `trusted_host_patterns` outside Git
- [ ] On the production server: create `web/sites/default/settings.local.php` from `docs/settings.local.example.php`
- [x] Contact form with Webform
- [ ] Spam protection for the contact form (Honeypot 2.2.2 fits)
- [ ] Set the real site email address (now `admin@example.com`), contact messages go there
- [ ] Push `main` to GitHub
