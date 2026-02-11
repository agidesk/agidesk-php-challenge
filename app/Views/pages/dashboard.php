<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Projects</h1>
    <button id="btn-new-project" class="ui primary button">
        <i class="plus icon"></i> New Project
    </button>
</div>

<div id="project-list" class="ui three stackable cards">
    <div class="ui active loader"></div>
</div>

<div id="project-modal" class="ui small modal">
    <div class="header">New Project</div>
    <div class="content">
        <form id="project-form" class="ui form">
            <div class="field">
                <label>Name</label>
                <input type="text" name="name" id="project-name" placeholder="Project name" required>
            </div>
            <div class="field">
                <label>Description</label>
                <textarea name="description" id="project-description" rows="3" placeholder="Project description"></textarea>
            </div>
        </form>
    </div>
    <div class="actions">
        <div class="ui cancel button">Cancel</div>
        <div class="ui primary approve button" id="btn-save-project">Create</div>
    </div>
</div>
