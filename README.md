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

1. Create a GitHub fine-grained personal access token limited to this
   repository, with **Contents: Read-only** permission.
2. Add it to the site's `wp-config.php`, above the "stop editing" line:

   ```php
   define('MODUS_RADIO_STATION_GITHUB_TOKEN', 'github_pat_...');
   ```

3. Install version 2.2.0 or later by hand once (Plugins → Add New → Upload,
   and choose "Replace current with uploaded"). Earlier versions do not know
   how to check for updates.

Without the token the plugin works normally but never looks for updates.

## Layout

| Path | Purpose |
|---|---|
| `main.php` | Plugin header, constants, loads everything else |
| `install-class.php` | Loads scripts and styles |
| `inc/` | Post types, meta boxes, shortcodes, update checker |
| `admin/` | Admin menu, schedule view, settings page |
| `shortcode/` | Editor toolbar buttons |
| `plugin-update-checker/` | Third-party update library (v5.7), do not edit |

The folders `custom_post/`, `pages/`, `widget/` and the files
`installclass.php`, `functions.php`, `install_sql.php`,
`admin/adminclass.php`, `admin/home.php`, `admin/header.php`,
`admin/footer.php` are an older generation of the plugin that is no longer
loaded. They are kept for now and scheduled for removal in 2.3.0.

## Changelog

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
