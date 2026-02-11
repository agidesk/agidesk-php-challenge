var CardGrid = {
    render: function ($container, items, options) {
        $container.empty();
        if (!items || items.length === 0) {
            $container.html(options.emptyHtml || '<div class="ui info message">No items yet.</div>');
            return;
        }
        items.forEach(function (item) {
            var card = options.card(item);
            var html = '<div class="card"><div class="content">';
            html += '<div class="header">' + card.header + '</div>';
            if (card.meta) html += '<div class="meta mt-2">' + card.meta + '</div>';
            if (card.description) html += '<div class="description mt-3 text-gray-600">' + card.description + '</div>';
            html += '</div>';
            if (card.extra) html += '<div class="extra content">' + card.extra + '</div>';
            html += '</div>';
            $container.append(html);
        });
    }
};
