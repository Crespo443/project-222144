# 🚀 Deployment Checklist

## Critical Steps for Image Upload to Work in Production

### 1. Create Storage Symlink

After deploying to production, run:

```bash
php artisan storage:link
```

This creates a symbolic link from `public/storage` to `storage/app/public`.

### 2. Set Proper Directory Permissions

Ensure the storage directories have write permissions:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

For specific image directories:

```bash
chmod -R 775 storage/app/public/posts
chmod -R 775 storage/app/public/avatars
```

### 3. Verify Directory Structure

Ensure these directories exist:

```bash
mkdir -p storage/app/public/posts
mkdir -p storage/app/public/avatars
```

### 4. Check Web Server Configuration

#### For Apache (.htaccess)

Ensure `FollowSymLinks` is enabled in your Apache config or .htaccess:

```apache
Options +FollowSymLinks
```

#### For Nginx

Add to your server block:

```nginx
location /storage {
    alias /path/to/your/project/storage/app/public;
}
```

### 5. Environment Variables

Ensure your `.env` has the correct APP_URL:

```env
APP_URL=https://yourdomain.com
```

### 6. Clear All Caches

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### 7. Verify Image Path in Database

After creating a post, check the database to ensure the image path is stored as:

- ✅ Correct: `posts/filename.jpg`
- ❌ Wrong: `public/posts/filename.jpg`

### 8. Test Image Access

Try accessing the image directly in browser:

```
https://yourdomain.com/storage/posts/filename.jpg
```

## Common Issues & Solutions

### Issue 1: 404 Not Found for Images

**Solution:**

```bash
php artisan storage:link
```

### Issue 2: Permission Denied

**Solution:**

```bash
sudo chown -R www-data:www-data storage
sudo chmod -R 775 storage
```

### Issue 3: Symbolic Link Already Exists

**Solution:**

```bash
rm public/storage
php artisan storage:link
```

### Issue 4: Images work locally but not in production

**Causes:**

- Storage link not created in production
- Wrong file permissions (should be 775 or 755)
- SELinux blocking access (if on RHEL/CentOS)
- Wrong APP_URL in .env

**For SELinux:**

```bash
sudo chcon -R -t httpd_sys_rw_content_t storage
```

## Quick Deployment Script

Create a file `deploy.sh`:

```bash
#!/bin/bash

# Pull latest code
git pull origin main

# Install dependencies
composer install --optimize-autoloader --no-dev

# Run migrations
php artisan migrate --force

# Clear and cache config
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage link (ignore if exists)
php artisan storage:link 2>/dev/null || true

# Set permissions
chmod -R 775 storage bootstrap/cache

# Restart services (adjust based on your setup)
# sudo systemctl restart php8.2-fpm
# sudo systemctl reload nginx

echo "✅ Deployment completed!"
```

Make it executable:

```bash
chmod +x deploy.sh
```

## Debugging Commands

Check if symlink exists:

```bash
ls -la public/ | grep storage
```

Check storage permissions:

```bash
ls -la storage/app/public
```

Check if image file exists:

```bash
ls -la storage/app/public/posts/
```

Test file upload permissions:

```bash
touch storage/app/public/test.txt && rm storage/app/public/test.txt
```

## Production Checklist

- [ ] Run `php artisan storage:link`
- [ ] Set storage permissions (775)
- [ ] Create posts and avatars directories
- [ ] Verify APP_URL in .env
- [ ] Clear all caches
- [ ] Test image upload
- [ ] Test image display
- [ ] Check browser console for 404 errors
- [ ] Check Laravel logs: `storage/logs/laravel.log`

## Security Notes

⚠️ **Never commit these to git:**

- `.env` file
- `storage/app/public/*` (images)
- `public/storage` (symlink)
- `vendor/` directory

✅ **Always backup:**

- `storage/app/public/posts/`
- `storage/app/public/avatars/`
- Database before migration

## Need Help?

If images still don't appear:

1. Check Laravel logs: `tail -f storage/logs/laravel.log`
2. Check web server error logs
3. Use browser dev tools to see the actual image URL
4. Verify the database has correct image paths
