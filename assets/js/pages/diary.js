// Diary Page
const DiaryPage = {
    render: async () => {
        const uid = AuthModule.getCurrentUserId();
        const entries = await DBModule.getDiaryEntries(uid);

        const html = `
        <div class="container my-5">
            <div class="mb-4">
                <h2>📔 My Diary</h2>
                <button class="btn btn-primary" onclick="DiaryPage.showForm()">
                    ➕ New Entry
                </button>
            </div>

            <div id="diary-form" style="display: none;" class="mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">New Diary Entry</h5>
                        <form onsubmit="DiaryPage.saveEntry(event)">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" id="entry-title" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Content</label>
                                <textarea class="form-control" id="entry-content" rows="5" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Mood</label>
                                        <select class="form-select" id="entry-mood">
                                            <option value="">Select Mood</option>
                                            <option value="happy">😊 Happy</option>
                                            <option value="sad">😢 Sad</option>
                                            <option value="neutral">😐 Neutral</option>
                                            <option value="excited">🤩 Excited</option>
                                            <option value="calm">😌 Calm</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Date</label>
                                        <input type="date" class="form-control" id="entry-date">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tags</label>
                                <input type="text" class="form-control" id="entry-tags" placeholder="Separate with commas">
                            </div>
                            <button type="submit" class="btn btn-success">Save Entry</button>
                            <button type="button" class="btn btn-secondary" onclick="DiaryPage.hideForm()">Cancel</button>
                        </form>
                    </div>
                </div>
            </div>

            <div id="entries-list">
                ${entries.length === 0 ? '<p class="text-muted">No diary entries yet. Create your first one!</p>' : ''}
                ${entries.map(entry => `
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">${entry.title}</h5>
                            <p class="card-text">${entry.content.substring(0, 150)}...</p>
                            <small class="text-muted">
                                📅 ${entry.entry_date} 
                                ${entry.mood ? '• 😊 ' + entry.mood : ''}
                                ${entry.tags ? '• 🏷️ ' + entry.tags : ''}
                            </small>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-info" onclick="DiaryPage.editEntry('${entry.id}')">Edit</button>
                                <button class="btn btn-sm btn-danger" onclick="DiaryPage.deleteEntry('${entry.id}')">Delete</button>
                            </div>
                        </div>
                    </div>
                `).join('')}
            </div>
        </div>
        `;

        UIModule.clearContainer();
        document.getElementById('app-container').innerHTML = html;

        // Set date to today
        document.getElementById('entry-date').valueAsDate = new Date();
    },

    showForm: () => {
        document.getElementById('diary-form').style.display = 'block';
    },

    hideForm: () => {
        document.getElementById('diary-form').style.display = 'none';
    },

    saveEntry: async (event) => {
        event.preventDefault();
        const uid = AuthModule.getCurrentUserId();

        const entryData = {
            title: document.getElementById('entry-title').value,
            content: document.getElementById('entry-content').value,
            mood: document.getElementById('entry-mood').value,
            entry_date: document.getElementById('entry-date').value,
            tags: document.getElementById('entry-tags').value
        };

        const result = await DBModule.saveDiaryEntry(uid, entryData);
        if (result.success) {
            UIModule.showAlert('✨ Entry saved successfully!', 'success');
            DiaryPage.hideForm();
            setTimeout(() => DiaryPage.render(), 1000);
        } else {
            UIModule.showAlert('Error saving entry: ' + result.error, 'danger');
        }
    },

    editEntry: (entryId) => {
        UIModule.showAlert('Edit feature coming soon!', 'info');
    },

    deleteEntry: async (entryId) => {
        if (!confirm('Are you sure you want to delete this entry?')) return;

        const uid = AuthModule.getCurrentUserId();
        const result = await DBModule.deleteDiaryEntry(uid, entryId);
        if (result.success) {
            UIModule.showAlert('🗑️ Entry deleted!', 'success');
            DiaryPage.render();
        } else {
            UIModule.showAlert('Error deleting entry: ' + result.error, 'danger');
        }
    }
};
