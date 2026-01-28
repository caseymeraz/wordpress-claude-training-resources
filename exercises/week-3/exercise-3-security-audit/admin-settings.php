<?php
/**
 * Admin Settings Page with Security Vulnerabilities
 *
 * SECURITY ISSUES: Multiple critical vulnerabilities
 * Your task is to identify and fix all security issues using /security-audit
 *
 * @package WordPress
 */

// BUG 1: No capability check - any logged-in user can access
// Should use: current_user_can('manage_options')

// BUG 2: No nonce verification for CSRF protection
// Should check: wp_verify_nonce($_POST['_wpnonce'], 'save_settings')

if (isset($_POST['submit'])) {
    // BUG 3: Direct use of $_POST without sanitization
    $site_title = $_POST['site_title'];
    $site_tagline = $_POST['site_tagline'];
    $admin_email = $_POST['admin_email'];
    $custom_css = $_POST['custom_css'];

    // BUG 4: Direct SQL query without $wpdb->prepare() - SQL Injection vulnerability
    global $wpdb;
    $wpdb->query("UPDATE {$wpdb->options} SET option_value = '$site_title' WHERE option_name = 'blogname'");
    $wpdb->query("UPDATE {$wpdb->options} SET option_value = '$site_tagline' WHERE option_name = 'blogdescription'");

    // BUG 5: Email not validated before saving
    update_option('admin_email', $admin_email);

    // BUG 6: Custom CSS stored without sanitization (XSS vulnerability)
    update_option('custom_css', $custom_css);

    echo '<div class="notice notice-success"><p>Settings saved successfully!</p></div>';
}

// Get current values
$site_title = get_option('blogname');
$site_tagline = get_option('blogdescription');
$admin_email = get_option('admin_email');
$custom_css = get_option('custom_css');

// Include the view template
include 'settings-page-view.php';
