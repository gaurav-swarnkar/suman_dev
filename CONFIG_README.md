# Portfolio Configuration System

## Overview
This portfolio uses a centralized configuration file (`config.php`) to manage environment-specific settings. This allows you to maintain different URLs and settings for local development and production without changing code.

## How It Works

### Configuration File: `config.php`
- **Automatically detects your environment** based on the domain
- Sets appropriate URLs and settings for each environment
- Returns a configuration array for use throughout your site

### Environment Detection Logic
```
Local Development:
  - test.sumansahu.local → BASE_URL = http://test.sumansahu.local
  - localhost
  - 127.0.0.1
  - Any .local domain

Production:
  - test.sumansahu.in → BASE_URL = https://test.sumansahu.in
  - Any other domain
```

## Using the Configuration

### In PHP Files (like index.php):
```php
<?php
$config = require_once 'config.php';
$base_url = $config['base_url'];
$email = $config['contact_email'];
?>

<!-- Use in HTML -->
<a href="mailto:<?php echo $config['contact_email']; ?>">Email me</a>
```

## Available Configuration Variables

| Variable | Purpose | Local | Production |
|----------|---------|-------|------------|
| `base_url` | Site base URL | `http://test.sumansahu.local` | `https://test.sumansahu.in` |
| `site_title` | Browser tab title | Same for both environments |
| `site_description` | Meta description | Same for both environments |
| `contact_email` | Contact email address | `hello@sumansahu.in` |
| `current_company` | Current employer | Defined in config |
| `current_role` | Current job title | Defined in config |
| `social_links` | Social media URLs | Array of links |

## To Update Configuration

Edit `config.php` and modify:
- **Email:** Change `CONTACT_EMAIL`
- **Company/Role:** Change `CURRENT_COMPANY` and `CURRENT_ROLE`
- **Social Links:** Update the `$social_links` array
- **Environment Detection:** Adjust the domain detection logic if needed

## Why Use This System?

✅ **Single Source of Truth** - Change settings in one place  
✅ **Environment-Aware** - Automatically uses correct URLs  
✅ **Easy to Deploy** - No manual URL changes when going live  
✅ **Flexible** - Easy to add more settings later (API keys, etc.)  
✅ **Secure** - Keep sensitive config separate from version control

## Files Modified/Created

- `config.php` - Configuration file (NEW)
- `index.php` - Updated to use config (REPLACES index.html)
- Original `index.html` is still available as backup

## Accessing Your Site

**Local:** http://test.sumansahu.local  
**Production:** https://test.sumansahu.in

Both URLs now automatically use the correct configuration!
