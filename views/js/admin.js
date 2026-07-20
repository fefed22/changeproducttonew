/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an Open Source software
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 *
 * @author    PrestaShop Module Developer
 * @copyright Since 2024
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

$(document).ready(function () {
    var panel = $('#cptn-panel');

    if (panel.length === 0) {
        return;
    }

    $('#cptn-reset-btn').on('click', function () {
        var btn = $(this);
        var msgDiv = $('#cptn-message');

        btn.prop('disabled', true).addClass('disabled');
        msgDiv.html('');

        $.ajax({
            url: panel.data('ajax-url') + '&ajax=1&action=resetDate',
            type: 'POST',
            data: {
                id_product: panel.data('product-id')
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    msgDiv.html(
                        '<div class="alert alert-success">' +
                        $('<div>').text(response.message).html() +
                        '</div>'
                    );
                    $('#cptn-date-display').val(response.new_date);
                } else {
                    msgDiv.html(
                        '<div class="alert alert-danger">' +
                        $('<div>').text(response.message).html() +
                        '</div>'
                    );
                }
            },
            error: function () {
                msgDiv.html(
                    '<div class="alert alert-danger">An error occurred. Please try again.</div>'
                );
            },
            complete: function () {
                btn.prop('disabled', false).removeClass('disabled');
            }
        });
    });
});
