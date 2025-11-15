<?php
/**
 * Admin Settings Class
 *
 * Handles the admin settings page rendering and form processing.
 */

if (!defined('ABSPATH')) {
    exit;
}

class SRZ_Refer_Redirect_Admin_Settings {
    
    /**
     * Render settings page
     */
    public function render() {
        $options = get_option('srz_refer_redirect_options', array());
        
        ?>
        <div class="wrap srz-refer-redirect-settings">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <form method="post" action="options.php" id="srz-refer-redirect-form">
                <?php 
                settings_fields('srz_refer_redirect_options');
                // settings_fields already includes nonce verification
                ?>
                
                <!-- Tab Navigation -->
                <div class="srz-tab-nav">
                    <a href="#general" class="srz-tab-link active" data-tab="general">
                        <span class="dashicons dashicons-admin-settings"></span> <?php _e('General', 'srz-refer-redirect'); ?>
                    </a>
                    <a href="#facebook" class="srz-tab-link" data-tab="facebook">
                        <span class="dashicons dashicons-facebook"></span> <?php _e('Facebook', 'srz-refer-redirect'); ?>
                    </a>
                    <a href="#domain" class="srz-tab-link" data-tab="domain">
                        <span class="dashicons dashicons-admin-site"></span> <?php _e('Domain Replace', 'srz-refer-redirect'); ?>
                    </a>
                    <a href="#specific-urls" class="srz-tab-link" data-tab="specific-urls">
                        <span class="dashicons dashicons-admin-links"></span> <?php _e('URL Redirects', 'srz-refer-redirect'); ?>
                    </a>
                    <a href="#referrer" class="srz-tab-link" data-tab="referrer">
                        <span class="dashicons dashicons-share"></span> <?php _e('Referrer', 'srz-refer-redirect'); ?>
                    </a>
                    <a href="#parameters" class="srz-tab-link" data-tab="parameters">
                        <span class="dashicons dashicons-admin-generic"></span> <?php _e('Parameters', 'srz-refer-redirect'); ?>
                    </a>
                </div>
                
                <div class="srz-settings-container">
                    <!-- General Settings Tab -->
                    <div id="general" class="srz-tab-content active">
                        <div class="srz-settings-section">
                            <h2>
                                <span class="dashicons dashicons-admin-settings"></span>
                                <?php _e('General Settings', 'srz-refer-redirect'); ?>
                            </h2>
                            <div class="srz-settings-card">
                                <table class="form-table">
                                    <tr>
                                        <th scope="row">
                                            <label for="enabled"><?php _e('Enable Redirects', 'srz-refer-redirect'); ?></label>
                                        </th>
                                        <td>
                                            <label class="srz-toggle-switch">
                                                <input type="checkbox" id="enabled" name="srz_refer_redirect_options[enabled]" value="1" <?php checked(isset($options['enabled']) && $options['enabled'] === '1'); ?>>
                                                <span class="srz-toggle-slider"></span>
                                            </label>
                                            <p class="description">
                                                <span class="dashicons dashicons-info"></span>
                                                <?php _e('Master switch to enable or disable all redirect functionality.', 'srz-refer-redirect'); ?>
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Facebook Redirect Settings Tab -->
                    <div id="facebook" class="srz-tab-content">
                        <div class="srz-settings-section">
                            <h2>
                                <span class="dashicons dashicons-facebook"></span>
                                <?php _e('Facebook Traffic Redirect', 'srz-refer-redirect'); ?>
                            </h2>
                            <div class="srz-settings-card">
                                <p class="srz-section-description">
                                    <?php _e('Automatically redirect all traffic coming from Facebook to a specified domain. This is useful for separating Facebook traffic from other sources.', 'srz-refer-redirect'); ?>
                                </p>
                                <table class="form-table">
                                    <tr>
                                        <th scope="row">
                                            <label for="facebook_redirect_domain"><?php _e('Redirect Domain', 'srz-refer-redirect'); ?></label>
                                        </th>
                                        <td>
                                            <input type="url" id="facebook_redirect_domain" name="srz_refer_redirect_options[facebook_redirect_domain]" value="<?php echo esc_attr(isset($options['facebook_redirect_domain']) ? $options['facebook_redirect_domain'] : ''); ?>" class="regular-text" placeholder="https://example.com">
                                            <p class="description">
                                                <span class="dashicons dashicons-info"></span>
                                                <?php _e('Domain to redirect Facebook traffic to. Leave empty to disable this feature.', 'srz-refer-redirect'); ?>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <label for="facebook_redirect_full_link"><?php _e('Full Link Redirect', 'srz-refer-redirect'); ?></label>
                                        </th>
                                        <td>
                                            <label class="srz-toggle-switch">
                                                <input type="checkbox" id="facebook_redirect_full_link" name="srz_refer_redirect_options[facebook_redirect_full_link]" value="1" <?php checked(isset($options['facebook_redirect_full_link']) && $options['facebook_redirect_full_link'] === '1'); ?>>
                                                <span class="srz-toggle-slider"></span>
                                            </label>
                                            <p class="description">
                                                <span class="dashicons dashicons-info"></span>
                                                <?php _e('If enabled, preserves the complete URL including path, query parameters, and hash (e.g., /page/about?param=value#section). If disabled, redirects to domain root only.', 'srz-refer-redirect'); ?>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <label for="facebook_ignore_fbclid"><?php _e('Ignore When fbclid Present', 'srz-refer-redirect'); ?></label>
                                        </th>
                                        <td>
                                            <label class="srz-toggle-switch">
                                                <input type="checkbox" id="facebook_ignore_fbclid" name="srz_refer_redirect_options[facebook_ignore_fbclid]" value="1" <?php checked(isset($options['facebook_ignore_fbclid']) && $options['facebook_ignore_fbclid'] === '1'); ?>>
                                                <span class="srz-toggle-slider"></span>
                                            </label>
                                            <p class="description">
                                                <span class="dashicons dashicons-info"></span>
                                                <?php _e('If enabled, the Facebook redirect will be ignored when the URL contains the fbclid parameter (Facebook Click ID). This is useful when you want to track Facebook clicks separately.', 'srz-refer-redirect'); ?>
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Domain Replace Settings Tab -->
                    <div id="domain" class="srz-tab-content">
                        <div class="srz-settings-section">
                            <h2>
                                <span class="dashicons dashicons-admin-site"></span>
                                <?php _e('Domain Replacement Redirect', 'srz-refer-redirect'); ?>
                            </h2>
                            <div class="srz-settings-card">
                                <p class="srz-section-description">
                                    <?php _e('Replace one domain with another while preserving URL paths and query parameters. Useful for domain migrations.', 'srz-refer-redirect'); ?>
                                </p>
                                <table class="form-table">
                                    <tr>
                                        <th scope="row">
                                            <label for="domain_replace_enabled"><?php _e('Enable Domain Replacement', 'srz-refer-redirect'); ?></label>
                                        </th>
                                        <td>
                                            <label class="srz-toggle-switch">
                                                <input type="checkbox" id="domain_replace_enabled" name="srz_refer_redirect_options[domain_replace_enabled]" value="1" <?php checked(isset($options['domain_replace_enabled']) && $options['domain_replace_enabled'] === '1'); ?>>
                                                <span class="srz-toggle-slider"></span>
                                            </label>
                                            <p class="description">
                                                <span class="dashicons dashicons-info"></span>
                                                <?php _e('Enable domain replacement redirects.', 'srz-refer-redirect'); ?>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <label for="domain_replace_from"><?php _e('From Domain', 'srz-refer-redirect'); ?></label>
                                        </th>
                                        <td>
                                            <input type="text" id="domain_replace_from" name="srz_refer_redirect_options[domain_replace_from]" value="<?php echo esc_attr(isset($options['domain_replace_from']) ? $options['domain_replace_from'] : ''); ?>" class="regular-text" placeholder="example.com">
                                            <p class="description">
                                                <span class="dashicons dashicons-info"></span>
                                                <?php _e('Domain to replace (e.g., example.com or oldsite.com).', 'srz-refer-redirect'); ?>
                                            </p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row">
                                            <label for="domain_replace_to"><?php _e('To Domain', 'srz-refer-redirect'); ?></label>
                                        </th>
                                        <td>
                                            <input type="url" id="domain_replace_to" name="srz_refer_redirect_options[domain_replace_to]" value="<?php echo esc_attr(isset($options['domain_replace_to']) ? $options['domain_replace_to'] : ''); ?>" class="regular-text" placeholder="https://newexample.com">
                                            <p class="description">
                                                <span class="dashicons dashicons-info"></span>
                                                <?php _e('Domain to redirect to (e.g., https://newexample.com).', 'srz-refer-redirect'); ?>
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Specific URL Redirects Tab -->
                    <div id="specific-urls" class="srz-tab-content">
                        <div class="srz-settings-section">
                            <h2>
                                <span class="dashicons dashicons-admin-links"></span>
                                <?php _e('Specific URL Redirects', 'srz-refer-redirect'); ?>
                            </h2>
                            <div class="srz-settings-card">
                                <p class="srz-section-description">
                                    <?php _e('Create custom redirects for specific URLs. Each redirect maps one URL to another with exact matching.', 'srz-refer-redirect'); ?>
                                </p>
                                <div class="srz-redirects-header">
                                    <button type="button" class="button button-primary" id="add-specific-url-redirect">
                                        <span class="dashicons dashicons-plus-alt"></span> <?php _e('Add New Redirect', 'srz-refer-redirect'); ?>
                                    </button>
                                    <button type="button" class="button" id="clear-empty-specific-urls">
                                        <span class="dashicons dashicons-trash"></span> <?php _e('Clear Empty', 'srz-refer-redirect'); ?>
                                    </button>
                                </div>
                                <div id="specific-url-redirects-container" class="srz-redirects-container">
                                    <?php
                                    $specific_redirects = isset($options['specific_url_redirects']) && is_array($options['specific_url_redirects']) ? $options['specific_url_redirects'] : array();
                                    if (empty($specific_redirects)) {
                                        $specific_redirects = array();
                                    }
                                    foreach ($specific_redirects as $index => $redirect) {
                                        $this->render_specific_url_redirect_row($index, $redirect);
                                    }
                                    ?>
                                </div>
                                <?php if (empty($specific_redirects)): ?>
                                <div class="srz-empty-state">
                                    <span class="dashicons dashicons-admin-links"></span>
                                    <p><?php _e('No redirects configured. Click "Add New Redirect" to create one.', 'srz-refer-redirect'); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Referrer Contains Redirects Tab -->
                    <div id="referrer" class="srz-tab-content">
                        <div class="srz-settings-section">
                            <h2>
                                <span class="dashicons dashicons-share"></span>
                                <?php _e('Referrer Contains Redirects', 'srz-refer-redirect'); ?>
                            </h2>
                            <div class="srz-settings-card">
                                <p class="srz-section-description">
                                    <?php _e('Redirect visitors when the referrer URL contains specific text or keywords. Useful for redirecting traffic from specific sources.', 'srz-refer-redirect'); ?>
                                </p>
                                <div class="srz-redirects-header">
                                    <button type="button" class="button button-primary" id="add-referrer-contains-redirect">
                                        <span class="dashicons dashicons-plus-alt"></span> <?php _e('Add New Redirect', 'srz-refer-redirect'); ?>
                                    </button>
                                    <button type="button" class="button" id="clear-empty-referrer-contains">
                                        <span class="dashicons dashicons-trash"></span> <?php _e('Clear Empty', 'srz-refer-redirect'); ?>
                                    </button>
                                </div>
                                <div id="referrer-contains-redirects-container" class="srz-redirects-container">
                                    <?php
                                    $referrer_redirects = isset($options['referrer_contains_redirects']) && is_array($options['referrer_contains_redirects']) ? $options['referrer_contains_redirects'] : array();
                                    if (empty($referrer_redirects)) {
                                        $referrer_redirects = array();
                                    }
                                    foreach ($referrer_redirects as $index => $redirect) {
                                        $this->render_referrer_contains_redirect_row($index, $redirect);
                                    }
                                    ?>
                                </div>
                                <?php if (empty($referrer_redirects)): ?>
                                <div class="srz-empty-state">
                                    <span class="dashicons dashicons-share"></span>
                                    <p><?php _e('No redirects configured. Click "Add New Redirect" to create one.', 'srz-refer-redirect'); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- URL Parameter Redirects Tab -->
                    <div id="parameters" class="srz-tab-content">
                        <div class="srz-settings-section">
                            <h2>
                                <span class="dashicons dashicons-admin-generic"></span>
                                <?php _e('URL Parameter Redirects', 'srz-refer-redirect'); ?>
                            </h2>
                            <div class="srz-settings-card">
                                <p class="srz-section-description">
                                    <?php _e('Redirect visitors based on URL parameters. For example, redirect when URL contains ?source=facebook or ?campaign=summer.', 'srz-refer-redirect'); ?>
                                </p>
                                <div class="srz-redirects-header">
                                    <button type="button" class="button button-primary" id="add-url-param-redirect">
                                        <span class="dashicons dashicons-plus-alt"></span> <?php _e('Add New Redirect', 'srz-refer-redirect'); ?>
                                    </button>
                                    <button type="button" class="button" id="clear-empty-url-params">
                                        <span class="dashicons dashicons-trash"></span> <?php _e('Clear Empty', 'srz-refer-redirect'); ?>
                                    </button>
                                </div>
                                <div id="url-param-redirects-container" class="srz-redirects-container">
                                    <?php
                                    $param_redirects = isset($options['url_param_redirects']) && is_array($options['url_param_redirects']) ? $options['url_param_redirects'] : array();
                                    if (empty($param_redirects)) {
                                        $param_redirects = array();
                                    }
                                    foreach ($param_redirects as $index => $redirect) {
                                        $this->render_url_param_redirect_row($index, $redirect);
                                    }
                                    ?>
                                </div>
                                <?php if (empty($param_redirects)): ?>
                                <div class="srz-empty-state">
                                    <span class="dashicons dashicons-admin-generic"></span>
                                    <p><?php _e('No redirects configured. Click "Add New Redirect" to create one.', 'srz-refer-redirect'); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="srz-form-footer">
                    <?php submit_button(__('Save All Settings', 'srz-refer-redirect'), 'primary large', 'srz_refer_redirect_submit', false); ?>
                    <span class="srz-save-indicator" id="srz-save-indicator"></span>
                </div>
            </form>
        </div>
        
        <script type="text/template" id="specific-url-redirect-template">
            <?php $this->render_specific_url_redirect_row('{{INDEX}}', array('from' => '', 'to' => '', 'enabled' => '1')); ?>
        </script>
        
        <script type="text/template" id="referrer-contains-redirect-template">
            <?php $this->render_referrer_contains_redirect_row('{{INDEX}}', array('contains' => '', 'redirect_to' => '', 'enabled' => '1')); ?>
        </script>
        
        <script type="text/template" id="url-param-redirect-template">
            <?php $this->render_url_param_redirect_row('{{INDEX}}', array('param_name' => '', 'param_value' => '', 'redirect_to' => '', 'enabled' => '1')); ?>
        </script>
        <?php
    }
    
