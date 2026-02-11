var TaskTable = {
    projectId: null,

    init: function (projectId) {
        this.projectId = projectId;
        this.loadProject();
        this.loadTasks();
        this.bindEvents();
        TaskSidebar.init(projectId);
    },

    loadProject: function () {
        $.ajax({
            url: '/api/projects/' + this.projectId,
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                var p = response.data;

                $('#project-header').html(
                    '<div class="flex items-center gap-3 mb-2">' +
                        '<a href="/" class="ui basic icon button"><i class="arrow left icon"></i></a>' +
                        '<h1 class="text-2xl font-bold text-gray-800 m-0">' + $('<span>').text(p.name).html() + '</h1>' +
                        Badge.render(p.status_slug, p.status_name) +
                    '</div>' +
                    (p.description ? '<p class="text-gray-600 ml-12">' + $('<span>').text(p.description).html() + '</p>' : '')
                );
            }
        });
    },

    loadTasks: function () {
        var self = this;
        $.ajax({
            url: '/api/projects/' + this.projectId + '/tasks',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                self.renderTasks(response.data);
            },
            error: function () {
                $('#task-table tbody').html('<tr><td colspan="4"><div class="ui error message">Failed to load tasks.</div></td></tr>');
            }
        });
    },

    renderTasks: function (tasks) {
        Table.render($('#task-table tbody'), tasks, {
            emptyText: 'No tasks yet.',
            rowAttrs: function (task) {
                return { 'data-id': task.id };
            },
            columns: [
                function (task) {
                    return '<strong>' + $('<span>').text(task.title).html() + '</strong>' +
                        (task.description ? '<p class="text-sm text-gray-500 mt-1 mb-0">' + $('<span>').text(task.description).html() + '</p>' : '');
                },
                function (task) { return Badge.render(task.priority_slug, task.priority_name); },
                function (task) { return Badge.render(task.status_slug, task.status_name); },
                {
                    class: 'text-center',
                    content: function (task) {
                        return '<button class="ui tiny icon button btn-edit-task" data-task=\'' + JSON.stringify(task) + '\'><i class="edit icon"></i></button>' +
                            '<button class="ui tiny icon red button btn-delete-task" data-id="' + task.id + '"><i class="trash icon"></i></button>';
                    }
                }
            ]
        });
    },

    bindEvents: function () {
        var self = this;

        $('#btn-new-task').on('click', function () {
            $('#task-id').val('');
            $('#task-form')[0].reset();
            $('#task-modal-title').text('New Task');
            $('#task-modal').modal({
                onApprove: function () {
                    self.createTask();
                    return false;
                }
            }).modal('show');
        });

        $(document).on('click', '.btn-edit-task', function () {
            var task = $(this).data('task');
            window.location.href = '/projects/' + self.projectId + '/tasks/' + task.id;
        });

        $(document).on('click', '.btn-delete-task', function () {
            var taskId = $(this).data('id');
            if (confirm('Are you sure you want to delete this task?')) {
                self.deleteTask(taskId);
            }
        });
    },

    createTask: function () {
        var self = this;
        var data = {
            title: $('#task-title').val(),
            description: $('#task-description').val(),
            priority_id: parseInt($('#task-priority').val()),
            status_id: parseInt($('#task-status').val())
        };

        $.ajax({
            url: '/api/projects/' + this.projectId + '/tasks',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function (response) {
                $('#task-modal').modal('hide');
                window.location.href = '/projects/' + self.projectId + '/tasks/' + response.data.id;
            },
            error: function (xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.messages
                    ? Object.values(xhr.responseJSON.messages).join('<br>')
                    : 'Failed to create task.';
                $('#task-form').addClass('error');
                $('#task-form .error.message').remove();
                $('#task-form').prepend('<div class="ui error message visible">' + errors + '</div>');
            }
        });
    },

    deleteTask: function (taskId) {
        var self = this;
        $.ajax({
            url: '/api/projects/' + this.projectId + '/tasks/' + taskId,
            method: 'DELETE',
            success: function () {
                if (typeof TASK_ID !== 'undefined' && TASK_ID == taskId) {
                    window.location.href = '/projects/' + self.projectId;
                    return;
                }
                self.loadTasks();
            },
            error: function () {
                alert('Failed to delete task.');
            }
        });
    }
};

$(document).ready(function () {
    if (typeof PROJECT_ID !== 'undefined') {
        TaskTable.init(PROJECT_ID);
    }
});
