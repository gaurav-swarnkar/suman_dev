# Configuration System - Summary

## ✨ What's Been Created

Your portfolio now has a **production-ready configuration system** that automatically manages different URLs for local development and production.

---

## 📂 New Files

### 1. **config.php** - Configuration Hub
- Automatically detects environment (local vs. production)
- Sets appropriate URLs: `http://test.sumansahu.local` or `https://test.sumansahu.in`
- Manages all centralized settings (email, company, role, social links)
- Easy to extend with new settings

### 2. **index.php** - Configuration-Enabled Site
- Same HTML structure as `index.html`
- Integrated with `config.php` for dynamic content
- Uses PHP to inject configuration values
- Example uses:
  - Company name from config
  - Contact email from config
  - Any other settings as needed

### 3. **CONFIG_README.md** - Technical Documentation
- Detailed technical reference
- Configuration variables explained
- Usage examples
- Security best practices

### 4. **SETUP_GUIDE.md** - User Guide
- Quick start guide
- How to customize settings
- Deployment instructions
- FAQ section

### 5. **.htaccess** (Updated)
- Added optional redirect from `index.html` to `index.php`
- Preserves existing SEO headers

---

## 🎯 How It Works

```
User visits site
    ↓
config.php detects domain
    ↓
Environment identified (local or production)
    ↓
Correct BASE_URL set
    ↓
index.php loads with configuration
    ↓
Site displays with proper URLs
```

### Example: Email Link
```php
<!-- In index.php -->
<a href="mailto:<?php echo $config['contact_email']; ?>">
  Email me
</a>

<!-- Renders as -->
<a href="mailto:hello@sumansahu.in">
  Email me
</a>
```

---

## 🌐 URLs & Access

### Local (Development)
- **Main site:** `http://test.sumansahu.local/index.php`
- **Config detection:** Looks for `.local` domain and `localhost`

### Production
- **Main site:** `https://test.sumansahu.in/index.php`
- **Config detection:** Looks for other domains
- **Protocol:** Automatically uses HTTPS

---

## 🔄 Configuration Variables

All managed in **`config.php`**:

```php
// Auto-detected
define('ENV', 'local');  // or 'production'
define('BASE_URL', 'http://test.sumansahu.local');

// Same for all environments
define('SITE_TITLE', 'Suman Sahu · Designer');
define('SITE_DESCRIPTION', 'Suman Sahu, designer. Portfolio.');
define('CONTACT_EMAIL', 'hello@sumansahu.in');
define('CURRENT_COMPANY', '[Current company]');
define('CURRENT_ROLE', 'Product Designer');

// Social links array
$social_links = array(
    'email' => '...',
    'linkedin' => '...',
    'instagram' => '...',
    'behance' => '...'
);
```

---

## ✅ Benefits

| Feature | Benefit |
|---------|---------|
| **Auto-Detection** | No manual URL changes needed |
| **Single Source of Truth** | Change settings in one file |
| **Easy Deployment** | Upload to production, no code changes |
| **Flexible** | Easy to add more settings anytime |
| **Secure** | Sensitive config in one protected file |
| **Backward Compatible** | Original `index.html` still works |

---

## 🚀 Deployment Workflow

**Before Production:**
- Edit `config.php` with your production domain
- Test locally at `http://test.sumansahu.local`

**When Deploying:**
1. Upload all files to production server
2. Ensure domain is configured to `test.sumansahu.in`
3. That's it! No code changes needed.

**On Production Server:**
- `config.php` automatically detects `test.sumansahu.in`
- Uses HTTPS (production setting)
- All URLs and settings switch to production values

---

## 📝 Next Steps

1. **Test:** Visit `http://test.sumansahu.local/index.php`
2. **Customize:** Edit `config.php` with your info
3. **Update Content:** Edit the placeholder sections in `index.php`
4. **Deploy:** Upload to production when ready

---

## 📚 Documentation

- **CONFIG_README.md** - Technical details and configuration options
- **SETUP_GUIDE.md** - Quick start and customization guide
- **config.php** - Source code with inline comments

---

## 🎓 Key Features Used

✨ PHP for server-side configuration  
✨ Automatic environment detection  
✨ Domain-based configuration  
✨ Centralized settings management  
✨ Production-ready deployment  

Enjoy your new configuration system! 🚀
