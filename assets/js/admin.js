(function($) {
    'use strict';
    
    $(document).ready(function() {
        // Tab Navigation
        $('.srz-tab-link').on('click', function(e) {
            e.preventDefault();
            var tab = $(this).data('tab');
            
            // Update tab links
            $('.srz-tab-link').removeClass('active');
            $(this).addClass('active');
            
            // Update tab content
            $('.srz-tab-content').removeClass('active');
            $('#' + tab).addClass('active');
            
            // Store active tab in URL hash
            if (history.pushState) {
                history.pushState(null, null, '#' + tab);
            }
        });
        
        // Handle browser back/forward buttons
        if (window.location.hash) {
            var hash = window.location.hash.substring(1);
            $('.srz-tab-link[data-tab="' + hash + '"]').click();
        }
        
        // Update status badge when toggle changes
        $(document).on('change', '.srz-enable-toggle', function() {
            var $row = $(this).closest('.srz-redirect-row');
            var $badge = $row.find('.srz-status-badge');
            var isEnabled = $(this).is(':checked');
            var activeText = $badge.data('active-text') || 'Active';
            var inactiveText = $badge.data('inactive-text') || 'Inactive';
            
            if (isEnabled) {
                $row.removeClass('disabled').addClass('enabled');
                $badge.removeClass('inactive').addClass('active').text(activeText);
            } else {
                $row.removeClass('enabled').addClass('disabled');
                $badge.removeClass('active').addClass('inactive').text(inactiveText);
            }
        });
        
        // Get the maximum index from existing rows, or start at 0
        var getMaxIndex = function(container) {
            var maxIndex = -1;
            $(container + ' .srz-redirect-row').each(function() {
                var index = parseInt($(this).attr('data-index')) || 0;
                if (index > maxIndex) {
                    maxIndex = index;
                }
            });
            return maxIndex + 1;
        };
        
        var specificUrlIndex = getMaxIndex('#specific-url-redirects-container');
        var referrerContainsIndex = getMaxIndex('#referrer-contains-redirects-container');
        var urlParamIndex = getMaxIndex('#url-param-redirects-container');
        
        // Add specific URL redirect
        $('#add-specific-url-redirect').on('click', function() {
            var newRow = createSpecificUrlRedirectRow(specificUrlIndex);
            $('#specific-url-redirects-container').append(newRow);
            $('.srz-empty-state').hide();
            specificUrlIndex++;
        });
        
        // Add referrer contains redirect
        $('#add-referrer-contains-redirect').on('click', function() {
            var newRow = createReferrerContainsRedirectRow(referrerContainsIndex);
            $('#referrer-contains-redirects-container').append(newRow);
            $('.srz-empty-state').hide();
            referrerContainsIndex++;
        });
        
        // Add URL param redirect
        $('#add-url-param-redirect').on('click', function() {
            var newRow = createUrlParamRedirectRow(urlParamIndex);
            $('#url-param-redirects-container').append(newRow);
            $('.srz-empty-state').hide();
            urlParamIndex++;
        });
        
        // Helper functions to create rows
        function createSpecificUrlRedirectRow(index) {
            return '<div class="srz-redirect-row enabled" data-index="' + index + '">' +
                '<div class="srz-redirect-row-header">' +
                '<div class="srz-redirect-status">' +
                '<span class="srz-status-badge active" data-active-text="Active" data-inactive-text="Inactive">Active</span>' +
                '</div>' +
                '<div class="srz-redirect-actions">' +
                '<label class="srz-toggle-switch srz-toggle-small">' +
                '<input type="checkbox" name="srz_refer_redirect_options[specific_url_redirects][' + index + '][enabled]" value="1" checked class="srz-enable-toggle">' +
                '<span class="srz-toggle-slider"></span>' +
                '</label>' +
                '<button type="button" class="button button-small srz-remove-redirect" title="Remove">' +
                '<span class="dashicons dashicons-trash"></span>' +
                '</button>' +
                '</div>' +
                '</div>' +
                '<div class="srz-redirect-row-content">' +
                '<div class="srz-redirect-field">' +
                '<label><span class="srz-field-label">From URL</span>' +
                '<input type="url" name="srz_refer_redirect_options[specific_url_redirects][' + index + '][from]" value="" class="regular-text" placeholder="https://example.com/page"></label>' +
                '</div>' +
                '<div class="srz-redirect-arrow"><span class="dashicons dashicons-arrow-right-alt"></span></div>' +
                '<div class="srz-redirect-field">' +
                '<label><span class="srz-field-label">To URL</span>' +
                '<input type="url" name="srz_refer_redirect_options[specific_url_redirects][' + index + '][to]" value="" class="regular-text" placeholder="https://example.com/new-page"></label>' +
                '</div>' +
                '</div>' +
                '</div>';
        }
        
        function createReferrerContainsRedirectRow(index) {
            return '<div class="srz-redirect-row enabled" data-index="' + index + '">' +
                '<div class="srz-redirect-row-header">' +
                '<div class="srz-redirect-status">' +
                '<span class="srz-status-badge active" data-active-text="Active" data-inactive-text="Inactive">Active</span>' +
                '</div>' +
                '<div class="srz-redirect-actions">' +
                '<label class="srz-toggle-switch srz-toggle-small">' +
                '<input type="checkbox" name="srz_refer_redirect_options[referrer_contains_redirects][' + index + '][enabled]" value="1" checked class="srz-enable-toggle">' +
                '<span class="srz-toggle-slider"></span>' +
                '</label>' +
                '<button type="button" class="button button-small srz-remove-redirect" title="Remove">' +
                '<span class="dashicons dashicons-trash"></span>' +
                '</button>' +
                '</div>' +
                '</div>' +
                '<div class="srz-redirect-row-content">' +
                '<div class="srz-redirect-field srz-redirect-field-full">' +
                '<label><span class="srz-field-label">Referrer Contains</span>' +
                '<input type="text" name="srz_refer_redirect_options[referrer_contains_redirects][' + index + '][contains]" value="" class="regular-text" placeholder="facebook.com">' +
                '<span class="srz-field-hint">Text that must be present in the referrer URL</span></label>' +
                '</div>' +
                '<div class="srz-redirect-arrow"><span class="dashicons dashicons-arrow-right-alt"></span></div>' +
                '<div class="srz-redirect-field srz-redirect-field-full">' +
                '<label><span class="srz-field-label">Redirect To</span>' +
                '<input type="url" name="srz_refer_redirect_options[referrer_contains_redirects][' + index + '][redirect_to]" value="" class="regular-text" placeholder="https://example.com"></label>' +
                '</div>' +
                '</div>' +
                '</div>';
        }
        
        function createUrlParamRedirectRow(index) {
            return '<div class="srz-redirect-row enabled" data-index="' + index + '">' +
                '<div class="srz-redirect-row-header">' +
                '<div class="srz-redirect-status">' +
                '<span class="srz-status-badge active" data-active-text="Active" data-inactive-text="Inactive">Active</span>' +
                '</div>' +
                '<div class="srz-redirect-actions">' +
                '<label class="srz-toggle-switch srz-toggle-small">' +
                '<input type="checkbox" name="srz_refer_redirect_options[url_param_redirects][' + index + '][enabled]" value="1" checked class="srz-enable-toggle">' +
                '<span class="srz-toggle-slider"></span>' +
                '</label>' +
                '<button type="button" class="button button-small srz-remove-redirect" title="Remove">' +
                '<span class="dashicons dashicons-trash"></span>' +
                '</button>' +
                '</div>' +
                '</div>' +
                '<div class="srz-redirect-row-content">' +
                '<div class="srz-redirect-field">' +
                '<label><span class="srz-field-label">Parameter Name</span>' +
                '<input type="text" name="srz_refer_redirect_options[url_param_redirects][' + index + '][param_name]" value="" class="regular-text" placeholder="source"></label>' +
                '</div>' +
                '<div class="srz-redirect-field">' +
                '<label><span class="srz-field-label">Parameter Value</span>' +
                '<input type="text" name="srz_refer_redirect_options[url_param_redirects][' + index + '][param_value]" value="" class="regular-text" placeholder="facebook"></label>' +
                '</div>' +
                '<div class="srz-redirect-arrow"><span class="dashicons dashicons-arrow-right-alt"></span></div>' +
                '<div class="srz-redirect-field">' +
                '<label><span class="srz-field-label">Redirect To</span>' +
                '<input type="url" name="srz_refer_redirect_options[url_param_redirects][' + index + '][redirect_to]" value="" class="regular-text" placeholder="https://example.com"></label>' +
                '</div>' +
                '</div>' +
                '</div>';
        }
        
        // Remove redirect row
        $(document).on('click', '.srz-remove-redirect', function() {
            if (confirm('Are you sure you want to remove this redirect?')) {
                var $container = $(this).closest('.srz-redirects-container');
                $(this).closest('.srz-redirect-row').fadeOut(300, function() {
                    $(this).remove();
                    // Show empty state if no redirects left
                    if ($container.find('.srz-redirect-row').length === 0) {
                        $container.siblings('.srz-empty-state').show();
                    }
                });
            }
        });
        
        // Clear empty redirects
        $('#clear-empty-specific-urls').on('click', function() {
            var $container = $('#specific-url-redirects-container');
            var removed = 0;
            $container.find('.srz-redirect-row').each(function() {
                var $row = $(this);
                var fromUrl = $row.find('input[name*="[from]"]').val();
                var toUrl = $row.find('input[name*="[to]"]').val();
                if (!fromUrl && !toUrl) {
                    $row.remove();
                    removed++;
                }
            });
            if (removed > 0) {
                alert(removed + ' empty redirect(s) removed.');
            } else {
                alert('No empty redirects found.');
            }
        });
        
        $('#clear-empty-referrer-contains').on('click', function() {
            var $container = $('#referrer-contains-redirects-container');
            var removed = 0;
            $container.find('.srz-redirect-row').each(function() {
                var $row = $(this);
                var contains = $row.find('input[name*="[contains]"]').val();
                var redirectTo = $row.find('input[name*="[redirect_to]"]').val();
                if (!contains && !redirectTo) {
                    $row.remove();
                    removed++;
                }
            });
            if (removed > 0) {
                alert(removed + ' empty redirect(s) removed.');
            } else {
                alert('No empty redirects found.');
            }
        });
        
        $('#clear-empty-url-params').on('click', function() {
            var $container = $('#url-param-redirects-container');
            var removed = 0;
            $container.find('.srz-redirect-row').each(function() {
                var $row = $(this);
                var paramName = $row.find('input[name*="[param_name]"]').val();
                var paramValue = $row.find('input[name*="[param_value]"]').val();
                var redirectTo = $row.find('input[name*="[redirect_to]"]').val();
                if (!paramName && !paramValue && !redirectTo) {
                    $row.remove();
                    removed++;
                }
            });
            if (removed > 0) {
                alert(removed + ' empty redirect(s) removed.');
            } else {
                alert('No empty redirects found.');
            }
        });
        
        // Validate URLs before form submission
        $('#srz-refer-redirect-form').on('submit', function() {
            var hasErrors = false;
            var errorMessages = [];
            
            // Validate Facebook redirect domain if enabled
            var facebookDomain = $('#facebook_redirect_domain').val();
            if (facebookDomain && !isValidUrl(facebookDomain)) {
                errorMessages.push('Please enter a valid URL for Facebook Redirect Domain.');
                hasErrors = true;
            }
            
            // Validate domain replace URLs
            if ($('#domain_replace_enabled').is(':checked')) {
                var domainReplaceTo = $('#domain_replace_to').val();
                if (domainReplaceTo && !isValidUrl(domainReplaceTo)) {
                    errorMessages.push('Please enter a valid URL for Domain Replace To.');
                    hasErrors = true;
                }
            }
            
            // Validate specific URL redirects
            $('#specific-url-redirects-container .srz-redirect-row').each(function() {
                var $row = $(this);
                var fromUrl = $row.find('input[name*="[from]"]').val();
                var toUrl = $row.find('input[name*="[to]"]').val();
                var isEnabled = $row.find('.srz-enable-toggle').is(':checked');
                
                if (isEnabled) {
                    if (!fromUrl && !toUrl) {
                        // Empty row, skip
                        return true;
                    }
                    if (fromUrl && !isValidUrl(fromUrl) && !isValidPath(fromUrl)) {
                        errorMessages.push('Please enter a valid URL or path for "From URL" in Specific URL Redirects.');
                        hasErrors = true;
                        $row.css('border-color', '#dc3232');
                        return false;
                    }
                    if (toUrl && !isValidUrl(toUrl)) {
                        errorMessages.push('Please enter a valid URL for "To URL" in Specific URL Redirects.');
                        hasErrors = true;
                        $row.css('border-color', '#dc3232');
                        return false;
                    }
                }
            });
            
            if (hasErrors) {
                alert('Please fix the following errors:\n\n' + errorMessages.join('\n'));
                return false;
            }
            
            // Show save indicator
            $('#srz-save-indicator').text('Saving...').addClass('show');
        });
        
        // Helper function to validate URL
        function isValidUrl(url) {
            if (!url) return true; // Empty is OK
            var pattern = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/;
            return pattern.test(url) || url.startsWith('http://') || url.startsWith('https://');
        }
        
        // Helper function to validate path
        function isValidPath(path) {
            if (!path) return true; // Empty is OK
            return path.startsWith('/');
        }
    });
})(jQuery);
