var Badge = {
    colors: {
        active: 'green',
        completed: 'blue',
        archived: 'grey',
        pending: 'yellow',
        in_progress: 'blue',
        done: 'green',
        low: 'green',
        medium: 'yellow',
        high: 'red'
    },

    render: function (slug, name) {
        var color = this.colors[slug] || 'grey';
        return '<span class="ui ' + color + ' tiny label">' + $('<span>').text(name).html() + '</span>';
    }
};
