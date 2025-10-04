# Resume & Cover Letter Builder WordPress Plugin

A powerful WordPress plugin for building professional resumes and cover letters with live preview and PDF export functionality.

## Features

- 📝 **Resume Builder** - Create professional resumes with multiple sections
- 💼 **Cover Letter Builder** - Design compelling cover letters
- 👁️ **Live Preview** - See changes in real-time as you type
- 🎨 **3 Modern Templates** - Choose from Modern, Classic, or Minimal designs
- 🎨 **Customizable Colors** - Personalize with your preferred color scheme
- 📏 **Font Settings** - Adjust font size and family
- 📄 **PDF Export** - Download as PDF for printing or sharing
- 🖥️ **Two-Column Layout** - Builder on left, preview on right
- 📱 **Responsive Design** - Works on all screen sizes

## Templates

### 1. Modern Template
- Bold header with colored background
- Clean section dividers
- Professional and eye-catching design

### 2. Classic Template
- Traditional centered header
- Elegant borders and spacing
- Timeless professional look

### 3. Minimal Template
- Simple and clean design
- Subtle styling elements
- Focus on content

## Installation

1. Upload the `resume-cover-letter-builder` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to "Resume Builder" in the WordPress admin menu

## Usage

### Resume Builder

1. Go to **Resume Builder** in the admin menu
2. Fill in your personal information:
   - Full Name
   - Email
   - Phone
   - Location
   - Professional Title
3. Add your professional summary
4. Add work experience (click "+ Add Experience" for multiple entries)
5. Add education (click "+ Add Education" for multiple entries)
6. List your skills (comma-separated)
7. Customize appearance:
   - Choose a template
   - Select primary color
   - Adjust font size
   - Change font family
8. Click "Download PDF" to export

### Cover Letter Builder

1. Go to **Cover Letter Builder** in the admin menu
2. Fill in your information and recipient details
3. Write your letter content:
   - Opening paragraph
   - Body paragraphs
   - Closing paragraph
4. Customize appearance with templates and colors
5. Click "Download PDF" to export

## Customization

### Settings Available

- **Templates**: Modern, Classic, Minimal
- **Color Picker**: Choose any primary color
- **Font Size**: Small, Medium, Large
- **Font Family**: Arial, Georgia, Courier New, Times New Roman

### Adding/Removing Sections

#### Resume
- Click "+ Add Experience" to add work history entries
- Click "+ Add Education" to add educational entries
- Click "Remove" on any entry to delete it

#### Cover Letter
- All sections are single-entry fields
- Simply fill in or leave blank as needed

## PDF Generation

The plugin generates PDFs using two methods:

1. **With DomPDF** (requires composer installation):
   - Native PDF generation
   - Better formatting control

2. **Fallback Method** (default):
   - Generates print-friendly HTML
   - User can print to PDF from browser
   - Works without additional dependencies

### Installing DomPDF (Optional)

To enable native PDF generation:

```bash
cd wp-content/plugins/resume-cover-letter-builder
composer require dompdf/dompdf
```

## Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge

## Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher
- jQuery (included with WordPress)

## File Structure

```
resume-cover-letter-builder/
├── assets/
│   ├── css/
│   │   └── admin-style.css
│   └── js/
│       └── admin-script.js
├── includes/
│   ├── class-rclb-admin.php
│   └── class-rclb-pdf-generator.php
├── templates/
│   ├── resume-builder.php
│   └── cover-letter-builder.php
├── resume-cover-letter-builder.php
└── README.md
```

## Frequently Asked Questions

**Q: Can I save my resume/cover letter?**
A: Currently, the plugin generates documents on-demand. You can download as PDF for saving.

**Q: Can I edit the PDF after generation?**
A: The PDF is a final output. Make changes in the builder and regenerate.

**Q: How do I change colors?**
A: Use the color picker in the settings bar above the preview.

**Q: Can I add my own templates?**
A: Yes! You can modify the CSS in `assets/css/admin-style.css` to create custom templates.

**Q: Does it work on mobile?**
A: The admin interface is responsive and works on tablets and larger screens. For best experience, use desktop.

## Support

For issues, feature requests, or contributions, please visit the plugin's GitHub repository or WordPress.org support forum.

## Changelog

### Version 1.0.0
- Initial release
- Resume builder with live preview
- Cover letter builder with live preview
- 3 professional templates
- Color and font customization
- PDF export functionality

## License

This plugin is licensed under the GPL v2 or later.

## Credits

Developed with ❤️ for the WordPress community.
