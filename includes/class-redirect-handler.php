<?php
/**
 * Redirect Handler Class
 *
 * Handles all redirect logic based on referrer, URL parameters, and domain replacements.
 */

if (!defined('ABSPATH')) {
    exit;
}

class SRZ_Refer_Redirect_Handler {
    
    /**
     * Plugin options
     */
    private $options;
    
    /**
     * Constructor
     */
    public function __construct($options) {
        $this->options = $options;
    }
    
    /**
     * Process redirects
     */
    public function process() {
        // Don't redirect admin or AJAX requests
        if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
            return;
        }
        
        // Don't redirect if already redirected
        if (headers_sent()) {
            return;
        }
        
        // Check URL parameter redirects first (highest priority)
        if ($this->check_url_param_redirects()) {
            return;
        }
        
        // Check specific URL redirects
        if ($this->check_specific_url_redirects()) {
            return;
        }
        
        // Check referrer contains redirects
        if ($this->check_referrer_contains_redirects()) {
            return;
        }
        
        // Check Facebook/referrer redirects
        if ($this->check_facebook_redirect()) {
            return;
        }
        
        // Check domain replacement redirects
        if ($this->check_domain_replace_redirect()) {
            return;
        }
    }
    
    /**
     * Check Facebook redirect
     */
    private function check_facebook_redirect() {
        if (empty($this->options['facebook_redirect_domain'])) {
            return false;
        }
        
        // Check if we should ignore redirect when fbclid parameter is present
        if (!empty($this->options['facebook_ignore_fbclid']) && $this->options['facebook_ignore_fbclid'] === '1') {
            $fbclid = isset($_GET['fbclid']) ? sanitize_text_field(wp_unslash($_GET['fbclid'])) : '';
            if (!empty($fbclid)) {
                return false;
            }
        }
        
        $referrer = $this->get_referrer();
        
        if (!$this->is_facebook_referrer($referrer)) {
            return false;
        }
        
        $redirect_url = $this->build_facebook_redirect_url();
        
        if ($redirect_url) {
            $this->redirect($redirect_url);
            return true;
        }
        
        return false;
    }
    
    /**
     * Check if referrer is from Facebook
     */
    private function is_facebook_referrer($referrer) {
        if (empty($referrer)) {
            return false;
        }
        
        $facebook_domains = array(
            'facebook.com',
            'www.facebook.com',
            'm.facebook.com',
            'l.facebook.com',
            'lm.facebook.com',
            'facebook.net',
            'fb.com',
            'www.fb.com',
            'web.facebook.com',
        );
        
        $referrer_host = parse_url($referrer, PHP_URL_HOST);
        
        foreach ($facebook_domains as $domain) {
            if (strpos($referrer_host, $domain) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Build Facebook redirect URL
     */
    private function build_facebook_redirect_url() {
        $target_domain = rtrim($this->options['facebook_redirect_domain'], '/');
        
        if (empty($target_domain)) {
            return false;
        }
        
        // Full link redirect
        if (!empty($this->options['facebook_redirect_full_link']) && $this->options['facebook_redirect_full_link'] === '1') {
            $current_url = $this->get_current_url();
            $parsed_url = parse_url($current_url);
            $current_path = isset($parsed_url['path']) ? $parsed_url['path'] : '';
            $current_query = isset($parsed_url['query']) ? $parsed_url['query'] : '';
            $current_fragment = isset($parsed_url['fragment']) ? $parsed_url['fragment'] : '';
            
            $redirect_url = $target_domain . $current_path;
            
            if ($current_query) {
                $redirect_url .= '?' . $current_query;
            }
            
            if ($current_fragment) {
                $redirect_url .= '#' . $current_fragment;
            }
            
            return $redirect_url;
        } else {
            // Just domain redirect
            return $target_domain;
        }
    }
    
    /**
     * Check domain replacement redirect
     */
    private function check_domain_replace_redirect() {
        if (empty($this->options['domain_replace_enabled']) || $this->options['domain_replace_enabled'] !== '1') {
            return false;
        }
        
        if (empty($this->options['domain_replace_from']) || empty($this->options['domain_replace_to'])) {
            return false;
        }
        
        $current_url = $this->get_current_url();
        $current_host = parse_url($current_url, PHP_URL_HOST);
        
        $from_domain = parse_url($this->options['domain_replace_from'], PHP_URL_HOST);
        if (!$from_domain) {
            $from_domain = $this->options['domain_replace_from'];
        }
        
        if ($current_host === $from_domain || strpos($current_host, $from_domain) !== false) {
            $target_domain = rtrim($this->options['domain_replace_to'], '/');
            $parsed_url = parse_url($current_url);
            $current_path = isset($parsed_url['path']) ? $parsed_url['path'] : '';
            $current_query = isset($parsed_url['query']) ? $parsed_url['query'] : '';
            $current_fragment = isset($parsed_url['fragment']) ? $parsed_url['fragment'] : '';
            
            $redirect_url = $target_domain . $current_path;
            
            if ($current_query) {
                $redirect_url .= '?' . $current_query;
            }
            
            if ($current_fragment) {
                $redirect_url .= '#' . $current_fragment;
            }
            
            $this->redirect($redirect_url);
            return true;
        }
        
        return false;
    }
    
    /**
     * Check specific URL redirects
     */
    private function check_specific_url_redirects() {
        if (empty($this->options['specific_url_redirects']) || !is_array($this->options['specific_url_redirects'])) {
            return false;
        }
        
        $current_url = $this->get_current_url();
        $current_url_normalized = rtrim($current_url, '/');
        
        foreach ($this->options['specific_url_redirects'] as $redirect) {
            if (empty($redirect['enabled']) || $redirect['enabled'] !== '1') {
                continue;
            }
            
            $from_url_normalized = rtrim($redirect['from'], '/');
            
            // Exact match
            if ($current_url_normalized === $from_url_normalized) {
                $this->redirect($redirect['to']);
                return true;
            }
            
            // Path match (if from URL is a path)
            if (strpos($from_url_normalized, '/') === 0 || strpos($from_url_normalized, 'http') !== 0) {
                $current_path = parse_url($current_url, PHP_URL_PATH);
                if ($current_path === $from_url_normalized || $current_path === rtrim($from_url_normalized, '/')) {
                    $this->redirect($redirect['to']);
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Check referrer contains redirects
     */
    private function check_referrer_contains_redirects() {
        if (empty($this->options['referrer_contains_redirects']) || !is_array($this->options['referrer_contains_redirects'])) {
            return false;
        }
        
        $referrer = $this->get_referrer();
        
        if (empty($referrer)) {
            return false;
        }
        
        foreach ($this->options['referrer_contains_redirects'] as $redirect) {
            if (empty($redirect['enabled']) || $redirect['enabled'] !== '1') {
                continue;
            }
            
            if (stripos($referrer, $redirect['contains']) !== false) {
                $this->redirect($redirect['redirect_to']);
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Check URL parameter redirects
     */
    private function check_url_param_redirects() {
        if (empty($this->options['url_param_redirects']) || !is_array($this->options['url_param_redirects'])) {
            return false;
        }
        
        foreach ($this->options['url_param_redirects'] as $redirect) {
            if (empty($redirect['enabled']) || $redirect['enabled'] !== '1') {
                continue;
            }
            
            $param_value = isset($_GET[$redirect['param_name']]) ? sanitize_text_field(wp_unslash($_GET[$redirect['param_name']])) : '';
            
            if ($param_value === $redirect['param_value']) {
                $this->redirect($redirect['redirect_to']);
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Get current URL
     */
    private function get_current_url() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
        $host = isset($_SERVER['HTTP_HOST']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST'])) : '';
        $uri = isset($_SERVER['REQUEST_URI']) ? esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'])) : '';
        
        return $protocol . $host . $uri;
    }
    
    /**
     * Get referrer
     */
    private function get_referrer() {
        if (!isset($_SERVER['HTTP_REFERER'])) {
            return '';
        }
        
        return esc_url_raw(wp_unslash($_SERVER['HTTP_REFERER']));
    }
    
    /**
     * Perform redirect
     */
    private function redirect($url) {
        if (empty($url)) {
            return;
        }
        
        // Sanitize URL
        $url = esc_url_raw($url);
        
        // Ensure URL is valid
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return;
        }
        
        // Don't redirect to same URL
        if ($url === $this->get_current_url()) {
            return;
        }
        
        // Use wp_redirect for external domains (wp_safe_redirect only allows same domain)
        // URL is already sanitized with esc_url_raw above
        wp_redirect($url, 302);
        exit;
    }
}

