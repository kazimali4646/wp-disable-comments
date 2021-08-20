# WP Disable Comments

A small WordPress plugin that turns off comments site-wide, or only on the post types you choose.

## Features

- Disable comments everywhere with one checkbox
- Or disable them only on selected post types (posts, pages, products…)
- Hides existing comments on affected posts
- Removes the Comments menu, admin bar item and dashboard widget
- Removes the `/wp/v2/comments` REST endpoint when disabled everywhere
- Cleans up its option on uninstall

## Install

1. Download or clone this repo into `wp-content/plugins/wp-disable-comments`
2. Activate **WP Disable Comments** under Plugins
3. Go to **Settings → Disable Comments**

## Requirements

- WordPress 5.6+
- PHP 7.4+
- Tested up to: WordPress 5.8

## Changelog

**1.2.0**: Remove the comments REST endpoint when disabled everywhere.
**1.1.0**: Per-post-type option and settings page.
**1.0.0**: First release: disable comments site-wide.

## License

GPL-2.0-or-later
