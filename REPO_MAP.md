# Kratos Theme Repository Map

This document provides a complete overview of the Kratos theme's directory structure and explains the purpose of each directory and key file.

---

## Root Directory
The root directory contains the core WordPress theme templates and essential documentation.

| File/Directory | Description |
| :--- | :--- |
| `404.php` | The template for displaying "404 Not Found" error pages. |
| `comments.php` | Handles the display and processing of the comments section. |
| `footer.php` | The theme's footer template. Includes social icons, site info, and snowflake/Live2D scripts. |
| `functions.php` | The main theme engine. It loads core logic and external components from the `inc/` directory. |
| `header.php` | The theme's header template. Manages SEO metadata, navigation, and the Bibo layout toggle. |
| `index.php` | The primary template for the blog post index and archive loops. |
| `options.php` | Defines all theme settings (tabs and fields) used in the admin configuration panel. |
| `page.php` | The default template for static WordPress pages. |
| `single.php` | The template for displaying individual blog posts. |
| `style.css` | The main stylesheet. Also contains theme metadata (Version, Author, etc.). |
| `theme.json` | Block editor settings: colour palette, gradients, font sizes, spacing and content widths. |
| `template-parts/` | **Directory:** Reusable template parts loaded with `get_template_part()` (see below). |
| `blocks/` | **Directory:** The theme's own blocks (`kratos/reply-gate`, `kratos/progress`), each with `block.json`, editor script and server render. |
| `patterns/` | **Directory:** Block patterns, shown under the "Kratos" category in the inserter. Registered automatically. |
| `parts/` | **Directory:** Block template parts editable in Appearance > Design (currently `before-footer.html`). |
| `inc/` | **Directory:** Contains core theme logic, functional components, and integrated "plugins". |
| `pages/` | **Directory:** Custom page templates for archives, links, Bilibili tracking, and more. |
| `static/` | **Directory:** Static assets including CSS, JavaScript, fonts, and images. |
| `README.md` | General theme information, features, and historical update logs. |
| `THEME_CONFIGURATION.md` | Detailed guide explaining every setting in the theme options panel. |
| `JAYDR_BRAND_README.md` | Record of changes, hardening, and performance improvements for this fork. |
| `WORDPRESS_UPDATE.md` | Compatibility notes for modern WordPress (6.7+) and PHP (8.3+) environments. |
| `SERVICE_ALTERNATIVES.md` | Analysis and recommendations for internationalizing theme services. |
| `screenshot.png` | The theme's preview image shown in the WordPress admin panel. |

---

## `inc/` - Core Logic & Components
This directory houses the functional "guts" of the theme, organized into logical modules.

| Module/File | Description |
| :--- | :--- |
| `QPlayer/` | An integrated, customizable background music player component. |
| `enlighter/` | The EnlighterJS component used for advanced, beautiful code highlighting. |
| `live2d/` | Scripts and assets for the Live2D mascot module. |
| `modules.php` | The optional-module registry: which features exist, their on/off settings (Theme Settings > Modules) and which files each loads. |
| `theme-tools.php` | The Settings > Theme Tools admin page (Live2D script editor, image resource packs, friend links, subscribers). |
| `theme-options/` | The underlying framework that powers the theme's settings panel. |
| `tinymce-advanced/` | Enhancements for the WordPress Classic Editor (TinyMCE). |
| `avatars.php` | Manages local avatar uploads and Gravatar server mirrors. |
| `core.php` | Theme initialization (theme supports, menus, text domain), style switching and sitemap generation. |
| `imgcfg.php` | Handles homepage banners (carousels) and post thumbnail logic. |
| `myfunction.php` | A collection of utility functions (word counts, category filters, email alerts). |
| `post.php` | Logic for post view counts, the "Love" (like) button, and password protection. |
| `share.php` | Implementation of social media sharing buttons. |
| `shortcode.php` | Definitions for custom shortcodes used in the post editor. |
| `smtp.php` | Custom SMTP mailer configuration for reliable email delivery. |
| `ua.php` | Commenter browser and OS icons (loaded only when that module is on). |
| `widgets.php` | Definitions for custom sidebar widgets (e.g., about me, social links). |
| `OwO.json` | Emoticon picker data (smilies pack, optional; the text-only fallback is `OwO-text.json`). |
| `OwO-text.json` | Text-only emoticon data, used until the smilies pack is installed. |
| `buttons/` | **Directory:** JavaScript and assets for custom editor buttons (shortcodes). |
| `blocks.php` | Block editor support: registers the theme blocks, block styles, pattern category, Bilibili/NetEase embed handlers, the code-block language option and editable template parts. |
| `assets.php` | Registers and enqueues every front-end style and script, builds the dynamic inline CSS from theme options, and passes settings to JavaScript. |
| `helpers.php` | Shared helpers: `kratos_is_bibo()`, layout/sidebar resolution, `kratos_layout_open()`/`kratos_layout_close()`, body classes, the menu fallback. |
| `friend-links.php` | Friend-link application form handler (nonce, honeypot, moderation queue). |

