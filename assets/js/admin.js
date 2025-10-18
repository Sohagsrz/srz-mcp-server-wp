jQuery(document).ready(function($) {
    'use strict';
    
    // Theme switcher functionality
    window.changeAdminColorScheme = function(colorScheme) {
        // Update the body class to reflect the new color scheme
        $('body').removeClass('admin-color-fresh admin-color-light admin-color-blue admin-color-coffee admin-color-ectoplasm admin-color-midnight admin-color-ocean admin-color-sunrise')
                 .addClass('admin-color-' + colorScheme);
        
        // Save the preference via AJAX
        $.ajax({
            url: srzMcpServer.ajaxUrl,
            type: 'POST',
            data: {
                action: 'srz_mcp_update_admin_color',
                color_scheme: colorScheme,
                nonce: srzMcpServer.nonce
            },
            success: function(response) {
                if (response.success) {
                    // Show success message
                    showThemeChangeSuccess();
                }
            },
            error: function() {
                console.error('Failed to update admin color scheme');
            }
        });
    };
    
    function showThemeChangeSuccess() {
        var $message = $('<div class="notice notice-success is-dismissible"><p>Admin color scheme updated successfully!</p></div>');
        $('.wrap h1').after($message);
        
        setTimeout(function() {
            $message.fadeOut();
        }, 3000);
    }
    
    // Test connection functionality
    $('.test-connection').on('click', function() {
        var $button = $(this);
        var $result = $('.test-result');
        
        $button.prop('disabled', true).text(srzMcpServer.strings.testing);
        $result.hide();
        
        $.ajax({
            url: srzMcpServer.ajaxUrl,
            type: 'POST',
            data: {
                action: 'srz_mcp_test_connection',
                nonce: srzMcpServer.nonce
            },
            success: function(response) {
                if (response.success) {
                    $result.removeClass('error').addClass('success')
                          .html('<strong>' + srzMcpServer.strings.success + '</strong><br>' + 
                                'Found ' + response.data.result.tools.length + ' available tools.')
                          .show();
                } else {
                    $result.removeClass('success').addClass('error')
                          .html('<strong>' + srzMcpServer.strings.error + '</strong><br>' + 
                                (response.data ? response.data.message : 'Unknown error'))
                          .show();
                }
            },
            error: function() {
                $result.removeClass('success').addClass('error')
                      .html('<strong>' + srzMcpServer.strings.error + '</strong><br>Network error')
                      .show();
            },
            complete: function() {
                $button.prop('disabled', false).text('Test MCP Server');
            }
        });
    });
    
    // Copy URL functionality
    $('.copy-url').on('click', function() {
        var url = $(this).data('url');
        
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(function() {
                showCopySuccess($(this));
            }.bind(this));
        } else {
            // Fallback for older browsers
            var textArea = document.createElement('textarea');
            textArea.value = url;
            document.body.appendChild(textArea);
            textArea.select();
            try {
                document.execCommand('copy');
                showCopySuccess($(this));
            } catch (err) {
                console.error('Failed to copy URL');
            }
            document.body.removeChild(textArea);
        }
    });
    
    function showCopySuccess($button) {
        var originalText = $button.text();
        $button.text('Copied!').addClass('button-primary');
        setTimeout(function() {
            $button.text(originalText).removeClass('button-primary');
        }, 2000);
    }
    
    // Load abilities on abilities page
    if ($('#abilities-list').length) {
        loadAbilities();
        
        // Category filter
        $('#category-filter').on('change', function() {
            var category = $(this).val();
            filterAbilities(category);
        });
    }
    
    function loadAbilities() {
        $.ajax({
            url: srzMcpServer.ajaxUrl,
            type: 'POST',
            data: {
                action: 'srz_mcp_get_abilities',
                nonce: srzMcpServer.nonce
            },
            success: function(response) {
                if (response.success) {
                    displayAbilities(response.data);
                } else {
                    $('#abilities-list').html('<div class="error">Failed to load abilities</div>');
                }
            },
            error: function() {
                $('#abilities-list').html('<div class="error">Network error loading abilities</div>');
            }
        });
    }
    
    function displayAbilities(abilities) {
        var html = '';
        
        abilities.forEach(function(ability) {
            var permissionsHtml = '';
            if (ability.permissions && ability.permissions.length > 0) {
                permissionsHtml = '<div class="ability-permissions">' +
                    '<strong>Required Permissions:</strong>' +
                    ability.permissions.map(function(perm) {
                        return '<span class="permission-tag">' + perm + '</span>';
                    }).join('') +
                    '</div>';
            }
            
            html += '<div class="ability-card" data-category="' + ability.category + '">' +
                '<div class="ability-category ' + ability.category + '">' + ability.category + '</div>' +
                '<h4>' + ability.label + '</h4>' +
                '<div class="ability-description">' + ability.description + '</div>' +
                permissionsHtml +
                '<div class="ability-id">' + ability.name + '</div>' +
                '</div>';
        });
        
        $('#abilities-list').html(html);
    }
    
    function filterAbilities(category) {
        if (!category) {
            $('.ability-card').show();
        } else {
            $('.ability-card').hide();
            $('.ability-card[data-category="' + category + '"]').show();
        }
    }
    
    // Logs page functionality
    if ($('.refresh-logs').length) {
        $('.refresh-logs').on('click', function() {
            location.reload();
        });
        
        $('.clear-logs').on('click', function() {
            if (confirm('Are you sure you want to clear all logs?')) {
                $.ajax({
                    url: srzMcpServer.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: 'srz_mcp_clear_logs',
                        nonce: srzMcpServer.nonce
                    },
                    success: function() {
                        location.reload();
                    },
                    error: function() {
                        alert('Failed to clear logs');
                    }
                });
            }
        });
    }
    
    // Auto-refresh logs every 30 seconds
    if ($('.logs-content').length) {
        setInterval(function() {
            $('.refresh-logs').click();
        }, 30000);
    }
    
    // Settings form validation
    $('form').on('submit', function() {
        var $form = $(this);
        var isValid = true;
        
        // Validate number fields
        $form.find('input[type="number"]').each(function() {
            var $input = $(this);
            var min = parseInt($input.attr('min'));
            var max = parseInt($input.attr('max'));
            var value = parseInt($input.val());
            
            if (isNaN(value) || (min && value < min) || (max && value > max)) {
                $input.addClass('error');
                isValid = false;
            } else {
                $input.removeClass('error');
            }
        });
        
        if (!isValid) {
            alert('Please check your input values');
            return false;
        }
    });
    
    // Add error styling for invalid inputs
    $('input[type="number"]').on('blur', function() {
        var $input = $(this);
        var min = parseInt($input.attr('min'));
        var max = parseInt($input.attr('max'));
        var value = parseInt($input.val());
        
        if (isNaN(value) || (min && value < min) || (max && value > max)) {
            $input.addClass('error');
        } else {
            $input.removeClass('error');
        }
    });
    
    // Add CSS for error state
    $('<style>')
        .prop('type', 'text/css')
        .html('input.error { border-color: #dc3232 !important; box-shadow: 0 0 2px rgba(204, 50, 50, 0.8) !important; }')
        .appendTo('head');
    
    // Tooltips for help text
    $('[data-tooltip]').each(function() {
        var $element = $(this);
        var tooltip = $element.data('tooltip');
        
        $element.attr('title', tooltip);
    });
    
    // Collapsible sections
    $('.collapsible').on('click', function() {
        var $this = $(this);
        var $content = $this.next('.collapsible-content');
        
        $content.slideToggle();
        $this.toggleClass('expanded');
    });
    
    // Initialize collapsible sections
    $('.collapsible-content').hide();
    
    // Search functionality for abilities
    if ($('#abilities-search').length) {
        $('#abilities-search').on('input', function() {
            var searchTerm = $(this).val().toLowerCase();
            
            $('.ability-card').each(function() {
                var $card = $(this);
                var text = $card.text().toLowerCase();
                
                if (text.indexOf(searchTerm) === -1) {
                    $card.hide();
                } else {
                    $card.show();
                }
            });
        });
    }
    
    // Export configuration
    $('.export-config').on('click', function() {
        var config = {
            servers: {
                "srz-mcp-server": {
                    command: "npx",
                    args: ["-y", "@automattic/mcp-wordpress-remote"],
                    env: {
                        WP_API_URL: window.location.origin + "/wp-json/srz-mcp-server/v1/mcp",
                        WP_API_USERNAME: "your_username",
                        WP_API_PASSWORD: "your_app_password"
                    }
                }
            }
        };
        
        var blob = new Blob([JSON.stringify(config, null, 2)], {type: 'application/json'});
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'srz-mcp-server-config.json';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    });
});
