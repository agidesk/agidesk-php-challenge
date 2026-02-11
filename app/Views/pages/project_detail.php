<div id="project-header" class="mb-6">
    <div class="ui placeholder">
        <div class="line"></div>
    </div>
</div>

<div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-semibold text-gray-700">Tasks</h2>
    <button id="btn-new-task" class="ui primary button">
        <i class="plus icon"></i> New Task
    </button>
</div>

<table id="task-table" class="ui celled striped table">
    <thead>
        <tr>
            <th>Title</th>
            <th class="w-32">Priority</th>
            <th class="w-36">Status</th>
            <th class="w-28 text-center">Actions</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td colspan="4">
                <div class="ui active centered inline loader"></div>
            </td>
        </tr>
    </tbody>
</table>

<div id="task-modal" class="ui small modal">
    <div class="header"><span id="task-modal-title">New Task</span></div>
    <div class="content">
        <form id="task-form" class="ui form">
            <input type="hidden" id="task-id" value="">
            <div class="field">
                <label>Title</label>
                <input type="text" name="title" id="task-title" placeholder="Task title" required>
            </div>
            <div class="field">
                <label>Description</label>
                <textarea name="description" id="task-description" rows="3" placeholder="Task description"></textarea>
            </div>
            <div class="two fields">
                <div class="field">
                    <label>Priority</label>
                    <select id="task-priority" class="ui dropdown">
                        <option value="1">Low</option>
                        <option value="2" selected>Medium</option>
                        <option value="3">High</option>
                    </select>
                </div>
                <div class="field">
                    <label>Status</label>
                    <select id="task-status" class="ui dropdown">
                        <option value="1">Pending</option>
                        <option value="2">In Progress</option>
                        <option value="3">Done</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
    <div class="actions">
        <div class="ui cancel button">Cancel</div>
        <div class="ui primary approve button" id="btn-save-task">Save</div>
    </div>
</div>

<div id="task-sidebar" class="ui-sidebar">
    <div class="ui-sidebar-content">
        <div class="flex justify-between items-center mb-4">
            <h3 data-sidebar="title" class="text-xl font-bold text-gray-800 m-0"></h3>
            <button data-sidebar="close" class="ui basic icon button"><i class="close icon"></i></button>
        </div>
        <div data-sidebar="badges" class="mb-2"></div>
        <p data-sidebar="description" class="text-gray-600 mb-4"></p>

        <div class="ui divider"></div>

        <form id="sidebar-form" class="ui form">
            <input type="hidden" id="sidebar-task-id">
            <div class="field">
                <label>Title</label>
                <input type="text" id="sidebar-title" placeholder="Task title">
            </div>
            <div class="field">
                <label>Description</label>
                <textarea id="sidebar-description" rows="3" placeholder="Task description"></textarea>
            </div>
            <div class="two fields">
                <div class="field">
                    <label>Priority</label>
                    <select id="sidebar-priority" class="ui dropdown">
                        <option value="1">Low</option>
                        <option value="2">Medium</option>
                        <option value="3">High</option>
                    </select>
                </div>
                <div class="field">
                    <label>Status</label>
                    <select id="sidebar-status" class="ui dropdown">
                        <option value="1">Pending</option>
                        <option value="2">In Progress</option>
                        <option value="3">Done</option>
                    </select>
                </div>
            </div>
            <button type="button" id="btn-sidebar-save" class="ui primary fluid button">
                <i class="save icon"></i> Save Changes
            </button>
        </form>
    </div>
</div>