    /**
     * Render specific URL redirect row
     */
    private function render_specific_url_redirect_row($index, $redirect) {
        $is_enabled = isset($redirect['enabled']) && $redirect['enabled'] === '1';
        ?>
        <div class="srz-redirect-row <?php echo $is_enabled ? 'enabled' : 'disabled'; ?>" data-index="<?php echo esc_attr($index); ?>">
            <div class="srz-redirect-row-header">
                <div class="srz-redirect-status">
                    <span class="srz-status-badge <?php echo $is_enabled ? 'active' : 'inactive'; ?>" data-active-text="<?php _e('Active', 'srz-refer-redirect'); ?>" data-inactive-text="<?php _e('Inactive', 'srz-refer-redirect'); ?>">
                        <?php echo $is_enabled ? __('Active', 'srz-refer-redirect') : __('Inactive', 'srz-refer-redirect'); ?>
                    </span>
                </div>
                <div class="srz-redirect-actions">
                    <label class="srz-toggle-switch srz-toggle-small">
                        <input type="checkbox" name="srz_refer_redirect_options[specific_url_redirects][<?php echo esc_attr($index); ?>][enabled]" value="1" <?php checked($is_enabled); ?> class="srz-enable-toggle">
                        <span class="srz-toggle-slider"></span>
                    </label>
                    <button type="button" class="button button-small srz-remove-redirect" title="<?php _e('Remove', 'srz-refer-redirect'); ?>">
                        <span class="dashicons dashicons-trash"></span>
                    </button>
                </div>
            </div>
            <div class="srz-redirect-row-content">
                <div class="srz-redirect-field">
                    <label>
                        <span class="srz-field-label"><?php _e('From URL', 'srz-refer-redirect'); ?></span>
                        <input type="url" name="srz_refer_redirect_options[specific_url_redirects][<?php echo esc_attr($index); ?>][from]" value="<?php echo esc_attr(isset($redirect['from']) ? $redirect['from'] : ''); ?>" class="regular-text" placeholder="https://example.com/page">
                    </label>
                </div>
                <div class="srz-redirect-arrow">
                    <span class="dashicons dashicons-arrow-right-alt"></span>
                </div>
                <div class="srz-redirect-field">
                    <label>
                        <span class="srz-field-label"><?php _e('To URL', 'srz-refer-redirect'); ?></span>
                        <input type="url" name="srz_refer_redirect_options[specific_url_redirects][<?php echo esc_attr($index); ?>][to]" value="<?php echo esc_attr(isset($redirect['to']) ? $redirect['to'] : ''); ?>" class="regular-text" placeholder="https://example.com/new-page">
                    </label>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Render referrer contains redirect row
     */
    private function render_referrer_contains_redirect_row($index, $redirect) {
        $is_enabled = isset($redirect['enabled']) && $redirect['enabled'] === '1';
        ?>
        <div class="srz-redirect-row <?php echo $is_enabled ? 'enabled' : 'disabled'; ?>" data-index="<?php echo esc_attr($index); ?>">
            <div class="srz-redirect-row-header">
                <div class="srz-redirect-status">
                    <span class="srz-status-badge <?php echo $is_enabled ? 'active' : 'inactive'; ?>" data-active-text="<?php _e('Active', 'srz-refer-redirect'); ?>" data-inactive-text="<?php _e('Inactive', 'srz-refer-redirect'); ?>">
                        <?php echo $is_enabled ? __('Active', 'srz-refer-redirect') : __('Inactive', 'srz-refer-redirect'); ?>
                    </span>
                </div>
                <div class="srz-redirect-actions">
                    <label class="srz-toggle-switch srz-toggle-small">
                        <input type="checkbox" name="srz_refer_redirect_options[referrer_contains_redirects][<?php echo esc_attr($index); ?>][enabled]" value="1" <?php checked($is_enabled); ?> class="srz-enable-toggle">
                        <span class="srz-toggle-slider"></span>
                    </label>
                    <button type="button" class="button button-small srz-remove-redirect" title="<?php _e('Remove', 'srz-refer-redirect'); ?>">
                        <span class="dashicons dashicons-trash"></span>
                    </button>
                </div>
            </div>
            <div class="srz-redirect-row-content">
                <div class="srz-redirect-field srz-redirect-field-full">
                    <label>
                        <span class="srz-field-label"><?php _e('Referrer Contains', 'srz-refer-redirect'); ?></span>
                        <input type="text" name="srz_refer_redirect_options[referrer_contains_redirects][<?php echo esc_attr($index); ?>][contains]" value="<?php echo esc_attr(isset($redirect['contains']) ? $redirect['contains'] : ''); ?>" class="regular-text" placeholder="facebook.com">
                        <span class="srz-field-hint"><?php _e('Text that must be present in the referrer URL', 'srz-refer-redirect'); ?></span>
                    </label>
                </div>
                <div class="srz-redirect-arrow">
                    <span class="dashicons dashicons-arrow-right-alt"></span>
                </div>
                <div class="srz-redirect-field srz-redirect-field-full">
                    <label>
                        <span class="srz-field-label"><?php _e('Redirect To', 'srz-refer-redirect'); ?></span>
                        <input type="url" name="srz_refer_redirect_options[referrer_contains_redirects][<?php echo esc_attr($index); ?>][redirect_to]" value="<?php echo esc_attr(isset($redirect['redirect_to']) ? $redirect['redirect_to'] : ''); ?>" class="regular-text" placeholder="https://example.com">
                    </label>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Render URL parameter redirect row
     */
    private function render_url_param_redirect_row($index, $redirect) {
        $is_enabled = isset($redirect['enabled']) && $redirect['enabled'] === '1';
        ?>
        <div class="srz-redirect-row <?php echo $is_enabled ? 'enabled' : 'disabled'; ?>" data-index="<?php echo esc_attr($index); ?>">
            <div class="srz-redirect-row-header">
                <div class="srz-redirect-status">
                    <span class="srz-status-badge <?php echo $is_enabled ? 'active' : 'inactive'; ?>" data-active-text="<?php _e('Active', 'srz-refer-redirect'); ?>" data-inactive-text="<?php _e('Inactive', 'srz-refer-redirect'); ?>">
                        <?php echo $is_enabled ? __('Active', 'srz-refer-redirect') : __('Inactive', 'srz-refer-redirect'); ?>
                    </span>
                </div>
                <div class="srz-redirect-actions">
                    <label class="srz-toggle-switch srz-toggle-small">
                        <input type="checkbox" name="srz_refer_redirect_options[url_param_redirects][<?php echo esc_attr($index); ?>][enabled]" value="1" <?php checked($is_enabled); ?> class="srz-enable-toggle">
                        <span class="srz-toggle-slider"></span>
                    </label>
                    <button type="button" class="button button-small srz-remove-redirect" title="<?php _e('Remove', 'srz-refer-redirect'); ?>">
                        <span class="dashicons dashicons-trash"></span>
                    </button>
                </div>
            </div>
            <div class="srz-redirect-row-content">
                <div class="srz-redirect-field">
                    <label>
                        <span class="srz-field-label"><?php _e('Parameter Name', 'srz-refer-redirect'); ?></span>
                        <input type="text" name="srz_refer_redirect_options[url_param_redirects][<?php echo esc_attr($index); ?>][param_name]" value="<?php echo esc_attr(isset($redirect['param_name']) ? $redirect['param_name'] : ''); ?>" class="regular-text" placeholder="source">
                    </label>
                </div>
                <div class="srz-redirect-field">
                    <label>
                        <span class="srz-field-label"><?php _e('Parameter Value', 'srz-refer-redirect'); ?></span>
                        <input type="text" name="srz_refer_redirect_options[url_param_redirects][<?php echo esc_attr($index); ?>][param_value]" value="<?php echo esc_attr(isset($redirect['param_value']) ? $redirect['param_value'] : ''); ?>" class="regular-text" placeholder="facebook">
                    </label>
                </div>
                <div class="srz-redirect-arrow">
                    <span class="dashicons dashicons-arrow-right-alt"></span>
                </div>
                <div class="srz-redirect-field">
                    <label>
                        <span class="srz-field-label"><?php _e('Redirect To', 'srz-refer-redirect'); ?></span>
                        <input type="url" name="srz_refer_redirect_options[url_param_redirects][<?php echo esc_attr($index); ?>][redirect_to]" value="<?php echo esc_attr(isset($redirect['redirect_to']) ? $redirect['redirect_to'] : ''); ?>" class="regular-text" placeholder="https://example.com">
                    </label>
                </div>
            </div>
        </div>
        <?php
    }
}

