(function($) {
    'use strict';

    var currentPage = 1;
    var isLoading = false;
    var $container = $('#adocao-pets-container');

    function getFilterValues() {
        return {
            search:  $('.adocao-filters__search').val(),
            especie: $('.adocao-filters__select[data-filter="especie"]').val(),
            sexo:    $('.adocao-filters__select[data-filter="sexo"]').val(),
            porte:   $('.adocao-filters__select[data-filter="porte"]').val(),
            status:  $('.adocao-filters__select[data-filter="status"]').val(),
            local:   $('.adocao-filters__select[data-filter="local"]').val(),
        };
    }

    function fetchPets(page) {
        if (isLoading) return;

        var filters = getFilterValues();
        var data = {
            action:   'adocao_pets_filter',
            nonce:    adocaoPetsAjax.nonce,
            paged:    page || 1,
            per_page: $container.data('per-page') || 12,
        };

        $.extend(data, filters);

        isLoading = true;
        $container.addClass('adocao-loading');

        $.post(adocaoPetsAjax.ajaxurl, data, function(response) {
            if (response.success) {
                $container.find('.adocao-grid-wrap').html(response.data.html + response.data.pagination);
                currentPage = page || 1;
            }
        }).always(function() {
            $container.removeClass('adocao-loading');
            isLoading = false;
        });
    }

    function debounce(func, wait) {
        var timeout;
        return function() {
            var context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                func.apply(context, args);
            }, wait);
        };
    }

    $(document).on('change', '.adocao-filters__select', function() {
        fetchPets(1);
    });

    $(document).on('input', '.adocao-filters__search', debounce(function() {
        fetchPets(1);
    }, 400));

    $(document).on('click', '.adocao-pagination a', function(e) {
        e.preventDefault();
        var link = $(this).attr('href');
        var match = link.match(/\/page\/(\d+)/);
        var page = match ? parseInt(match[1], 10) : 1;
        fetchPets(page);
        $('html, body').animate({ scrollTop: $('.adocao-filters').offset().top - 30 }, 400);
    });

})(jQuery);
