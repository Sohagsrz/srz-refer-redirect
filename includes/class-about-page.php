<?php
/**
 * About Page Class
 *
 * Displays developer information and plugin details.
 */

if (!defined('ABSPATH')) {
    exit;
}

class SRZ_Refer_Redirect_About_Page {
    
    /**
     * Render about page
     */
    public function render() {
        ?>
        <div class="wrap srz-refer-redirect-about">
            <h1><?php _e('About SRZ Refer Redirect', 'srz-refer-redirect'); ?></h1>
            
            <div class="about-container">
                <div class="about-section">
                    <h2><?php _e('Plugin Information', 'srz-refer-redirect'); ?></h2>
                    <table class="widefat">
                        <tbody>
                            <tr>
                                <th><?php _e('Version', 'srz-refer-redirect'); ?></th>
                                <td><?php echo esc_html(SRZ_REFER_REDIRECT_VERSION); ?></td>
                            </tr>
                            <tr>
                                <th><?php _e('Plugin Name', 'srz-refer-redirect'); ?></th>
                                <td><?php _e('SRZ Refer Redirect', 'srz-refer-redirect'); ?></td>
                            </tr>
                            <tr>
                                <th><?php _e('Description', 'srz-refer-redirect'); ?></th>
                                <td><?php _e('Advanced redirect plugin with referrer-based, domain replacement, URL parameter, and Facebook traffic redirects.', 'srz-refer-redirect'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="about-section">
                    <h2><?php _e('Features', 'srz-refer-redirect'); ?></h2>
                    <ul>
                        <li><?php _e('Facebook Traffic Redirect: Automatically redirect traffic from Facebook to a specified domain with or without preserving the full URL path.', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Domain Replacement: Replace one domain with another while preserving the URL path and query parameters.', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Specific URL Redirects: Redirect specific URLs to other URLs with exact matching.', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Referrer Contains Redirects: Redirect when the referrer URL contains specific text or keywords.', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('URL Parameter Redirects: Redirect based on URL parameters and their values.', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Priority-Based Processing: Redirects are processed in a specific order for optimal performance.', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Enable/Disable Toggle: Quickly enable or disable all redirect functionality.', 'srz-refer-redirect'); ?></li>
                    </ul>
                </div>
                
                <div class="about-section">
                    <h2><?php _e('How It Works', 'srz-refer-redirect'); ?></h2>
                    <p><?php _e('The plugin processes redirects in the following order (priority from highest to lowest):', 'srz-refer-redirect'); ?></p>
                    <ol>
                        <li><strong><?php _e('URL Parameter Redirects', 'srz-refer-redirect'); ?></strong> - Checked first for highest priority</li>
                        <li><strong><?php _e('Specific URL Redirects', 'srz-refer-redirect'); ?></strong> - Exact URL matching</li>
                        <li><strong><?php _e('Referrer Contains Redirects', 'srz-refer-redirect'); ?></strong> - Keyword matching in referrer</li>
                        <li><strong><?php _e('Facebook Traffic Redirect', 'srz-refer-redirect'); ?></strong> - Facebook-specific redirects</li>
                        <li><strong><?php _e('Domain Replacement Redirect', 'srz-refer-redirect'); ?></strong> - Domain-wide replacement</li>
                    </ol>
                    <p><?php _e('Once a redirect condition is met, the redirect is executed immediately and further checks are skipped.', 'srz-refer-redirect'); ?></p>
                </div>
                
                <div class="about-section">
                    <h2><?php _e('Developer Information', 'srz-refer-redirect'); ?></h2>
                    <div class="developer-avatar">
                        <img src="https://avatars.githubusercontent.com/u/39012004?v=4" alt="Md Sohag Islam" class="developer-image">
                    </div>
                    <table class="widefat">
                        <tbody>
                            <tr>
                                <th><?php _e('Author', 'srz-refer-redirect'); ?></th>
                                <td>Md Sohag Islam</td>
                            </tr>
                            <tr>
                                <th><?php _e('GitHub', 'srz-refer-redirect'); ?></th>
                                <td><a href="https://github.com/sohagsrz" target="_blank">@sohagsrz</a></td>
                            </tr>
                            <tr>
                                <th><?php _e('Website', 'srz-refer-redirect'); ?></th>
                                <td><a href="https://sohag.xyz" target="_blank">https://sohag.xyz</a></td>
                            </tr>
                            <tr>
                                <th><?php _e('Email', 'srz-refer-redirect'); ?></th>
                                <td><a href="mailto:mdsohagislam25@gmail.com">mdsohagislam25@gmail.com</a></td>
                            </tr>
                            <tr>
                                <th><?php _e('Social Handles', 'srz-refer-redirect'); ?></th>
                                <td>
                                    <strong>X (Twitter):</strong> <a href="https://twitter.com/sohagsrz" target="_blank">@sohagsrz</a><br>
                                    <strong>Facebook:</strong> <a href="https://facebook.com/sohagsrz" target="_blank">@sohagsrz</a><br>
                                    <strong>Instagram:</strong> <a href="https://instagram.com/sohagsrz" target="_blank">@sohagsrz</a>
                                </td>
                            </tr>
                            <tr>
                                <th><?php _e('License', 'srz-refer-redirect'); ?></th>
                                <td>GPL v2 or later</td>
                            </tr>
                            <tr>
                                <th><?php _e('WordPress Version', 'srz-refer-redirect'); ?></th>
                                <td><?php echo esc_html(get_bloginfo('version')); ?></td>
                            </tr>
                            <tr>
                                <th><?php _e('PHP Version', 'srz-refer-redirect'); ?></th>
                                <td><?php echo esc_html(PHP_VERSION); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="about-section">
                    <h2><?php _e('Technical Details', 'srz-refer-redirect'); ?></h2>
                    <h3><?php _e('Facebook Detection', 'srz-refer-redirect'); ?></h3>
                    <p><?php _e('The plugin detects Facebook traffic by checking the HTTP Referer header against the following domains:', 'srz-refer-redirect'); ?></p>
                    <ul>
                        <li>facebook.com</li>
                        <li>www.facebook.com</li>
                        <li>m.facebook.com</li>
                        <li>l.facebook.com</li>
                        <li>lm.facebook.com</li>
                        <li>facebook.net</li>
                        <li>fb.com</li>
                        <li>www.fb.com</li>
                        <li>web.facebook.com</li>
                    </ul>
                    
                    <h3><?php _e('Redirect Method', 'srz-refer-redirect'); ?></h3>
                    <p><?php _e('The plugin uses WordPress\'s wp_redirect() function with a 302 (temporary) redirect status code. This ensures compatibility with WordPress\'s redirect handling and allows for proper caching behavior.', 'srz-refer-redirect'); ?></p>
                    
                    <h3><?php _e('Exclusions', 'srz-refer-redirect'); ?></h3>
                    <p><?php _e('The following requests are automatically excluded from redirects:', 'srz-refer-redirect'); ?></p>
                    <ul>
                        <li><?php _e('Admin area requests', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('AJAX requests', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Cron jobs', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Requests where headers have already been sent', 'srz-refer-redirect'); ?></li>
                    </ul>
                </div>
                
                <div class="about-section">
                    <h2><?php _e('Usage Examples', 'srz-refer-redirect'); ?></h2>
                    
                    <h3><?php _e('Facebook Traffic Redirect', 'srz-refer-redirect'); ?></h3>
                    <p><?php _e('To redirect all Facebook traffic to a different domain:', 'srz-refer-redirect'); ?></p>
                    <ol>
                        <li><?php _e('Enable "Enable Redirects" in General Settings', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Enter the target domain in "Redirect Domain" (e.g., https://example.com)', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Check "Full Link Redirect" if you want to preserve the URL path', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Save settings', 'srz-refer-redirect'); ?></li>
                    </ol>
                    
                    <h3><?php _e('Specific URL Redirect', 'srz-refer-redirect'); ?></h3>
                    <p><?php _e('To redirect a specific page:', 'srz-refer-redirect'); ?></p>
                    <ol>
                        <li><?php _e('Go to "Specific URL Redirects" section', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Click "Add Redirect"', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Enter the source URL in "From URL"', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Enter the destination URL in "To URL"', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Ensure "Enabled" is checked', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Save settings', 'srz-refer-redirect'); ?></li>
                    </ol>
                    
                    <h3><?php _e('Referrer Contains Redirect', 'srz-refer-redirect'); ?></h3>
                    <p><?php _e('To redirect when referrer contains specific text:', 'srz-refer-redirect'); ?></p>
                    <ol>
                        <li><?php _e('Go to "Referrer Contains Redirects" section', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Click "Add Redirect"', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Enter text to match in "Referrer Contains" (e.g., "google.com")', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Enter the redirect destination in "Redirect To"', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Ensure "Enabled" is checked', 'srz-refer-redirect'); ?></li>
                        <li><?php _e('Save settings', 'srz-refer-redirect'); ?></li>
                    </ol>
                </div>
                
                <div class="about-section">
                    <h2><?php _e('Support & Development', 'srz-refer-redirect'); ?></h2>
                    <p><?php _e('For support, bug reports, or feature requests, please contact the developer:', 'srz-refer-redirect'); ?></p>
                    <ul>
                        <li><strong><?php _e('GitHub:', 'srz-refer-redirect'); ?></strong> <a href="https://github.com/sohagsrz" target="_blank">https://github.com/sohagsrz</a></li>
                        <li><strong><?php _e('Email:', 'srz-refer-redirect'); ?></strong> <a href="mailto:mdsohagislam25@gmail.com">mdsohagislam25@gmail.com</a></li>
                        <li><strong><?php _e('Website:', 'srz-refer-redirect'); ?></strong> <a href="https://sohag.xyz" target="_blank">https://sohag.xyz</a></li>
                    </ul>
                    <p><?php _e('This plugin is actively maintained and follows WordPress coding standards.', 'srz-refer-redirect'); ?></p>
                </div>
            </div>
        </div>
        <?php
    }
}

