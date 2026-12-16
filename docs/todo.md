# Todo

<!-- Add requests here as "- [ ] ...". /goodmorning suggests from this list; /goodnight ticks finished items. -->

- [x] News content type and `/news` page
- [x] Block with the 3 latest news
- [x] Automatic URL aliases for News (pathauto)
- [x] Security update of composer/installers to 2.4.0
- [x] Security update of Symfony packages to 7.4.27
- [x] Finish testing News, the block and the URL aliases (before the commit)
- [x] Commit the config export, Composer files, docs and `settings.php`
- [ ] Set up a Git remote
- [x] Decide what happens to old News URLs when a title changes (Redirect module, or keep the original alias)
- [x] Choose a public front page, or move the "Latest news" block (the current front page gives 403 to anonymous visitors)
- [ ] Give a role permission to create and edit News
- [ ] Add a menu link to `/news`
- [ ] Choose a front-end theme for visitors (they get the admin theme now)
- [ ] Review `.claude/settings.json` permissions (`curl -s`, drush write commands, reading secret files)
- [ ] Before production: set `hash_salt`, database settings and `trusted_host_patterns` outside Git
