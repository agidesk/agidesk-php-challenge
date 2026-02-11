var TaskSidebar = {
    projectId: null,
    currentTask: null,
    sidebar: null,

    init: function (projectId) {
        var self = this;
        this.projectId = projectId;
        this.sidebar = Sidebar.create('#task-sidebar', {
            onClose: function () {
                window.location.href = '/projects/' + self.projectId;
            }
        });
        this.bindEvents();

        if (typeof TASK_ID !== 'undefined') {
            this.load(TASK_ID);
        }
    },

    load: function (taskId) {
        var self = this;
        $.ajax({
            url: '/api/projects/' + this.projectId + '/tasks/' + taskId,
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                self.open(response.data);
            }
        });
    },

    open: function (task) {
        this.currentTask = task;
        this.populate(task);
        this.sidebar.open();
    },

    close: function () {
        this.currentTask = null;
        this.sidebar.close();
    },

    populate: function (task) {
        this.sidebar.setTitle(task.title);
        this.sidebar.setBadges(
            Badge.render(task.priority_slug, task.priority_name) + ' ' +
            Badge.render(task.status_slug, task.status_name)
        );
        this.sidebar.setDescription(task.description || 'No description');

        $('#sidebar-task-id').val(task.id);
        $('#sidebar-title').val(task.title);
        $('#sidebar-description').val(task.description || '');
        $('#sidebar-priority').dropdown('set selected', String(task.priority_id));
        $('#sidebar-status').dropdown('set selected', String(task.status_id));

        $('#sidebar-form').removeClass('error');
        $('#sidebar-form .error.message').remove();
    },

    save: function () {
        var self = this;
        var taskId = $('#sidebar-task-id').val();
        var data = {
            title: $('#sidebar-title').val(),
            description: $('#sidebar-description').val(),
            priority_id: parseInt($('#sidebar-priority').val()),
            status_id: parseInt($('#sidebar-status').val())
        };

        $.ajax({
            url: '/api/projects/' + this.projectId + '/tasks/' + taskId,
            method: 'PUT',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function (response) {
                self.currentTask = response.data;
                self.populate(response.data);
            },
            error: function (xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.messages
                    ? Object.values(xhr.responseJSON.messages).join('<br>')
                    : 'Failed to save task.';
                $('#sidebar-form').addClass('error');
                $('#sidebar-form .error.message').remove();
                $('#sidebar-form').prepend('<div class="ui error message visible">' + errors + '</div>');
            }
        });
    },

    bindEvents: function () {
        var self = this;

        $('#btn-sidebar-save').on('click', function () {
            self.save();
        });
    }
};
