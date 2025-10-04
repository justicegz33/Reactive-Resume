# Installation Guide

## Quick Start

### Method 1: Direct Upload (Recommended)

1. **Download the Plugin**
   - Zip the `resume-cover-letter-builder` folder

2. **Install in WordPress**
   - Log in to your WordPress admin panel
   - Go to **Plugins > Add New**
   - Click **Upload Plugin**
   - Choose the zip file
   - Click **Install Now**
   - Click **Activate Plugin**

3. **Access the Plugin**
   - Look for **Resume Builder** in the left admin menu
   - Click to start building your resume or cover letter

### Method 2: Manual Installation

1. **Upload Files**
   ```bash
   # Upload the folder to your WordPress installation
   cp -r resume-cover-letter-builder /path/to/wordpress/wp-content/plugins/
   ```

2. **Set Permissions**
   ```bash
   cd /path/to/wordpress/wp-content/plugins/resume-cover-letter-builder
   chmod -R 755 .
   ```

3. **Activate**
   - Go to WordPress admin
   - Navigate to **Plugins**
   - Find "Resume & Cover Letter Builder"
   - Click **Activate**

## Post-Installation Setup

### Basic Setup (Works Out of the Box)
No additional setup required! The plugin works immediately after activation.

### Optional: Enhanced PDF Generation

For better PDF quality, install DomPDF:

```bash
cd /path/to/wordpress/wp-content/plugins/resume-cover-letter-builder
composer install
```

This requires Composer to be installed on your server.

## Verification

After installation, verify the plugin is working:

1. Go to **Resume Builder** in WordPress admin
2. Enter some test information
3. Check if the live preview updates
4. Try changing templates
5. Test the color picker
6. Click "Download PDF" to test export

## Troubleshooting

### Plugin Not Appearing in Menu
- Check if the plugin is activated
- Ensure you're logged in as an administrator
- Clear WordPress cache if using a caching plugin

### Live Preview Not Updating
- Check browser console for JavaScript errors
- Ensure jQuery is loaded (WordPress includes it by default)
- Try disabling other plugins temporarily to check for conflicts

### PDF Download Not Working
- Check write permissions on `wp-content/uploads/`
- Ensure the directory exists and is writable:
  ```bash
  mkdir -p wp-content/uploads/rclb-pdfs
  chmod 755 wp-content/uploads/rclb-pdfs
  ```

### Styling Issues
- Clear browser cache
- Check if theme CSS is conflicting
- Try viewing in incognito/private browsing mode

## Server Requirements

- **WordPress**: 5.0 or higher
- **PHP**: 7.2 or higher
- **MySQL**: 5.6 or higher
- **Memory**: 64MB minimum (128MB recommended)

## File Permissions

Recommended permissions:
- Directories: 755
- PHP files: 644
- CSS/JS files: 644

## Security

The plugin follows WordPress security best practices:
- Nonce verification for AJAX requests
- Capability checks for admin access
- Input sanitization and output escaping
- No external dependencies (except optional DomPDF)

## Updating

When a new version is available:
1. Deactivate the plugin
2. Replace the plugin folder with the new version
3. Reactivate the plugin

Note: No database tables are created, so updates are safe.

## Uninstallation

To remove the plugin:
1. Deactivate the plugin
2. Delete the plugin files
3. Optionally, remove uploaded PDFs from `wp-content/uploads/rclb-pdfs/`

## Getting Help

If you encounter issues:
1. Check this installation guide
2. Review the README.md file
3. Check WordPress error logs
4. Enable WordPress debugging:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   ```

## Next Steps

After successful installation:
1. Create your first resume
2. Experiment with different templates
3. Try the color customization
4. Build a matching cover letter
5. Export to PDF

Happy building! 🚀
