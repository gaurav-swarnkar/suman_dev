# Quick Reference - Configuration System

## 🎯 Access Your Site

```
Local:       http://test.sumansahu.local/index.php
Production:  https://test.sumansahu.in/index.php
```

## 📝 Edit Configuration

File: `config.php`

### Change Email:
Find this line:
```php
define('CONTACT_EMAIL', 'hello@sumansahu.in');
```

### Change Company/Role:
```php
define('CURRENT_COMPANY', '[Current company]');
define('CURRENT_ROLE', 'Product Designer');
```

### Add Social Links:
```php
$social_links = array(
    'email' => 'mailto:' . CONTACT_EMAIL,
    'linkedin' => 'https://linkedin.com/in/yourusername',
    'instagram' => 'https://instagram.com/yourusername',
    'behance' => 'https://behance.net/yourusername'
);
```

## 🔄 How Environment Detection Works

| Domain | Environment | Protocol | BASE_URL |
|--------|-------------|----------|----------|
| test.sumansahu.local | Local | HTTP | http://test.sumansahu.local |
| localhost | Local | HTTP | http://localhost |
| 127.0.0.1 | Local | HTTP | http://127.0.0.1 |
| *.local | Local | HTTP | http://[domain] |
| test.sumansahu.in | Production | HTTPS | https://test.sumansahu.in |
| Any other | Production | HTTPS | https://[domain] |

## 📂 File Structure

```
sumansahu/test/
├── config.php                    ← Configuration (EDIT THIS)
├── index.php                     ← Main site (uses config)
├── index.html                    ← Backup (pure HTML)
├── .htaccess                     ← Server config
├── CONFIG_SYSTEM_SUMMARY.md      ← Overview
├── CONFIG_README.md              ← Technical docs
├── SETUP_GUIDE.md                ← User guide
├── suman-puppy-v2.gif            ← Avatar image
├── suman-puppy.gif               ← Avatar image (alt)
└── backup/                       ← Backup files
```

## 🚀 To Deploy to Production

1. Keep `config.php` as-is (auto-detection works)
2. Upload all files to `test.sumansahu.in`
3. That's it! No manual changes needed.

The domain `test.sumansahu.in` will be automatically detected, and all settings will switch to production values.

## ✅ Verification Checklist

After setup:
- [ ] `config.php` file exists
- [ ] `index.php` file exists
- [ ] Can access: `http://test.sumansahu.local/index.php`
- [ ] Contact email shows correct address
- [ ] Company/role displays correctly

## 💡 Tips

- Always edit `config.php` for settings changes
- Keep `index.html` as backup (doesn't need config)
- Use `index.php` for all configuration benefits
- Never commit secrets to version control
- Test locally before deploying to production

## 🆘 If Something Goes Wrong

1. **Page shows blank?**
   - Check if PHP is enabled on server
   - Verify `config.php` has correct syntax

2. **Email link broken?**
   - Edit `config.php` and check `CONTACT_EMAIL`
   - Ensure `index.php` is being used (not `index.html`)

3. **Wrong URL showing?**
   - Check domain matches local or production
   - Verify `.local` domain if testing locally

4. **Social links not working?**
   - Edit `$social_links` array in `config.php`
   - Add full URLs (starting with http:// or https://)

---

**Need more help?** See:
- `CONFIG_README.md` - Technical reference
- `SETUP_GUIDE.md` - Detailed setup instructions
