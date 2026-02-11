var ProjectList = {
    container: '#project-list',

    init: function () {
        this.load();
        this.bindEvents();
    },

    load: function () {
        var self = this;
        $.ajax({
            url: '/api/projects',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                self.render(response.data);
            },
            error: function (xhr) {
                $(self.container).html('<div class="ui error message">Failed to load projects.</div>');
            }
        });
    },

    render: function (projects) {
        CardGrid.render($(this.container), projects, {
            emptyHtml: '<div class="ui info message">No projects yet. Create one to get started!</div>',
            card: function (project) {
                return {
                    header: $('<span>').text(project.name).html(),
                    meta: Badge.render(project.status_slug, project.status_name),
                    description: project.description
                        ? $('<span>').text(project.description).html()
                        : '<em class="text-gray-400">No description</em>',
                    extra: '<a href="/projects/' + project.id + '" class="ui basic primary fluid button">' +
                        '<i class="tasks icon"></i> View Tasks</a>'
                };
            }
        });
    },

    bindEvents: function () {
        var self = this;

        $('#btn-new-project').on('click', function () {
            $('#project-form')[0].reset();
            $('#project-modal').modal({
                onApprove: function () {
                    self.create();
                    return false;
                }
            }).modal('show');
        });
    },

    create: function () {
        var self = this;
        var data = {
            name: $('#project-name').val(),
            description: $('#project-description').val()
        };

        $.ajax({
            url: '/api/projects',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function () {
                $('#project-modal').modal('hide');
                self.load();
            },
            error: function (xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.messages
                    ? Object.values(xhr.responseJSON.messages).join('<br>')
                    : 'Failed to create project.';
                $('#project-form').addClass('error');
                $('#project-form .error.message').remove();
                $('#project-form').prepend('<div class="ui error message visible">' + errors + '</div>');
            }
        });
    }
};

$(document).ready(function () {
    ProjectList.init();
});
