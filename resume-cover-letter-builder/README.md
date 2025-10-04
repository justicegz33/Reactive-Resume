# Resume & Cover Letter Builder WordPress Plugin

A comprehensive WordPress plugin for building professional resumes and cover letters with live preview, customizable templates, and PDF download functionality.

## Features

### 🎨 **Live Preview**
- Real-time preview as you type
- Two-column layout: builder controls on the left, preview on the right
- Instant updates when changing colors, fonts, or content

### 🎯 **Three Professional Templates**
1. **Modern** - Clean and contemporary design with blue accents
2. **Professional** - Traditional business layout with serif fonts
3. **Creative** - Colorful and innovative design with gradients and icons

### 🎨 **Customization Options**
- **Color Settings**: Primary, secondary, accent, background, and text colors
- **Text Settings**: Font family, size, and line height controls
- **Template Selection**: Switch between different design styles

### 📄 **Content Management**
- **Resume Builder**: Personal info, professional summary, work experience, education, skills
- **Cover Letter Builder**: Personal info, company details, customizable paragraphs
- **Dynamic Lists**: Add/remove experience, education, and skills items
- **Save & Load**: Save multiple versions and load them later

### 📥 **PDF Download**
- Generate PDF versions of resumes and cover letters
- Print-friendly formatting
- Professional output quality

### 🔧 **Admin Interface**
- Intuitive drag-and-drop style interface
- Control buttons above preview (Save, Reset, Download PDF, Load)
- Modal dialogs for managing saved documents
- Responsive design for all screen sizes

## Installation

1. Upload the plugin files to `/wp-content/plugins/resume-cover-letter-builder/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to 'Resume Builder' in the admin menu to start creating

## Usage

### Creating a Resume

1. Go to **Resume Builder** in the WordPress admin
2. Fill in your personal information
3. Add work experience, education, and skills using the dynamic lists
4. Customize colors and text settings
5. Choose from three professional templates
6. Use the live preview to see changes in real-time
7. Save your resume and download as PDF

### Creating a Cover Letter

1. Go to **Cover Letter Builder** in the WordPress admin
2. Enter your personal information
3. Add company details and hiring manager information
4. Write your cover letter content in the provided paragraphs
5. Customize the appearance with colors and fonts
6. Preview and save your cover letter

### Frontend Display

Use shortcodes to display resumes and cover letters on your website:

```
[rclb_resume id="1" template="modern" show_download="true"]
[rclb_cover_letter id="1" template="professional" show_download="true"]
```

## Template Customization

### Modern Template
- Clean, minimalist design
- Blue color scheme (#2563eb)
- Sans-serif fonts
- Card-based layout for experience and education

### Professional Template
- Traditional business style
- Dark color scheme (#1f2937)
- Serif fonts (Times New Roman)
- Formal layout with clear sections

### Creative Template
- Colorful and innovative design
- Purple and orange gradients (#7c3aed, #f59e0b)
- Emoji icons and visual elements
- Card-based design with shadows

## Database Structure

The plugin creates two main database tables:

- `wp_rclb_resumes` - Stores resume data
- `wp_rclb_cover_letters` - Stores cover letter data

Each table includes:
- User ID
- Title
- Template selection
- JSON data (content)
- JSON colors (customization)
- JSON text settings
- Timestamps

## File Structure

```
resume-cover-letter-builder/
├── resume-cover-letter-builder.php (Main plugin file)
├── includes/
│   ├── class-rclb-activator.php
│   ├── class-rclb-deactivator.php
│   ├── class-rclb-database.php
│   ├── class-rclb-admin.php
│   ├── class-rclb-public.php
│   ├── class-rclb-ajax.php
│   └── class-rclb-pdf-generator.php
├── admin/
│   ├── resume-builder.php
│   └── cover-letter-builder.php
├── assets/
│   ├── css/
│   │   ├── admin.css
│   │   └── public.css
│   └── js/
│       ├── admin.js
│       └── public.js
├── templates/
│   ├── modern-resume.php
│   ├── professional-resume.php
│   ├── creative-resume.php
│   ├── modern-cover-letter.php
│   ├── professional-cover-letter.php
│   └── creative-cover-letter.php
└── languages/ (for translations)
```

## Customization

### Adding New Templates

1. Create a new template file in the `templates/` directory
2. Follow the naming convention: `{template-name}-resume.php` or `{template-name}-cover-letter.php`
3. Implement the template function: `rclb_generate_{template_name}_resume()` or `rclb_generate_{template_name}_cover_letter()`
4. Add the template option to the admin interface

### Customizing Colors

The plugin supports five color settings:
- Primary Color: Main headings and accents
- Secondary Color: Supporting text
- Accent Color: Highlights and special elements
- Background Color: Document background
- Text Color: Main text color

### Adding New Fields

To add new fields to the resume or cover letter builder:

1. Add the field to the admin HTML forms
2. Update the JavaScript to collect the new field data
3. Modify the template functions to display the new field
4. Update the database schema if needed

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Requirements

- WordPress 5.0+
- PHP 7.4+
- MySQL 5.6+

## Support

For support and feature requests, please contact the plugin developer.

## License

This plugin is licensed under the GPL v2 or later.

## Changelog

### Version 1.0.0
- Initial release
- Three professional templates
- Live preview functionality
- PDF download capability
- Color and text customization
- Save/load functionality
- Frontend shortcodes