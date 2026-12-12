# Farallon

![Wordpress Theme Farallon](https://static.fatesinger.com/2023/06/u1ak8xgmyn9ec24r.png)

Farallon is a simple single column wordpress theme with perfect performace and elegance design.

[中文说明](https://github.com/bigfa/Farallon/blob/develop/README_CN.md)

latest version : `0.10.0`

[Simple User Guide(Chinese)](https://fatesinger.com/101971)

## Changelog

### 0.10.0

- Security hardening: added capability, nonce, and sanitization checks to theme settings, theme updater, category cover fields, and REST API endpoints; enabled SSL verification for update checks; fixed XSS/escaping across templates, head meta, comments, and frontend JS
- Fixed broken features: enabled `headcode` and `title_sep` settings, removed hardcoded Twitter handle, fixed admin setting save notice and category cover upload value update, fixed TOC generation for custom heading levels and duplicate headings, fixed search & settings parity in Load More, fixed dark mode media queries overriding explicit light mode, fixed CJK reading time calculation, fixed archive view/header scroll selectors, and fixed tag archive links and `wp_footer()` placement
- Performance & engineering: cached post reading time, image count, archive page HTML, and blogroll friend hosts; eliminated redundant `the_content` filter runs in loops; improved keyboard accessibility and semantics; modernized Gulp build scripts and TypeScript/SCSS assets

### 0.9.3

- add Japanese support
- style enhancement
- update translation
- remove default logo image

### 0.9.2

- style enhancement

### 0.9.1

- update translation
- style enhancement

### 0.9.0

> [!IMPORTANT]
> scss class name has breaking changes

- update translation
- style enhancement
- add some filters
- fixed loading error in search result page

### 0.8.8

- add post read time
- update translation

### 0.8.7

- style enhancement
- update translation
- use php time format

### 0.8.6

- fixed post views error
- update translation

### 0.8.5

- style enhancement
- update translation
- add clean mode

### 0.8.4

- show excerpt if exists
- add wp gallery style support
- add config for always show cover

### 0.8.3

- style enhancement
- add `threads` icon

### 0.8.2

- style enhancement

### 0.8.1

- fixed post image count error

### 0.8.0

- style enhancement
- add a config for showing image count of the post

### 0.7.9

- show the update time of post
- update translation

### 0.7.8

- add rss tag setting for `follow`

### 0.7.7

- add max width of wp figure
- handle post format when load more posts
- fixed some style bugs

### 0.7.6

- links template link title style
- remove friend icon in comemnt content

### 0.7.5

- add image zoom
- add centered post header option
- fixed render error when fetch posts

### 0.7.4

- fixed related post error with default post format

### 0.7.3

- stable release

### 0.7.2

- add theme setting docs

### 0.7.1

- add twitter head meta

### 0.7.0

- update translation
- add open graph meta

### 0.6.9

- set `wp caption` style
- update translation

### 0.6.8

- add toc title start setting

### 0.6.7

- exclude status post format in archive template

### 0.6.6

- handle related post format

### 0.6.5

- add tag list template
- update translation

### 0.6.4

- fixed author tag in commentlist

### 0.6.3

- add custom sns config

### 0.6.2

- add theme docs link
- update translation

### 0.6.1

- add a config to exclude post_format status in homepage

### 0.6.0

- add theme uploader

### 0.5.10

- update translation
- update category list widget style

### 0.5.9

- add discord icon
- add mastodon icon

### 0.5.8

- update page template header

### 0.5.7

- update translation

### 0.5.6

- add friend icon
- disable some filter in admin panel

### 0.5.5

- add github icon setting
- add some validate rules
- add no reply text setting
- add post category card setting

### 0.5.4

- update translation

### 0.5.3

- add author card sns icon show config

### 0.5.2

- show sns icons in footer
- auto get feed link
- add email address setting
- remove telegram channel and group setting

### 0.5.1

- use wp media to set category cover

### 0.5.0

- add now template

> it's a pre release

### 0.4.10

- drunk too much coffee

### 0.4.9

- disable toc in homepage
- fixed translation error

### 0.4.8

- fixed some style error

### 0.4.7

- add category card template setting

### 0.4.6

- fixed some style error
- show category image in archive template

### 0.4.5

- add a config to disable comment author url

### 0.4.4

- detail style change
- add widget cateogry card

### 0.4.3

- term list style change

### 0.4.2

- fixed related post cover size error when img does not have enough width

### 0.4.1

- term list style change

### 0.4.0

- add category cover config
- add category list template
- add post status format archive template(memes)

### 0.3.9

- fixed copy post url style when url is too long

### 0.3.8

- add post author tip in comment item
- hack douban list style in dark mode

### 0.3.7

- add user sns icon

### 0.3.6

- add pingback style

### 0.3.4

- add post thumbnails support
- add `gravatar` proxy config

### 0.3.2

- make toc collapsible
- update `normalize.css`

### 0.3.1

- fixed next post permalink error

### 0.3.0

- Added table of contents functionality.

### 0.2.4

- Added a “back to top” option.
- Added a bottom toolbar, recommended using the “Classic Widgets” plugin for better compatibility.
- Fixed some styling errors.

### 0.2.3

- Improved menu style.
- Fixed a configuration error.

### 0.2.2

- Added an infinite scroll switch.

### 0.2.1

- Added category statistics.

### 0.2.0

- Added dark mode support.
- Fixed footer style error on mobile devices.

### 0.1.13

- Bug fixes.
- Added support for the “Marker Pro” plugin.

### 0.1.12

- Added dark color scheme.
- Added site logo and favicon configuration options.
- Added microdata to page templates.

### 0.1.11

- Added an option to show parent comments.

### 0.1.9

- Added a configuration for sharing links by copying.
- Optimized comment icons.
- Adjusted menu spacing.
- Enhanced support for “Marker Pro”.

### 0.1.8

- Added contextual links.
- Added an option to display article pagination links.

### 0.1.6

- Added support for table styles.
- Added a toggle for the article like button.
- Added a default thumbnail setting.
- Added a template for Douban pages.

### 0.1.5

- Added pagination links for comments.

### 0.1.4

- Fixed checkbox styling issue in comment form.

### 0.1.3

- Added support for popular CDNs in China.

### 0.1.0

- Initial release.