---

## `template-parts/` - Reusable Template Parts
Every top-level template is assembled from these parts. Child themes can override any of them.

- `header/`: `site-header.php` (sidebar profile and navigation), `hero.php` (banner).
- `footer/`: `social.php`, `tools.php` (back-to-top, style switch), `live2d.php`.
- `layout/`: `open.php`/`close.php` (the page wrapper for both the standard and Bibo layouts), `sidebar.php`, `archive-header.php`, `edit-link.php`.
- `content/`: post cards for the index (`content.php`, `content-status.php`, `status-card.php`, `excerpt.php`), single views (`single.php`, `single-status.php`), and shared pieces (`post-meta.php`, `post-navigation.php`, `license.php`, `actions.php`, `page.php`, `link-apply-form.php`).
- `bibo/`: `profile.php` and `aside.php` for the Bibo (dynamic wall) layout.

---

## `pages/` - Custom Templates
Specific layouts for unique site features.

- `page-bibo.php`: A template that mimics the Bilibili "Dynamic" (Bibo) wall layout.
- `page-bilibili.php`: Displays anime watch progress fetched from Bilibili.
- `page-archives.php`: A comprehensive site archive/history page.
- `page-link.php`: A dedicated "Links" or "Blogroll" page for sharing friends' sites.
- `page-notitle.php`: A simple page template that hides the page title.

---

## `static/` - Theme Assets
Organization of non-PHP assets.

- **`css/`**: Contains Bootstrap, Animate.css, Prism.js styles, custom login styling, `kratos-layout.css` (styles for the template parts), `kratos-blocks.css` (block styles and theme blocks) and `editor-style.css` (block editor styles).
- **`fonts/`**: Houses the Font Awesome icon font files.
- **`js/`**: Core JavaScript files:
    - `kratos.js`: Primary theme logic and event handlers, in plain JavaScript with no jQuery, Bootstrap JS or layer.js.
    - `editor.js`: Block editor extensions (code-block language picker, Bilibili and NetEase embed variations).
    - `kratos-extras.js`: Table of contents, title swap, click words and plugin initialisation (re-run after PJAX loads).
    - `pjax.js`: Handles fast, no-refresh page transitions (vanilla JS; falls back to a full load when a page needs scripts or styles not yet on the page).
    - `owo.js`: The OwO emoticon picker (v1.0.2), loaded on every page that has comments.
    - `prism.js`: Lightweight code highlighting for the frontend.
    - `wow.min.js`: Triggers CSS animations on scroll.
    - `weixinAudio.js`: Audio player library used for WeChat-style voice posts.
- **`images/`**:
    - `avatar/`: Default random avatars for users.
    - `smilies/`: Emoticon assets for the comment section.
    - `ua/`: Icons representing various browsers and operating systems.
    - `thumb/`: Fallback images used when a post lacks a featured image.
    - `cursor.cur`: Custom themed mouse cursors.
    - `sticky.png`: "TOP" icon shown on sticky posts.
    - `fingerprint.png`: Graphic used on password-protected post pages.
