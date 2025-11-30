# Quick Start Guide

## Installation Steps

### 1. Configure Database

Edit `config/database.php` and update these lines:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');             // Your MySQL password
define('DB_NAME', 'toonchii_blog');
define('SITE_URL', 'http://localhost/toonchii');  // Update with your URL
```

### 2. Run Setup Script

Open your browser and navigate to:
```
http://localhost/toonchii/setup.php
```

Or run from command line:
```bash
php setup.php
```

This will:
- Create the database
- Create all necessary tables
- Create default admin user
- Set up default settings

### 3. Login to Admin Panel

Navigate to:
```
http://localhost/toonchii/admin/login.php
```

**Default Credentials:**
- Username: `admin`
- Password: `admin123`

⚠️ **Change the password immediately after first login!**

### 4. Start Blogging!

1. Go to "New Post" to create your first blog post
2. Add categories in "Categories"
3. Configure your site in "Settings"
4. View your blog at the homepage

## Troubleshooting

### Database Connection Error
- Check your database credentials in `config/database.php`
- Make sure MySQL is running
- Verify the database name is correct

### Can't Login
- Default credentials: admin / admin123
- If you changed the password and forgot it, you can reset it in the database or run `setup.php` again (this will recreate the admin user)

### Pages Not Loading
- Make sure mod_rewrite is enabled (for Apache)
- Check that `.htaccess` file exists
- Verify your web server is configured correctly

### Images Not Showing
- Featured images use URLs - make sure the URLs are accessible
- For local images, use full URLs like `http://localhost/toonchii/uploads/image.jpg`

## Next Steps

1. **Change Admin Password** - Create a strong password
2. **Update Site Settings** - Add your site name, logo, and AdSense code
3. **Create Categories** - Organize your content
4. **Write Your First Post** - Start blogging!

Enjoy your new blog! 🎉

