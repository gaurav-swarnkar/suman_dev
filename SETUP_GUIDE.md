# Setup Guide - Configuration System

## ✅ What's Been Set Up

Your portfolio now has a **centralized configuration system** that automatically manages URLs for different environments:

### Files Created:
1. **`config.php`** - Configuration file with auto-environment detection
2. **`index.php`** - New PHP version that uses the config
3. **`CONFIG_README.md`** - Full documentation
4. **`.htaccess`** (updated) - Handles redirects

### How to Use

#### Option 1: Use `index.php` (Recommended) ✨
Your site will automatically use the right configuration:
- **Local:** `http://test.sumansahu.local/index.php`
- **Production:** `https://test.sumansahu.in/index.php`

#### Option 2: Keep Using `index.html`
If you prefer the original HTML file, it still works as-is:
- **Local:** `http://test.sumansahu.local/index.html`
- **Production:** `https://test.sumansahu.in/index.html`

> **Note:** Only `index.php` uses the configuration system. The `index.html` file is a pure HTML/CSS/JS file without config integration.

---

## 🔧 Customizing Configuration

Edit **`config.php`** to change:

### Email Address:
```php
define('CONTACT_EMAIL', 'hello@sumansahu.in');  // Change this
```

### Company/Role Info:
```php
define('CURRENT_COMPANY', '[Current company]');
define('CURRENT_ROLE', 'Product Designer');
```

### Social Links:
```php
$social_links = array(
    'email' => 'mailto:' . CONTACT_EMAIL,
    'linkedin' => '#',           // Add your LinkedIn URL
    'instagram' => '#',          // Add your Instagram URL
    'behance' => '#'             // Add your Behance/Dribbble URL
);
```

---

## 🚀 Deployment to Production

No code changes needed! When you deploy to `test.sumansahu.in`:

1. Upload all files (including `config.php` and `index.php`)
2. `config.php` automatically detects the domain
3. URLs automatically switch to HTTPS and production URLs
4. Everything works as expected!

---

## 📋 URL Detection Logic

### Local Development (Uses HTTP):
- `test.sumansahu.local` → `http://test.sumansahu.local`
- `localhost`
- `127.0.0.1`
- Any `.local` domain

### Production (Uses HTTPS):
- `test.sumansahu.in` → `https://test.sumansahu.in`
- Any other domain

You can modify the detection logic in `config.php` if needed.

---

## 🎯 Next Steps

1. **Test locally:** Visit `http://test.sumansahu.local/index.php`
2. **Customize config:** Edit `config.php` with your info
3. **Update content:** Edit the placeholder text in `index.php`
4. **Deploy:** Upload files to your production server - no changes needed!

---

## ❓ FAQ

**Q: Can I still use `index.html`?**  
A: Yes! Both `index.html` (pure HTML) and `index.php` (config-enabled) exist. Use whichever you prefer.

**Q: Do I need to change anything for production?**  
A: No! Just upload the files. `config.php` handles everything automatically.

**Q: How do I add more settings?**  
A: Add them to `config.php` following the same pattern. Any PHP variable or constant can go there.

**Q: What if my domain is different?**  
A: Edit the domain detection logic in `config.php` to match your domain.

---

## 📞 Support

For questions about the configuration system, see **`CONFIG_README.md`** for more details.
