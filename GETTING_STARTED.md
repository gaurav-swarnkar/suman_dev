# 🎉 Configuration System - Getting Started

## What You Now Have

A **production-ready configuration system** that automatically manages different URLs for local and production environments. No manual URL changes ever needed again!

---

## 🚀 Quick Start (2 Minutes)

### 1. Test Locally
Open in your browser:
```
http://test.sumansahu.local/index.php
```

You should see your portfolio with the config system active.

### 2. Customize
Edit the file: `config.php`

Look for these lines and update them:
```php
define('CONTACT_EMAIL', 'hello@sumansahu.in');     // Your email
define('CURRENT_COMPANY', '[Current company]');    // Your company
define('CURRENT_ROLE', 'Product Designer');        // Your role

$social_links = array(
    'linkedin' => '#',           // Add your LinkedIn
    'instagram' => '#',          // Add your Instagram
    'behance' => '#'             // Add your portfolio site
);
```

### 3. Deploy to Production
1. Upload all files to `test.sumansahu.in`
2. That's it! Everything works automatically.

---

## 📂 New Files Explained

| File | Purpose | Edit? |
|------|---------|-------|
| `config.php` | Configuration hub | ✏️ YES |
| `index.php` | Main site (uses config) | Rarely |
| `QUICK_REFERENCE.md` | Quick lookup guide | No |
| `CONFIG_SYSTEM_SUMMARY.md` | System overview | No |
| `SETUP_GUIDE.md` | Detailed setup | No |
| `CONFIG_README.md` | Technical docs | No |
| `ARCHITECTURE.md` | System architecture | No |

---

## 🎯 How It Works (In 30 Seconds)

```
You visit: http://test.sumansahu.local/index.php
                        ↓
            config.php detects: "it's local"
                        ↓
            Sets BASE_URL = "http://test.sumansahu.local"
                        ↓
            index.php uses these settings
                        ↓
            Your site loads with correct URLs
```

When deployed to production:
```
You visit: https://test.sumansahu.in/index.php
                        ↓
            config.php detects: "it's production"
                        ↓
            Sets BASE_URL = "https://test.sumansahu.in"
                        ↓
            index.php uses these settings
                        ↓
            Your site loads with HTTPS + production URLs
```

**No code changes needed!**

---

## ✨ Key Benefits

✅ **One configuration file** - Change settings once, works everywhere  
✅ **Auto environment detection** - Automatically uses correct URLs  
✅ **Easy deployment** - Upload to production with zero changes  
✅ **Production-ready** - Handles HTTP/HTTPS automatically  
✅ **Secure** - Centralized settings management  
✅ **Flexible** - Easy to add more settings anytime  

---

## 🔧 Configuration Options

### Email (Used in contact link)
```php
define('CONTACT_EMAIL', 'hello@sumansahu.in');
```

### Company/Role (Shown on site)
```php
define('CURRENT_COMPANY', '[Current company]');
define('CURRENT_ROLE', 'Product Designer');
```

### Site Info (Meta tags & page title)
```php
define('SITE_TITLE', 'Suman Sahu · Designer');
define('SITE_DESCRIPTION', 'Suman Sahu, designer. Portfolio.');
```

### Social Links
```php
$social_links = array(
    'email' => 'mailto:hello@sumansahu.in',
    'linkedin' => 'https://linkedin.com/in/yourusername',
    'instagram' => 'https://instagram.com/yourusername',
    'behance' => 'https://behance.net/yourusername'
);
```

---

## 🌐 How Environment Detection Works

| You visit | config.php detects | BASE_URL set to | Protocol |
|-----------|-------------------|-----------------|----------|
| test.sumansahu.local | Local (.local domain) | http://test.sumansahu.local | HTTP |
| localhost | Local | http://localhost | HTTP |
| 127.0.0.1 | Local | http://127.0.0.1 | HTTP |
| test.sumansahu.in | Production (other domain) | https://test.sumansahu.in | HTTPS |

---

## 📋 Before You Deploy

Checklist for production:

- [ ] Edit `config.php` with your info
- [ ] Test locally: `http://test.sumansahu.local/index.php`
- [ ] Verify email link works
- [ ] Verify company/role display correctly
- [ ] Verify all social links are set
- [ ] Upload all files to production
- [ ] Test on production: `https://test.sumansahu.in`

---

## 🤔 Common Questions

**Q: Do I need to change anything for production?**  
A: No! Just upload the files. config.php handles everything.

**Q: What if my domain is different?**  
A: Edit the domain detection in config.php (easy to modify).

**Q: Can I still use index.html?**  
A: Yes! Both index.html and index.php work. Use index.php for config benefits.

**Q: How do I add more settings?**  
A: Add them to config.php following the same pattern.

**Q: What if something breaks?**  
A: See TROUBLESHOOTING section below.

---

## 🆘 Troubleshooting

### Page shows blank?
- Verify PHP is working: Check if `<?php echo "test"; ?>` works
- Check server error logs
- Ensure config.php is in the same directory as index.php

### Email link broken?
- Edit config.php and check CONTACT_EMAIL value
- Make sure you're using index.php (not index.html)
- Verify syntax: `'mailto:email@example.com'`

### Shows wrong URL?
- Clear browser cache (Ctrl+Shift+Delete)
- Verify domain matches local or production
- Check config.php domain detection logic

### Social links don't work?
- Edit config.php and add full URLs
- Example: `'linkedin' => 'https://linkedin.com/in/yourprofile'`
- Use https:// for security

---

## 📚 Documentation Guide

| Document | When to Read |
|----------|-------------|
| **This file (GETTING_STARTED.md)** | First! Quick overview |
| **QUICK_REFERENCE.md** | For quick lookups while editing |
| **CONFIG_SYSTEM_SUMMARY.md** | Need system overview |
| **SETUP_GUIDE.md** | Detailed setup instructions |
| **CONFIG_README.md** | Technical reference |
| **ARCHITECTURE.md** | Understand how it works |

---

## 🎓 Next Steps

1. **Right now:** 
   - Open `http://test.sumansahu.local/index.php` in browser
   - Verify it loads correctly

2. **Next 5 minutes:**
   - Edit config.php with your info
   - Refresh browser and verify changes appear

3. **Before deployment:**
   - Follow the checklist above
   - Test all links and social buttons
   - Verify on production domain

4. **In production:**
   - Upload all files
   - Test at https://test.sumansahu.in
   - Verify everything works automatically

---

## 💡 Pro Tips

- Keep config.php safe - don't share it publicly
- Use HTTPS URLs for social links
- Always test locally before deploying
- Keep backup of config.php before major changes
- Use htmlspecialchars() when adding user input
- Test on both local and production domains

---

## 🎉 You're All Set!

Your portfolio now has:
- ✅ Automatic environment detection
- ✅ Centralized configuration
- ✅ Production-ready setup
- ✅ Easy deployment workflow
- ✅ Professional infrastructure

**Start editing config.php and customizing your site!**

---

## 📞 Quick Links

- **Configuration:** [config.php](config.php)
- **Main Site:** [index.php](index.php)
- **Quick Ref:** [QUICK_REFERENCE.md](QUICK_REFERENCE.md)
- **Setup:** [SETUP_GUIDE.md](SETUP_GUIDE.md)
- **Architecture:** [ARCHITECTURE.md](ARCHITECTURE.md)

Enjoy! 🚀
