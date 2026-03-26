# WP Blogging Site Theme

A custom hybrid WordPress theme combining **Elementor Free** with custom PHP for dynamic, data-driven content.

## Features

- **Elementor Integration** — Full-width layout support with `align-wide` theme support
- **Custom Post Types** — `project` CPT for showcasing portfolio work
- **Dynamic Shortcodes** — `[recent_projects count="3"]` to display latest projects anywhere via Elementor
- **Custom Fields** — Supports metadata like `client_name` on projects
- **Post Thumbnails** — Automatic featured image support across all post types
- **Custom Logo** — Flexible logo upload via the WordPress Customizer

## Requirements

- WordPress 5.0+
- PHP 7.4+
- [Elementor Free](https://wordpress.org/plugins/elementor/) (recommended)

## Installation

1. Download or clone this repository into your WordPress themes directory:
   ```bash
   cd wp-content/themes/
   git clone https://github.com/MrAboubakr/wp-bloging-site.git wp-bloging-site-main
   ```
2. Activate the theme from **Appearance → Themes** in the WordPress admin.
3. Install and activate the **Elementor** plugin.
4. Create new **Projects** from the WordPress dashboard to populate dynamic content.

## Usage

### Projects Shortcode

Display recent projects anywhere using:

```
[recent_projects count="3"]
```

Customize the number of projects shown via the `count` attribute.

### Custom Fields

Add a `client_name` custom field to any Project post to display the client's name on the project card.

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/your-feature`)
3. Commit your changes (`git commit -m 'Add your feature'`)
4. Push to the branch (`git push origin feature/your-feature`)
5. Open a Pull Request

## License

This theme is open source. See the [WordPress Theme License](https://wordpress.org/about/license/) for details.
