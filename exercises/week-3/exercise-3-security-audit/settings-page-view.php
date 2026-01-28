<?php
/**
 * Settings Page View Template
 *
 * SECURITY ISSUES: XSS vulnerabilities from unescaped output
 *
 * @package WordPress
 */
?>

<div class="wrap">
    <!-- BUG 7: Title not escaped (XSS vulnerability) -->
    <h1><?php echo $site_title; ?> Settings</h1>

    <form method="post" action="">
        <!-- BUG 8: Missing nonce field for CSRF protection -->

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="site_title">Site Title</label>
                </th>
                <td>
                    <!-- BUG 9: Value attribute not escaped (XSS vulnerability) -->
                    <input type="text"
                           id="site_title"
                           name="site_title"
                           value="<?php echo $site_title; ?>"
                           class="regular-text">
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="site_tagline">Site Tagline</label>
                </th>
                <td>
                    <!-- BUG 10: Value attribute not escaped -->
                    <input type="text"
                           id="site_tagline"
                           name="site_tagline"
                           value="<?php echo $site_tagline; ?>"
                           class="regular-text">
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="admin_email">Admin Email</label>
                </th>
                <td>
                    <!-- BUG 11: Value attribute not escaped -->
                    <input type="email"
                           id="admin_email"
                           name="admin_email"
                           value="<?php echo $admin_email; ?>"
                           class="regular-text">
                    <p class="description">
                        This email will receive admin notifications.
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">
                    <label for="custom_css">Custom CSS</label>
                </th>
                <td>
                    <!-- BUG 12: Textarea content not escaped (XSS vulnerability) -->
                    <textarea id="custom_css"
                              name="custom_css"
                              rows="10"
                              class="large-text code"><?php echo $custom_css; ?></textarea>
                    <p class="description">
                        Add custom CSS that will be applied site-wide.
                    </p>
                </td>
            </tr>
        </table>

        <?php submit_button(); ?>
    </form>

    <hr>

    <h2>Current Settings Summary</h2>
    <div class="settings-summary">
        <!-- BUG 13: Multiple unescaped outputs -->
        <p><strong>Site Title:</strong> <?php echo $site_title; ?></p>
        <p><strong>Site Tagline:</strong> <?php echo $site_tagline; ?></p>
        <p><strong>Admin Email:</strong> <?php echo $admin_email; ?></p>
    </div>
</div>

<style>
.settings-summary {
    background: #f0f0f1;
    border: 1px solid #c3c4c7;
    border-radius: 4px;
    padding: 1rem;
    margin-top: 1rem;
}

.settings-summary p {
    margin: 0.5rem 0;
}
</style>
