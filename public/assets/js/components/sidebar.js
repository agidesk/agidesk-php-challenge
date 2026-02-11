var Sidebar = {
    create: function (selector, options) {
        var $el = $(selector);
        options = options || {};

        $el.find('[data-sidebar="close"]').on('click', function () {
            $el.hide();
            if (options.onClose) options.onClose();
        });

        return {
            open: function () { $el.show(); },
            close: function () {
                $el.hide();
                if (options.onClose) options.onClose();
            },
            isOpen: function () { return $el.is(':visible'); },
            setTitle: function (text) { $el.find('[data-sidebar="title"]').text(text); },
            setBadges: function (html) { $el.find('[data-sidebar="badges"]').html(html); },
            setDescription: function (text) { $el.find('[data-sidebar="description"]').text(text); },
            getElement: function () { return $el; }
        };
    }
};
