/* Nelium Multilingual Admin JavaScript */

jQuery(document).ready(function($) {
    
    // Flush cache button
    $('#nelium-flush-cache').on('click', function() {
        var button = $(this);
        button.prop('disabled', true).text('Flushing...');
        
        $.ajax({
            url: nelium_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'nelium_flush_cache',
                nonce: nelium_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    alert('Translation cache flushed successfully!');
                } else {
                    alert('Error flushing cache: ' + response.data);
                }
            },
            error: function() {
                alert('Error flushing cache. Please try again.');
            },
            complete: function() {
                button.prop('disabled', false).text('Flush Translation Cache');
            }
        });
    });
    
    // Test API connection - Enhanced for dashboard quick actions
    $('#nelium-test-api, .nelium-test-api, #nelium-quick-test-api').on('click', function(e) {
        e.preventDefault();
        
        var $button = $(this);
        var $result = $('#nelium-api-result');
        var originalText = $button.find('span').last().text() || $button.text();
        var isQuickAction = $button.attr('id') === 'nelium-quick-test-api';
        
        // Check if API key is configured from settings or current form
        var apiKey = $('#microsoft_key').val() || nelium_admin.api_key || '';
        if (!apiKey || apiKey.trim() === '') {
            var errorMsg = nelium_admin.strings?.no_api_key || 'Please configure your Microsoft Translator API key first.';
            if ($result.length) {
                $result.html('<div class="notice notice-error"><p>' + errorMsg + '</p></div>');
            } else {
                alert(errorMsg);
            }
            return;
        }
        
        // Update button state
        $button.prop('disabled', true);
        if (isQuickAction) {
            $button.find('span').last().text('Testing...');
        } else if ($button.find('span').length > 1) {
            $button.find('span').last().text(nelium_admin.strings?.testing || 'Testing...');
        } else {
            $button.text(nelium_admin.strings?.testing || 'Testing...');
        }
        
        // Show loading state for quick actions
        if (isQuickAction) {
            $button.addClass('nelium-loading');
        }
        
        // Make AJAX request
        $.ajax({
            url: nelium_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'nelium_test_api',
                nonce: nelium_admin.nonce,
                api_key: apiKey
            },
            timeout: 15000, // 15 second timeout
            success: function(response) {
                console.log('API Test Response:', response);
                
                if (response.success) {
                    var message = '<div class="notice notice-success"><p>' + (response.data.message || 'API connection successful!') + '</p></div>';
                    if ($result.length) {
                        $result.html(message);
                    } else {
                        alert(response.data.message || 'API connection successful!');
                    }
                    
                    // Show success feedback for quick actions
                    if (isQuickAction) {
                        $button.removeClass('nelium-loading').addClass('nelium-success');
                        setTimeout(function() {
                            $button.removeClass('nelium-success');
                        }, 2000);
                    }
                } else {
                    var errorMessage = response.data?.message || 'API connection failed';
                    var message = '<div class="notice notice-error"><p>' + errorMessage + '</p></div>';
                    if ($result.length) {
                        $result.html(message);
                    } else {
                        alert('Error: ' + errorMessage);
                    }
                    
                    // Show error feedback for quick actions
                    if (isQuickAction) {
                        $button.removeClass('nelium-loading').addClass('nelium-error');
                        setTimeout(function() {
                            $button.removeClass('nelium-error');
                        }, 2000);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('API Test Error:', xhr, status, error);
                
                var errorMsg = 'Connection failed';
                if (status === 'timeout') {
                    errorMsg = 'Request timed out. Please check your API key and try again.';
                } else if (xhr.status === 401) {
                    errorMsg = 'Invalid API key. Please check your Microsoft Translator credentials.';
                } else if (xhr.status === 403) {
                    errorMsg = 'Access denied. Please verify your API key permissions.';
                }
                
                var message = '<div class="notice notice-error"><p>' + errorMsg + '</p></div>';
                if ($result.length) {
                    $result.html(message);
                } else {
                    alert(errorMsg);
                }
                
                // Show error feedback for quick actions
                if (isQuickAction) {
                    $button.removeClass('nelium-loading').addClass('nelium-error');
                    setTimeout(function() {
                        $button.removeClass('nelium-error');
                    }, 2000);
                }
            },
            complete: function() {
                // Restore button state
                $button.prop('disabled', false);
                if (isQuickAction) {
                    $button.find('span').last().text('Test API');
                    $button.removeClass('nelium-loading');
                } else if ($button.find('span').length > 1) {
                    $button.find('span').last().text(originalText);
                } else {
                    $button.text(originalText);
                }
            }
        });
    });
    
    // Language selection handling
    $('.nelium-language-item input[type="checkbox"], .nelium-language-checkbox').on('change', function() {
        var languageItem = $(this).closest('.nelium-language-item, .nelium-language-card');
        var hreflangInput = languageItem.find('input[type="text"], .nelium-hreflang-input');
        
        if ($(this).is(':checked')) {
            hreflangInput.prop('disabled', false);
            languageItem.addClass('active');
        } else {
            hreflangInput.prop('disabled', true);
            languageItem.removeClass('active');
        }
    });
    
    // Enhanced cache flush with better feedback
    $('#nelium-quick-cache-flush').on('click', function() {
        var $button = $(this);
        var originalText = $button.find('span').last().text();
        
        $button.prop('disabled', true)
               .addClass('nelium-loading')
               .find('span').last().text('Clearing...');
        
        $.ajax({
            url: nelium_admin.ajax_url,
            type: 'POST',
            data: {
                action: 'nelium_flush_cache',
                nonce: nelium_admin.nonce
            },
            success: function(response) {
                if (response.success) {
                    $button.removeClass('nelium-loading').addClass('nelium-success');
                    $button.find('span').last().text('Cleared!');
                    
                    setTimeout(function() {
                        $button.removeClass('nelium-success')
                               .find('span').last().text(originalText);
                    }, 2000);
                } else {
                    $button.removeClass('nelium-loading').addClass('nelium-error');
                    $button.find('span').last().text('Failed');
                    
                    setTimeout(function() {
                        $button.removeClass('nelium-error')
                               .find('span').last().text(originalText);
                    }, 2000);
                }
            },
            error: function() {
                $button.removeClass('nelium-loading').addClass('nelium-error');
                $button.find('span').last().text('Error');
                
                setTimeout(function() {
                    $button.removeClass('nelium-error')
                           .find('span').last().text(originalText);
                }, 2000);
            },
            complete: function() {
                $button.prop('disabled', false);
            }
        });
    });
    
    // Initialize dashboard on page load
    if ($('.nelium-dashboard').length) {
        // Add smooth animations to stat cards
        $('.nelium-stat-card').each(function(index) {
            $(this).css({
                'opacity': '0',
                'transform': 'translateY(20px)'
            }).delay(index * 100).animate({
                'opacity': '1'
            }, 500).css('transform', 'translateY(0)');
        });
        
        // Animate progress bars
        setTimeout(function() {
            $('.nelium-progress-fill').each(function() {
                var width = $(this).css('width');
                $(this).css('width', '0').animate({'width': width}, 1000);
            });
        }, 500);
    }
    
    // Initialize language items
    $('.nelium-language-item input[type="checkbox"]:checked').each(function() {
        $(this).closest('.nelium-language-item').addClass('active');
    });
    
    $('.nelium-language-item input[type="checkbox"]:not(:checked)').each(function() {
        $(this).closest('.nelium-language-item').find('input[type="text"]').prop('disabled', true);
    });
    
    // Form validation
    $('form').on('submit', function() {
        var apiKey = $('input[name="nelium_options[microsoft_key]"]').val();
        var hasActiveLanguages = $('.nelium-language-item input[type="checkbox"]:checked').length > 0;
        
        if (!apiKey) {
            alert('Please enter your Microsoft Translator API key.');
            return false;
        }
        
        if (!hasActiveLanguages) {
            alert('Please select at least one language.');
            return false;
        }
        
        return true;
    });
});
