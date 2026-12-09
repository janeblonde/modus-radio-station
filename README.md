# Modus Radio Station

WordPress plugin that manages a radio station's schedule: shows, listen-back
links, now-playing and recently played songs.

This repository is the single source for every site that runs the plugin.
Sites update themselves from here through the normal WordPress Plugins screen.

## Releasing a new version

1. Change the code and raise `Version:` in the header of `main.php`
   (for example `2.2.0` to `2.2.1`).
2. Commit and push to `main`.
3. On GitHub, open **Releases → Draft a new release**, create a tag that
   matches the version (for example `v2.2.1`), add a short description and
   publish it.

Each site picks the new version up on its next update check (about every
12 hours, or straight away from **Dashboard → Updates → Check again**).
The release description is what people see under "View details".

Do not push unfinished work to `main`. Use a branch and merge when it is
ready; a release should always be cut from `main`.

## Setting up a site (once per site)

Install version 2.3.0 or later by hand once (Plugins → Add New → Upload, and
choose "Replace current with uploaded", or copy the folder over SFTP). Earlier
versions cannot update themselves. After that there is nothing to configure:
the repository is public, so sites check it without any token.

If the repository is ever made private again, sites stop seeing updates until
each one has a read-only GitHub token in `wp-config.php`:

```php
define('MODUS_RADIO_STATION_GITHUB_TOKEN', 'github_pat_...');
```

Until the first GitHub release is published, sites take their version from the
`main` branch directly, so anything pushed to `main` with a higher version
number is offered to every site.

## Layout

| Path | Purpose |
|---|---|
| `main.php` | Plugin header, constants, loads everything else |
| `install-class.php` | Loads scripts and styles |
| `inc/` | Post types, meta boxes, shortcodes, update checker |
| `css/`, `js/`, `images/` | Front-end and admin assets |
| `admin/` | Admin menu, schedule view, settings page |
| `shortcode/` | Editor toolbar buttons |
| `plugin-update-checker/` | Third-party update library (v5.7), do not edit |

## Changelog

### 2.3.1
- No functional change. First version delivered through automatic updates, to confirm the update path works end to end.

### 2.3.0
- Updates no longer need a token in `wp-config.php` (public repository).
- Stopped rebuilding the site's rewrite rules on every page load. They are now
  rebuilt once when the plugin is installed, updated or re-activated.
- Saving a show or song now requires the edit form's security token, and is
  skipped for autosaves and new drafts.
- The sponsor image upload works again (the edit form was not sending files)
  and accepts image files only.
- The settings page checks permission and a security token before saving.
- Escaped values printed in the admin meta boxes and settings page.
- Removed the unused older generation of the plugin, including
  `pages/ajax_radio_player.php`, which ran shortcodes for anyone who requested it.

### 2.2.1
- Fixed a fatal error on PHP 8 when uploading a sponsor image to a show.
- Fixed "Undefined array key" warnings when a show or song is created or saved.

### 2.2.0
- Added automatic updates from this repository.
- Fixed the admin menu using a numeric user level instead of a capability.
- Removed a duplicate set of script and style hooks, so each file is queued once.
- Removed requests for scripts and styles that do not exist.
- Plugin paths are now worked out from the plugin's own location.

### 2.1.0
- Version as deployed on tippfm.com, imported unchanged.
