<?php
/**
 * Configuration file for environment-specific settings
 * Automatically detects local vs production environment
 */

// Get current domain
$domain = $_SERVER['HTTP_HOST'];

// Determine environment and set URLs
if (strpos($domain, 'localhost') !== false || strpos($domain, '127.0.0.1') !== false || strpos($domain, '.local') !== false) {
    // Local development environment
    define('ENV', 'local');
    define('BASE_URL', 'http://test.sumansahu.local');
    define('SITE_NAME', 'Suman Sahu - Portfolio (Local)');
} else {
    // Production environment
    define('ENV', 'production');
    define('BASE_URL', 'https://test.sumansahu.in');
    define('SITE_NAME', 'Suman Sahu - Portfolio');
}

// Common settings (same for all environments)
define('SITE_TITLE', 'Suman Sahu · Designer');
define('SITE_DESCRIPTION', 'Suman Sahu, designer. Portfolio.');

// Email configuration
define('CONTACT_EMAIL', 'hello@sumansahu.in');

// Social links (can be modified as needed)
$social_links = array(
    'email' => 'mailto:' . CONTACT_EMAIL,
    'linkedin' => '#',
    'instagram' => '#',
    'behance' => '#'
);

// Company/role information
define('CURRENT_COMPANY', '[Current company]');
define('CURRENT_ROLE', 'Product Designer');

// Return settings for access
return array(
    'env' => ENV,
    'base_url' => BASE_URL,
    'site_name' => SITE_NAME,
    'site_title' => SITE_TITLE,
    'site_description' => SITE_DESCRIPTION,
    'contact_email' => CONTACT_EMAIL,
    'social_links' => $social_links,
    'current_company' => CURRENT_COMPANY,
    'current_role' => CURRENT_ROLE
);
?>
