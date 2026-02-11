var Table = {
    render: function ($tbody, items, options) {
        $tbody.empty();
        if (!items || items.length === 0) {
            var colspan = options.columns ? options.columns.length : (options.colspan || 1);
            $tbody.html(
                '<tr><td colspan="' + colspan + '" class="text-center text-gray-500">' +
                (options.emptyText || 'No items yet.') + '</td></tr>'
            );
            return;
        }
        items.forEach(function (item) {
            var attrStr = '';
            if (options.rowAttrs) {
                var attrs = options.rowAttrs(item);
                for (var key in attrs) {
                    attrStr += ' ' + key + '="' + attrs[key] + '"';
                }
            }
            var cells = '';
            options.columns.forEach(function (col) {
                var content, cls = '';
                if (typeof col === 'function') {
                    content = col(item);
                } else {
                    content = col.content(item);
                    if (col.class) cls = ' class="' + col.class + '"';
                }
                cells += '<td' + cls + '>' + content + '</td>';
            });
            $tbody.append('<tr' + attrStr + '>' + cells + '</tr>');
        });
    }
};
