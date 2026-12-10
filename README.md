# Starter Block Theme

A minimal WordPress block theme for starting custom website projects. It provides
the base templates, global design settings, and a couple of native block
patterns, while leaving project-specific design and content to each build.

## Requirements

- WordPress 6.5 or newer
- PHP 7.4 or newer

## Installation

Copy the `starter-block-theme` directory into `wp-content/themes/`, then activate
**Starter Block Theme** from **Appearance → Themes** in the WordPress admin.

## Companion blocks plugin

Custom blocks are kept in a plugin so they remain available if the site changes
themes. Install and activate the
[Starter Blocks Plugin](https://github.com/baillieogrady/starter-blocks-plugin)
from `wp-content/plugins/starter-blocks-plugin`. It includes a Call to Action
block and uses the theme's color presets when the theme is active. The theme also
works without the plugin.

## Theme structure

| Location | Purpose |
| --- | --- |
| `theme.json` | Global layout, color, typography, spacing, and style settings. |
| `templates/` | Site templates for the front page, posts, pages, archives, search, and 404. |
| `parts/` | Shared header and footer template parts. |
| `patterns/` | Reusable page sections built from core WordPress blocks. |
| `assets/css/main.css` | Front-end base and theme styles. |
| `assets/css/editor.css` | Block editor-specific styles. |
| `assets/js/main.js` | Optional front-end interactions. |

## Included patterns

- **Simple hero** (`starter-block-theme/hero`): a heading, introduction, and button.
- **Simple content grid** (`starter-block-theme/content-grid`): a heading and three-column content section.

## Customizing the theme

- Update the color palette, content widths, font family, and spacing presets in
  `theme.json`.
- Add site-wide layouts in `templates/` and `parts/`.
- Add reusable sections made from core blocks in `patterns/`.
- Keep front-end styles in `assets/css/main.css` and editor adjustments in
  `assets/css/editor.css`.
- Add JavaScript to `assets/js/main.js` only for interactions the project needs.
- Put custom blocks and site functionality in a plugin; keep the theme focused
  on presentation and layout.
