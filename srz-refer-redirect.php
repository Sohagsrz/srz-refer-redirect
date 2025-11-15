<?php
/**
 * Plugin Name: SRZ Refer Redirect
 * Plugin URI: https://github.com/sohagsrz/srz-refer-redirect
 * Description: Advanced redirect plugin with referrer-based, domain replacement, URL parameter, and Facebook traffic redirects.
 * Version: 1.0.2
 * Author: Md Sohag Islam
 * Author URI: https://github.com/sohagsrz
 * Requires at least: 5.0
 * Tested up to: 6.6
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: srz-refer-redirect
 * Domain Path: /languages
 * Network: false
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('SRZ_REFER_REDIRECT_VERSION', '1.0.2');
define('SRZ_REFER_REDIRECT_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SRZ_REFER_REDIRECT_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SRZ_REFER_REDIRECT_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main plugin class
 */
class SRZ_Refer_Redirect {
    
    /**
     * Single instance of the class
     */
    private static $instance = null;
    
    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init();
    }
    
    /**
     * Initialize plugin
     */
    private function init() {
        // Load plugin files
        $this->load_dependencies();
        
        // Register activation/deactivation hooks
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
        
        // Initialize hooks
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('template_redirect', array($this, 'handle_redirects'), 1);
        
        // Enqueue admin assets
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }
    
    /**
     * Load dependencies
     */
    private function load_dependencies() {
        require_once SRZ_REFER_REDIRECT_PLUGIN_DIR . 'includes/class-redirect-handler.php';
        require_once SRZ_REFER_REDIRECT_PLUGIN_DIR . 'includes/class-admin-settings.php';
        require_once SRZ_REFER_REDIRECT_PLUGIN_DIR . 'includes/class-about-page.php';
    }
    
    /**
     * Activate plugin
     */
    public function activate() {
        // Set default options
        $default_options = array(
            'enabled' => '1',
            'facebook_redirect_domain' => '',
            'facebook_redirect_full_link' => '0',
            'facebook_ignore_fbclid' => '0',
            'domain_replace_enabled' => '0',
            'domain_replace_from' => '',
            'domain_replace_to' => '',
            'specific_url_redirects' => array(),
            'referrer_contains_redirects' => array(),
            'url_param_redirects' => array(),
        );
        
        add_option('srz_refer_redirect_options', $default_options);
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Deactivate plugin
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain('srz-refer-redirect', false, dirname(SRZ_REFER_REDIRECT_PLUGIN_BASENAME) . '/languages');
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('SRZ Refer Redirect', 'srz-refer-redirect'),
            __('SRZ Refer Redirect', 'srz-refer-redirect'),
            'manage_options',
            'srz-refer-redirect',
            array($this, 'render_settings_page'),
            'dashicons-redo',
            30
        );
        
        add_submenu_page(
            'srz-refer-redirect',
            __('Settings', 'srz-refer-redirect'),
            __('Settings', 'srz-refer-redirect'),
            'manage_options',
            'srz-refer-redirect',
            array($this, 'render_settings_page')
        );
        
        add_submenu_page(
            'srz-refer-redirect',
            __('About', 'srz-refer-redirect'),
            __('About', 'srz-refer-redirect'),
            'manage_options',
            'srz-refer-redirect-about',
            array($this, 'render_about_page')
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting(
            'srz_refer_redirect_options',
            'srz_refer_redirect_options',
            array(
                'sanitize_callback' => array($this, 'sanitize_settings'),
                'default' => array(),
            )
        );
    }
    
    /**
     * Sanitize settings
     */
    public function sanitize_settings($input) {
        $sanitized = array();
        
        $sanitized['enabled'] = isset($input['enabled']) ? '1' : '0';
        $sanitized['facebook_redirect_domain'] = isset($input['facebook_redirect_domain']) ? esc_url_raw($input['facebook_redirect_domain']) : '';
        $sanitized['facebook_redirect_full_link'] = isset($input['facebook_redirect_full_link']) ? '1' : '0';
        $sanitized['facebook_ignore_fbclid'] = isset($input['facebook_ignore_fbclid']) ? '1' : '0';
        $sanitized['domain_replace_enabled'] = isset($input['domain_replace_enabled']) ? '1' : '0';
        $sanitized['domain_replace_from'] = isset($input['domain_replace_from']) ? sanitize_text_field($input['domain_replace_from']) : '';
        $sanitized['domain_replace_to'] = isset($input['domain_replace_to']) ? esc_url_raw($input['domain_replace_to']) : '';
        
        // Sanitize specific URL redirects
        if (isset($input['specific_url_redirects']) && is_array($input['specific_url_redirects'])) {
            $sanitized['specific_url_redirects'] = array();
            foreach ($input['specific_url_redirects'] as $redirect) {
                if (!empty($redirect['from']) && !empty($redirect['to'])) {
                    $sanitized['specific_url_redirects'][] = array(
                        'from' => esc_url_raw($redirect['from']),
                        'to' => esc_url_raw($redirect['to']),
                        'enabled' => isset($redirect['enabled']) ? '1' : '0',
                    );
                }
            }
        } else {
            $sanitized['specific_url_redirects'] = array();
        }
        
        // Sanitize referrer contains redirects
        if (isset($input['referrer_contains_redirects']) && is_array($input['referrer_contains_redirects'])) {
            $sanitized['referrer_contains_redirects'] = array();
            foreach ($input['referrer_contains_redirects'] as $redirect) {
                if (!empty($redirect['contains']) && !empty($redirect['redirect_to'])) {
                    $sanitized['referrer_contains_redirects'][] = array(
                        'contains' => sanitize_text_field($redirect['contains']),
                        'redirect_to' => esc_url_raw($redirect['redirect_to']),
                        'enabled' => isset($redirect['enabled']) ? '1' : '0',
                    );
                }
            }
        } else {
            $sanitized['referrer_contains_redirects'] = array();
        }
        
        // Sanitize URL param redirects
        if (isset($input['url_param_redirects']) && is_array($input['url_param_redirects'])) {
            $sanitized['url_param_redirects'] = array();
            foreach ($input['url_param_redirects'] as $redirect) {
                if (!empty($redirect['param_name']) && !empty($redirect['param_value']) && !empty($redirect['redirect_to'])) {
                    $sanitized['url_param_redirects'][] = array(
                        'param_name' => sanitize_text_field($redirect['param_name']),
                        'param_value' => sanitize_text_field($redirect['param_value']),
                        'redirect_to' => esc_url_raw($redirect['redirect_to']),
                        'enabled' => isset($redirect['enabled']) ? '1' : '0',
                    );
                }
            }
        } else {
            $sanitized['url_param_redirects'] = array();
        }
        
        return $sanitized;
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        $admin_settings = new SRZ_Refer_Redirect_Admin_Settings();
        $admin_settings->render();
    }
    
    /**
     * Render about page
     */
    public function render_about_page() {
        $about_page = new SRZ_Refer_Redirect_About_Page();
        $about_page->render();
    }
    
    /**
     * Handle redirects
     */
    public function handle_redirects() {
        $options = get_option('srz_refer_redirect_options', array());
        
        if (empty($options['enabled']) || $options['enabled'] !== '1') {
            return;
        }
        
        $redirect_handler = new SRZ_Refer_Redirect_Handler($options);
        $redirect_handler->process();
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'srz-refer-redirect') === false) {
            return;
        }
        
        wp_enqueue_style(
            'srz-refer-redirect-admin',
            SRZ_REFER_REDIRECT_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            SRZ_REFER_REDIRECT_VERSION
        );
        
        wp_enqueue_script(
            'srz-refer-redirect-admin',
            SRZ_REFER_REDIRECT_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            SRZ_REFER_REDIRECT_VERSION,
            true
        );
    }
}

// Initialize the plugin
SRZ_Refer_Redirect::get_instance();

