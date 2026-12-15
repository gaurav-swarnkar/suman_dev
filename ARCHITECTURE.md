# Configuration System Architecture

## System Flow Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                     USER VISITS WEBSITE                         │
└────────────────────────────┬────────────────────────────────────┘
                             │
                             ▼
                  ┌──────────────────────┐
                  │   Browser requests   │
                  │   index.php          │
                  └──────────┬───────────┘
                             │
                             ▼
                  ┌──────────────────────┐
                  │  config.php loads    │
                  └──────────┬───────────┘
                             │
                             ▼
              ┌──────────────────────────────┐
              │  Detect current domain       │
              │  $_SERVER['HTTP_HOST']       │
              └──────────┬───────────────────┘
                         │
        ┌────────────────┴────────────────┐
        │                                 │
        ▼                                 ▼
   ┌─────────────┐              ┌──────────────────┐
   │ Local?      │              │ Production?      │
   │ (.local/    │              │ (Other domain)   │
   │  localhost) │              │                  │
   └────┬────────┘              └────┬─────────────┘
        │                            │
        ▼                            ▼
   ┌─────────────┐          ┌──────────────────┐
   │ ENV=local   │          │ ENV=production   │
   │ PROTOCOL=   │          │ PROTOCOL=        │
   │   HTTP      │          │   HTTPS          │
   │ BASE_URL=   │          │ BASE_URL=        │
   │  http://    │          │  https://        │
   │  test.      │          │  test.sumansahu  │
   │  sumansahu  │          │  .in             │
   │  .local     │          │                  │
   └────┬────────┘          └────┬─────────────┘
        │                        │
        └────────────┬───────────┘
                     │
                     ▼
        ┌──────────────────────────┐
        │  Load all configuration  │
        │  settings (email, role,  │
        │  company, social links)  │
        └──────────┬───────────────┘
                   │
                   ▼
        ┌──────────────────────────┐
        │  Return config array     │
        │  back to index.php       │
        └──────────┬───────────────┘
                   │
                   ▼
        ┌──────────────────────────┐
        │  index.php renders HTML  │
        │  with config values      │
        │  embedded                │
        └──────────┬───────────────┘
                   │
                   ▼
        ┌──────────────────────────┐
        │  Browser displays page   │
        │  with correct URLs &     │
        │  settings for environment│
        └──────────────────────────┘
```

---

## Configuration Data Structure

```
config.php
│
├── ENV Detection
│   ├── IF contains '.local' or 'localhost' → LOCAL
│   └── ELSE → PRODUCTION
│
├── LOCAL Environment Settings
│   ├── BASE_URL = "http://test.sumansahu.local"
│   └── PROTOCOL = "http"
│
├── PRODUCTION Environment Settings
│   ├── BASE_URL = "https://test.sumansahu.in"
│   └── PROTOCOL = "https"
│
├── Common Settings (All Environments)
│   ├── SITE_TITLE = "Suman Sahu · Designer"
│   ├── SITE_DESCRIPTION = "Suman Sahu, designer. Portfolio."
│   ├── CONTACT_EMAIL = "hello@sumansahu.in"
│   ├── CURRENT_COMPANY = "[Current company]"
│   ├── CURRENT_ROLE = "Product Designer"
│   │
│   └── Social Links Array
│       ├── email → "mailto:hello@sumansahu.in"
│       ├── linkedin → "#"
│       ├── instagram → "#"
│       └── behance → "#"
│
└── Return Config Array
    └── To index.php for rendering
```

---

## File Interactions

```
                        config.php
                            ▲
                            │
                    (require_once)
                            │
                    ┌───────┴────────┐
                    │                │
                 index.php       (optional)
                 (uses config)   index.html
                                (pure HTML)

FLOW:
1. Browser requests index.php
2. index.php loads config.php
3. config.php auto-detects environment
4. config.php returns configuration array
5. index.php renders HTML with config values
6. Browser displays final page
```

---

## Decision Tree: Which File to Use?

```
Do you want auto-environment detection?
│
├─ YES → Use index.php ✨
│        ✓ Auto-detects local vs production
│        ✓ Uses config.php settings
│        ✓ URLs change automatically
│        ✓ Production-ready
│
└─ NO → Use index.html
         (Works as-is, no config needed)
```

---

## Deployment Process

```
LOCAL DEVELOPMENT
│
├── config.php auto-detects: test.sumansahu.local
├── Sets: BASE_URL = "http://test.sumansahu.local"
└── Uses: HTTP protocol

   │
   │ Upload files
   ▼

PRODUCTION SERVER
│
├── config.php auto-detects: test.sumansahu.in
├── Sets: BASE_URL = "https://test.sumansahu.in"
└── Uses: HTTPS protocol

✓ No manual URL changes needed!
✓ No environment-specific files!
✓ Single deployment process!
```

---

## Configuration Variables Reference

```
ALWAYS DEFINED:
├── ENV              → 'local' or 'production'
├── BASE_URL         → Full site URL (auto-set)
├── SITE_TITLE       → Browser tab title
├── SITE_DESCRIPTION → Meta description
├── CONTACT_EMAIL    → Contact email address
├── CURRENT_COMPANY  → Current employer
├── CURRENT_ROLE     → Current job title
└── $social_links    → Array of social media URLs

ENVIRONMENT-SPECIFIC:
├── LOCAL
│   ├── BASE_URL = "http://test.sumansahu.local"
│   └── Protocol = "http"
│
└── PRODUCTION
    ├── BASE_URL = "https://test.sumansahu.in"
    └── Protocol = "https"
```

---

## Usage in index.php

```php
<?php
// At top of file
$config = require_once 'config.php';

// Extract commonly used values
$base_url = $config['base_url'];
$email = $config['contact_email'];
?>

<!-- In HTML: -->
<p><?php echo htmlspecialchars($config['site_title']); ?></p>
<a href="mailto:<?php echo htmlspecialchars($config['contact_email']); ?>">
  Contact
</a>
<p class="at">[ <?php echo htmlspecialchars($config['current_company']); ?> ]</p>
<b><?php echo htmlspecialchars($config['current_role']); ?></b>
```

---

## Security Considerations

```
✅ GOOD PRACTICES:
├── Keep config.php in root directory
├── Use htmlspecialchars() when echoing config
├── Don't commit secrets to git
├── Use environment variables for sensitive data
└── Restrict file permissions

❌ AVOID:
├── Storing passwords in config.php
├── Directly echoing config without escaping
├── Committing .gitignore-listed files
├── Using config in client-side JavaScript
└── Storing API keys in public files
```

---

This architecture ensures:
- 🎯 **Single point of configuration**
- 🔄 **Automatic environment switching**
- 🚀 **Easy deployment**
- 🔒 **Maintainable and secure**
- 📈 **Scalable for future changes**
