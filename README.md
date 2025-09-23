# Modern Real Estate Landing WordPress Theme

A fast, modern, single-page real estate landing site optimized for leads. Built for WordPress without requiring any additional plugins or page builders.

## Features

- **Single-page landing design** with hero, features, listings, and lead capture
- **Responsive design** that works on all devices
- **Lead capture form** with email notifications
- **Customizer integration** for easy content management
- **Performance optimized** with minimal CSS and no external dependencies
- **Accessibility focused** with semantic HTML and proper focus management
- **SEO ready** with proper heading structure and meta tags

## Installation

1. Upload the `modern-real-estate-landing` folder to your `/wp-content/themes/` directory
2. Activate the theme in WordPress Admin → Appearance → Themes
3. Set up a static front page:
   - Go to Settings → Reading
   - Select "A static page" for "Your homepage displays"
   - Choose any page as your homepage (the theme will override it with the landing page)

## Configuration

### Customizer Settings

Go to **Appearance → Customize → Landing Page** to configure:

- **Primary Color**: Change the theme's accent color
- **Phone Number**: Display in the footer
- **Hero Title**: Main headline text
- **Hero Subtitle**: Supporting text below the title
- **Hero Background Image**: Upload a background image for the hero section
- **CTA Button Text**: Text for the primary call-to-action button
- **CTA Button Link**: Where the CTA button links to (default: #lead-form)

### Navigation Menu

1. Go to **Appearance → Menus**
2. Create a new menu and assign it to the "Primary Menu" location
3. Add pages, custom links, or categories as needed

### Featured Listings

The theme uses regular WordPress Posts as placeholder listings:

1. Go to **Posts → Add New**
2. Create posts with titles, content, and **featured images**
3. The 3 most recent posts with featured images will appear in the Featured Listings section

**Future Enhancement**: Replace with a custom post type for listings or integrate with an IDX feed.

## Lead Form

The lead capture form includes:
- Name (required)
- Email (required)
- Phone (optional)
- Interest selection (buying/selling/both)
- Message (optional)

### Form Handling

- Form submissions are sent to the site admin email
- Users are redirected back with a success message
- All submissions include nonce security verification
- Form data is properly sanitized and validated

## File Structure

```
modern-real-estate-landing/
├── style.css                 # Main stylesheet with theme header
├── functions.php             # Theme setup and functionality
├── header.php               # Site header with navigation
├── footer.php               # Site footer
├── index.php                # Default template fallback
├── front-page.php           # Main landing page template
├── page-templates/
│   └── landing.php          # Optional page template
├── template-parts/
│   └── lead-form.php        # Reusable lead form component
└── README.md               # This file
```

## Customization

### CSS Variables

The theme uses CSS custom properties for easy customization:

```css
:root {
  --mrl-primary: #1f6feb;    /* Primary color (customizable) */
  --mrl-dark: #0d1117;       /* Dark text color */
  --mrl-light: #f6f8fa;      /* Light background color */
  --mrl-muted: #656d76;      /* Muted text color */
}
```

### Adding Custom Sections

To add new sections to the landing page:

1. Edit `front-page.php`
2. Add your section HTML between existing sections
3. Use the existing CSS classes for consistency
4. Add any new styles to `style.css`

### Replacing Featured Listings

To integrate with a custom post type or IDX feed:

1. Edit the `mrl_get_featured_listings()` function in `functions.php`
2. Update the query to use your custom post type
3. Modify the listing display loop in `front-page.php` as needed

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance

- Minimal CSS (~15KB compressed)
- No JavaScript dependencies
- Optimized images with responsive loading
- System fonts for fast loading
- Efficient WordPress queries

## Accessibility

- Semantic HTML structure
- Proper heading hierarchy (single H1)
- Form labels and ARIA attributes
- Keyboard navigation support
- Focus indicators
- High contrast mode support
- Reduced motion preferences

## SEO Features

- Proper title tag support
- Meta description support (via SEO plugins)
- Structured heading hierarchy
- Clean, semantic markup
- Fast loading times
- Mobile-responsive design

## Support

This theme is designed to work with a fresh WordPress installation in Local by Flywheel without requiring any additional plugins.

For customization or development questions, refer to the WordPress Codex and theme development documentation.

## License

GPL v2 or later - same as WordPress

## Changelog

### Version 1.0.0
- Initial release
- Complete landing page functionality
- Customizer integration
- Lead form with email notifications
- Responsive design
- Accessibility features