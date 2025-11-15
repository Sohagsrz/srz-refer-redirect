# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.2] - 2025-01-XX

### Added
- Facebook redirect ignore option when `fbclid` parameter is present
- New setting "Ignore When fbclid Present" in Facebook tab
- Allows tracking Facebook clicks separately while redirecting other Facebook traffic

## [1.0.1] - 2025-01-XX

### Fixed
- Resolved nonce verification issue causing "expired link" error when saving settings
- Removed duplicate nonce field in settings form
- Updated register_setting to use proper array format

## [1.0.0] - 2025-01-XX

### Added
- Initial release
- Facebook traffic redirect functionality
- Domain replacement redirect
- Specific URL redirects
- Referrer contains redirects
- URL parameter redirects
- Modern tabbed admin interface
- Visual status indicators (Active/Inactive badges)
- Full URL preservation (path, query parameters, hash fragments)
- Master enable/disable toggle
- Clear empty redirects functionality
- Empty state messages
- Comprehensive About/Developer page
- WordPress plugin directory ready structure
- Proper uninstall script
- Security enhancements (wp_safe_redirect, proper sanitization)

### Security
- All user inputs properly sanitized and validated
- Nonce verification for admin forms
- Capability checks for admin access
- Safe URL handling with esc_url_raw
- wp_safe_redirect for secure redirects

