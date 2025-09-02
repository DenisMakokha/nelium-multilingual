/* Nelium Multilingual Frontend JavaScript */

(function($) {
    'use strict';
    
    // Global function for language switching
    window.neliumSwitchLanguage = function(languageCode) {
        if (typeof nelium_frontend !== 'undefined') {
            var currentUrl = window.location.href;
            var baseUrl = currentUrl.split('/').slice(0, 3).join('/');
            var path = window.location.pathname;
            
            // Remove existing language code from path
            var pathParts = path.split('/').filter(function(part) {
                return part !== '';
            });
            
            // Check if first part is a language code
            var activeLanguages = Object.keys(nelium_frontend.active_languages || {});
            if (pathParts.length > 0 && activeLanguages.indexOf(pathParts[0]) !== -1) {
                pathParts.shift();
            }
            
            // Build new URL
            var newPath = '';
            if (languageCode !== nelium_frontend.default_language) {
                newPath = '/' + languageCode;
            }
            
            if (pathParts.length > 0) {
                newPath += '/' + pathParts.join('/');
            }
            
            var newUrl = baseUrl + newPath + window.location.search + window.location.hash;
            
            // Add loading state
            $('.nelium-language-switcher').addClass('loading');
            
            // Navigate to new URL
            window.location.href = newUrl;
        }
    };
    
    $(document).ready(function() {
        
        // Initialize language switchers
        initLanguageSwitchers();
        
        // Handle language switching clicks
        $(document).on('click', '.nelium-language-link', function(e) {
            e.preventDefault();
            var languageCode = $(this).data('language');
            if (languageCode) {
                neliumSwitchLanguage(languageCode);
            }
        });
        
        // Handle flag link clicks
        $(document).on('click', '.nelium-flag-link', function(e) {
            e.preventDefault();
            var languageCode = $(this).data('language');
            if (languageCode) {
                neliumSwitchLanguage(languageCode);
            }
        });
        
        // Handle dropdown menu hover
        $('.nelium-language-switcher.nelium-menu').hover(
            function() {
                $(this).addClass('open');
            },
            function() {
                $(this).removeClass('open');
            }
        );
        
        // Handle keyboard navigation
        $(document).on('keydown', '.nelium-language-switcher', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                var link = $(this).find('.nelium-language-link, .nelium-flag-link').first();
                if (link.length) {
                    e.preventDefault();
                    link.click();
                }
            }
        });
        
        // Handle select change
        $(document).on('change', '.nelium-language-select', function() {
            var languageCode = $(this).val();
            if (languageCode) {
                neliumSwitchLanguage(languageCode);
            }
        });
        
        // Add ARIA attributes for accessibility
        $('.nelium-language-switcher').attr('role', 'navigation');
        $('.nelium-language-switcher').attr('aria-label', 'Language switcher');
        
        // Handle mobile menu integration
        if (window.innerWidth <= 768) {
            $('.nelium-language-switcher.nelium-menu .nelium-language-dropdown').on('click', function(e) {
                e.stopPropagation();
            });
        }
        
        // Auto-hide dropdown on outside click
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.nelium-language-switcher.nelium-menu').length) {
                $('.nelium-language-switcher.nelium-menu').removeClass('open');
            }
        });
        
        // Handle browser back/forward buttons
        window.addEventListener('popstate', function(e) {
            // Refresh the page to ensure proper language detection
            window.location.reload();
        });
        
    });
    
    /**
     * Initialize language switchers
     */
    function initLanguageSwitchers() {
        // Add current language class
        $('.nelium-language-switcher').each(function() {
            var currentLang = nelium_frontend.current_language;
            $(this).find('[data-language="' + currentLang + '"]').addClass('current');
            $(this).find('option[value="' + currentLang + '"]').prop('selected', true);
        });
        
        // Initialize tooltips for flag-only switchers
        $('.nelium-flag-link').each(function() {
            if (!$(this).find('.nelium-language-name').length) {
                var title = $(this).attr('title');
                if (title) {
                    $(this).tooltip({
                        position: { my: "center bottom-20", at: "center top" }
                    });
                }
            }
        });
        
        // Preload flag images
        preloadFlagImages();
    }
    
    /**
     * Preload flag images for better performance
     */
    function preloadFlagImages() {
        var flagCodes = ['en', 'de', 'fr', 'es', 'it', 'pt', 'ru', 'ja', 'ko', 'zh', 'ar', 'hi', 'fi', 'sv', 'no', 'da', 'nl', 'pl', 'cs', 'hu', 'ro', 'bg', 'hr', 'sk', 'sl', 'et', 'lv', 'lt', 'el', 'tr', 'he', 'th', 'vi', 'id', 'ms', 'ta', 'te', 'kn', 'ml', 'gu', 'pa', 'bn', 'ur', 'km', 'lo', 'my'];
        
        flagCodes.forEach(function(code) {
            var img = new Image();
            img.src = nelium_frontend.plugin_url + 'assets/flags/' + code + '.png';
        });
    }
    
    /**
     * Get current page URL in specified language
     */
    function getLanguageUrl(languageCode) {
        var currentUrl = window.location.href;
        var urlParts = currentUrl.split('/');
        var protocol = urlParts[0];
        var domain = urlParts[2];
        var path = '/' + urlParts.slice(3).join('/');
        
        // Remove existing language code
        var pathParts = path.split('/').filter(function(part) {
            return part !== '';
        });
        
        var activeLanguages = Object.keys(nelium_frontend.active_languages || {});
        if (pathParts.length > 0 && activeLanguages.indexOf(pathParts[0]) !== -1) {
            pathParts.shift();
        }
        
        // Add new language code
        var newPath = '';
        if (languageCode !== nelium_frontend.default_language) {
            newPath = '/' + languageCode;
        }
        
        if (pathParts.length > 0) {
            newPath += '/' + pathParts.join('/');
        }
        
        return protocol + '//' + domain + newPath;
    }
    
    /**
     * Update browser history
     */
    function updateHistory(url, languageCode) {
        if (history.pushState) {
            var title = document.title + ' (' + languageCode.toUpperCase() + ')';
            history.pushState({language: languageCode}, title, url);
        }
    }
    
    /**
     * Show loading indicator
     */
    function showLoading() {
        $('.nelium-language-switcher').addClass('loading');
        
        // Add loading spinner if not exists
        if (!$('.nelium-loading-spinner').length) {
            $('body').append('<div class="nelium-loading-spinner"><div class="spinner"></div></div>');
        }
    }
    
    /**
     * Hide loading indicator
     */
    function hideLoading() {
        $('.nelium-language-switcher').removeClass('loading');
        $('.nelium-loading-spinner').remove();
    }
    
})(jQuery);
