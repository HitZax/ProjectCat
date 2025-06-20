<?php
requireLogin();

$user_id = $_SESSION['user_id'];
$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_entry'])) {
        $entry_data = [
            'title' => trim($_POST['title']),
            'content' => $_POST['content'],
            'mood' => $_POST['mood'] ?? '',
            'tags' => $_POST['tags'] ?? '',
            'entry_date' => $_POST['entry_date'] ?: date('Y-m-d'),
            'entry_time' => $_POST['entry_time'] ?: date('H:i'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if (isset($_POST['entry_id']) && !empty($_POST['entry_id'])) {
            // Update existing entry
            $entry_data['updated_at'] = date('Y-m-d H:i:s');
            $result = $firebase->update('diary/' . $user_id . '/' . $_POST['entry_id'], $entry_data);
            $message = 'Entry updated successfully! ✨';
        } else {
            // Create new entry
            $result = $firebase->insert('diary/' . $user_id, $entry_data);
            $message = 'Entry saved successfully! 💕';
        }
    } elseif (isset($_POST['delete_entry'])) {
        $result = $firebase->delete('diary/' . $user_id . '/' . $_POST['entry_id']);
        $message = 'Entry deleted successfully! 🗑️';
    }
}

// Get all diary entries
$entries = $firebase->get('diary/' . $user_id) ?: [];
$search = $_GET['search'] ?? '';
$mood_filter = $_GET['mood'] ?? '';
$cat_search = $_GET['cat_search'] ?? '';

// Pagination
$entries_per_page = 10;
$current_page = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;

// Filter entries
$filtered_entries = $entries;
if ($search || $mood_filter) {
    $filtered_entries = array_filter($entries, function($entry) use ($search, $mood_filter) {
        $match_search = empty($search) || 
            stripos($entry['title'], $search) !== false || 
            stripos($entry['content'], $search) !== false ||
            stripos($entry['tags'], $search) !== false;
        
        $match_mood = empty($mood_filter) || $entry['mood'] === $mood_filter;
        
        return $match_search && $match_mood;
    });
}

// Sort entries by date (newest first)
uasort($filtered_entries, function($a, $b) {
    return strtotime($b['entry_date'] . ' ' . $b['entry_time']) - strtotime($a['entry_date'] . ' ' . $a['entry_time']);
});

// Get paginated entries
$total_entries = count($filtered_entries);
$total_pages = ceil($total_entries / $entries_per_page);
$current_page = min($current_page, max(1, $total_pages));
$offset = ($current_page - 1) * $entries_per_page;
$paginated_entries = array_slice($filtered_entries, $offset, $entries_per_page, true);

// Get user's cat collection for image insertion
$user_cats = $firebase->get('collections/' . $user_id) ?: [];

// Filter cats if search is provided
$filtered_cats = $user_cats;
if ($cat_search) {
    $filtered_cats = array_filter($user_cats, function($cat) use ($cat_search) {
        return stripos($cat['name'] ?? '', $cat_search) !== false || 
               stripos($cat['tags'] ?? '', $cat_search) !== false || 
               stripos($cat['notes'] ?? '', $cat_search) !== false;
    });
}

// Limit initial display to 8 cats
$initial_cats_limit = 8;
$show_more_cats = count($filtered_cats) > $initial_cats_limit;
?>

<style>
.diary-container {
    background: linear-gradient(135deg, #ffeef8 0%, #f0e6ff 100%);
    min-height: 100vh;
    padding: 20px 0;
}

.diary-header {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
    color: white;
    padding: 30px;
    border-radius: 20px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(255, 154, 158, 0.3);
}

.entry-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border-left: 5px solid #ff9a9e;
    transition: transform 0.3s, box-shadow 0.3s;
}

.entry-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.mood-selector {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin: 10px 0;
}

.mood-option {
    padding: 8px 15px;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    background: white;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 1.1em;
}

.mood-option:hover, .mood-option.selected {
    border-color: #ff9a9e;
    background: #ff9a9e;
    color: white;
    transform: scale(1.05);
}

.tag-input {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 20px;
    padding: 8px 15px;
}

.tag {
    display: inline-block;
    background: #e3f2fd;
    color: #1976d2;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.8em;
    margin: 2px;
}

.entry-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
    flex-wrap: wrap;
    gap: 10px;
}

.btn-diary {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    border: none;
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    transition: transform 0.3s;
}

.btn-diary:hover {
    transform: translateY(-2px);
    color: white;
}

.search-bar {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.cat-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
    gap: 10px;
    margin: 15px 0;
    max-height: 205px;
    overflow: hidden;
    transition: max-height 0.5s ease;
}

.cat-gallery.expanded {
    max-height: 1000px;
}

.cat-thumb {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s;
}

.cat-thumb:hover {
    border-color: #ff9a9e;
    transform: scale(1.05);
}

.editor-container {
    background: white;
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    display: none;
}

#editor {
    min-height: 200px;
    border: 1px solid #dee2e6;
    border-radius: 10px;
    padding: 15px;
    font-family: 'Georgia', serif;
    line-height: 1.6;
}

.export-btn {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    border: none;
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9em;
    margin: 5px;
}

.pagination {
    justify-content: center;
    margin-top: 30px;
}

.page-item.active .page-link {
    background: #ff9a9e;
    border-color: #ff9a9e;
}

.page-link {
    color: #ff9a9e;
}

.page-link:hover {
    color: #d63384;
}

.cat-search {
    margin-bottom: 15px;
}

.toggle-cats-btn {
    display: block;
    width: 100%;
    text-align: center;
    padding: 8px;
    background: #f8f9fa;
    border: 1px dashed #dee2e6;
    border-radius: 10px;
    margin-top: 10px;
    cursor: pointer;
    transition: background 0.3s;
}

.toggle-cats-btn:hover {
    background: #e9ecef;
}

/* Style for images in diary entries */
.entry-content img {
    max-width: 200px;
    height: auto;
    border-radius: 8px;
    margin: 10px 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
</style>

<div class="diary-container">
    <div class="container">
        <!-- Header -->
        <div class="diary-header text-center">
            <h1 class="mb-3">📖 My Personal Diary</h1>
            <p class="lead mb-0">Your safe space to express thoughts, feelings, and memories ✨</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Search & Filter -->
        <div class="search-bar">
            <form method="GET" class="row g-3">
                <input type="hidden" name="page" value="diary">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="search" 
                           placeholder="🔍 Search entries, tags, or keywords..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="mood">
                        <option value="">All Moods</option>
                        <option value="😊" <?php echo $mood_filter === '😊' ? 'selected' : ''; ?>>😊 Happy</option>
                        <option value="😢" <?php echo $mood_filter === '😢' ? 'selected' : ''; ?>>😢 Sad</option>
                        <option value="😍" <?php echo $mood_filter === '😍' ? 'selected' : ''; ?>>😍 In Love</option>
                        <option value="😴" <?php echo $mood_filter === '😴' ? 'selected' : ''; ?>>😴 Tired</option>
                        <option value="😤" <?php echo $mood_filter === '😤' ? 'selected' : ''; ?>>😤 Frustrated</option>
                        <option value="🤔" <?php echo $mood_filter === '🤔' ? 'selected' : ''; ?>>🤔 Thoughtful</option>
                        <option value="😌" <?php echo $mood_filter === '😌' ? 'selected' : ''; ?>>😌 Peaceful</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-diary w-100">Search</button>
                </div>
            </form>
        </div>

        <!-- Button to show editor -->
        <div class="text-center mb-4">
            <button class="btn btn-diary btn-lg" id="showEditorBtn">
                ✏️ Add New Entry
            </button>
        </div>

        <!-- New Entry Form -->
        <div class="editor-container" id="editorContainer">
            <h3 class="mb-4">✍️ Write New Entry</h3>
            <form method="POST" id="diaryForm">
                <input type="hidden" name="entry_id" id="entry_id">
                
                <div class="row mb-3">
                    <div class="col-md-8">
                        <input type="text" class="form-control" name="title" id="title" 
                               placeholder="📝 Entry title..." required>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="entry_date" id="entry_date" 
                               value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="time" class="form-control" name="entry_time" id="entry_time" 
                               value="<?php echo date('H:i'); ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">💭 How are you feeling?</label>
                    <div class="mood-selector">
                        <div class="mood-option" data-mood="😊">😊 Happy</div>
                        <div class="mood-option" data-mood="😢">😢 Sad</div>
                        <div class="mood-option" data-mood="😍">😍 In Love</div>
                        <div class="mood-option" data-mood="😴">😴 Tired</div>
                        <div class="mood-option" data-mood="😤">😤 Frustrated</div>
                        <div class="mood-option" data-mood="🤔">🤔 Thoughtful</div>
                        <div class="mood-option" data-mood="😌">😌 Peaceful</div>
                    </div>
                    <input type="hidden" name="mood" id="mood">
                </div>

                <?php if (!empty($user_cats)): ?>
                <div class="mb-3">
                    <label class="form-label">🐱 Add cats from your collection:</label>
                    
                    <div class="cat-search">
                        <input type="text" class="form-control" id="catSearchInput" 
                               placeholder="Search cats by name, tags, or notes..."
                               value="<?php echo htmlspecialchars($cat_search); ?>">
                    </div>
                    
                    <div class="cat-gallery" id="catGallery">
                        <?php 
                        $cat_counter = 0;
                        foreach ($filtered_cats as $key => $cat): 
                            $cat_counter++;
                        ?>
                            <img src="<?php echo htmlspecialchars($cat['image_url']); ?>" 
                                 class="cat-thumb" 
                                 onclick="insertCatImage('<?php echo htmlspecialchars($cat['image_url']); ?>', '<?php echo htmlspecialchars($cat['name'] ?? 'Cute Cat'); ?>')"
                                 title="<?php echo htmlspecialchars($cat['name'] ?? 'Cute Cat'); ?>"
                                 <?php if ($cat_counter > $initial_cats_limit) echo 'style="display: none;"'; ?>>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if ($show_more_cats): ?>
                    <button type="button" class="toggle-cats-btn" id="toggleCatsBtn">
                        👀 Show More Cats (<?php echo count($filtered_cats) - $initial_cats_limit; ?> more)
                    </button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">📖 Your thoughts...</label>
                    <div id="editor" contenteditable="true" placeholder="Start writing your diary entry here..."></div>
                    <textarea name="content" id="content" style="display: none;"></textarea>
                </div>

                <div class="mb-3">
                    <input type="text" class="form-control tag-input" name="tags" id="tags" 
                           placeholder="#tags #memories #life (separate with spaces)">
                </div>

                <div class="text-center">
                    <button type="submit" name="save_entry" class="btn btn-diary btn-lg">
                        💾 Save Entry
                    </button>
                    <button type="button" class="btn btn-outline-secondary" onclick="clearForm()">
                        🗑️ Clear
                    </button>
                    <button type="button" class="btn btn-outline-danger" id="cancelButton">
                        ❌ Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- Export Options -->
        <!-- <div class="text-center mb-4">
            <button class="export-btn" onclick="exportDiary('pdf')">📄 Export as PDF</button>
            <button class="export-btn" onclick="exportDiary('txt')">📝 Export as Text</button>
            <button class="export-btn" onclick="exportDiary('json')">💾 Export as JSON</button>
        </div> -->

        <!-- Diary Entries -->
        <h3 class="mb-4">📚 Your Diary Entries (<?php echo count($filtered_entries); ?>)</h3>
        
        <?php if (!empty($paginated_entries)): ?>
            <?php foreach ($paginated_entries as $key => $entry): ?>
                <div class="entry-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="mb-0"><?php echo htmlspecialchars($entry['title']); ?></h5>
                        <div>
                            <button class="btn btn-sm btn-outline-primary" 
                                    onclick="editEntry('<?php echo $key; ?>', <?php echo htmlspecialchars(json_encode($entry)); ?>)">
                                ✏️ Edit
                            </button>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="entry_id" value="<?php echo $key; ?>">
                                <button type="submit" name="delete_entry" 
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this entry?')">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="entry-content mb-3">
                        <?php echo $entry['content']; ?>
                    </div>
                    
                    <div class="entry-meta">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <?php if (!empty($entry['mood'])): ?>
                                <span class="badge bg-light text-dark"><?php echo $entry['mood']; ?></span>
                            <?php endif; ?>
                            
                            <?php if (!empty($entry['tags'])): ?>
                                <?php foreach (explode(' ', $entry['tags']) as $tag): ?>
                                    <?php if (trim($tag)): ?>
                                        <span class="tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <small class="text-muted">
                            📅 <?php echo date('F j, Y', strtotime($entry['entry_date'])); ?> 
                            🕐 <?php echo date('g:i A', strtotime($entry['entry_time'])); ?>
                        </small>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Diary pagination">
                    <ul class="pagination">
                        <?php if ($current_page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=diary&p=<?php echo $current_page - 1; ?>&search=<?php echo urlencode($search); ?>&mood=<?php echo urlencode($mood_filter); ?>">
                                    Previous
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo $i == $current_page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=diary&p=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&mood=<?php echo urlencode($mood_filter); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($current_page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=diary&p=<?php echo $current_page + 1; ?>&search=<?php echo urlencode($search); ?>&mood=<?php echo urlencode($mood_filter); ?>">
                                    Next
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <div style="font-size: 4rem; margin-bottom: 20px;">📖</div>
                <h4>No entries found</h4>
                <p class="text-muted">Start writing your first diary entry above!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Show/hide editor
const editorContainer = document.getElementById('editorContainer');
const showEditorBtn = document.getElementById('showEditorBtn');
const cancelButton = document.getElementById('cancelButton');

showEditorBtn.addEventListener('click', function() {
    editorContainer.style.display = 'block';
    showEditorBtn.style.display = 'none';
    document.getElementById('title').focus();
});

cancelButton.addEventListener('click', function() {
    editorContainer.style.display = 'none';
    showEditorBtn.style.display = 'block';
    clearForm();
});

// Mood selector
document.querySelectorAll('.mood-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.mood-option').forEach(o => o.classList.remove('selected'));
        this.classList.add('selected');
        document.getElementById('mood').value = this.dataset.mood;
    });
});

// Rich text editor functionality
const editor = document.getElementById('editor');
const contentField = document.getElementById('content');

editor.addEventListener('input', function() {
    contentField.value = this.innerHTML;
});

// Insert cat image (smaller size)
function insertCatImage(imageUrl, catName) {
    const img = `<br><img src="${imageUrl}" alt="${catName}" title="${catName}" style="max-width: 200px; height: auto; border-radius: 8px;"><br>`;
    editor.innerHTML += img;
    contentField.value = editor.innerHTML;
}

// Form submission
document.getElementById('diaryForm').addEventListener('submit', function() {
    contentField.value = editor.innerHTML;
});

// Edit entry
function editEntry(entryId, entryData) {
    // Show editor
    editorContainer.style.display = 'block';
    showEditorBtn.style.display = 'none';
    
    // Fill form
    document.getElementById('entry_id').value = entryId;
    document.getElementById('title').value = entryData.title;
    document.getElementById('entry_date').value = entryData.entry_date;
    document.getElementById('entry_time').value = entryData.entry_time;
    document.getElementById('tags').value = entryData.tags || '';
    document.getElementById('mood').value = entryData.mood || '';
    editor.innerHTML = entryData.content;
    contentField.value = entryData.content;
    
    // Select mood
    document.querySelectorAll('.mood-option').forEach(o => o.classList.remove('selected'));
    const moodOption = document.querySelector(`[data-mood="${entryData.mood}"]`);
    if (moodOption) moodOption.classList.add('selected');
    
    // Scroll to form
    editorContainer.scrollIntoView({ behavior: 'smooth' });
}

// Clear form
function clearForm() {
    document.getElementById('diaryForm').reset();
    document.getElementById('entry_id').value = '';
    editor.innerHTML = '';
    contentField.value = '';
    document.querySelectorAll('.mood-option').forEach(o => o.classList.remove('selected'));
}

// Export functions
function exportDiary(format) {
    window.open(`export_diary.php?format=${format}`, '_blank');
}

// Toggle cat gallery expansion
const toggleCatsBtn = document.getElementById('toggleCatsBtn');
if (toggleCatsBtn) {
    toggleCatsBtn.addEventListener('click', function() {
        const gallery = document.getElementById('catGallery');
        const hiddenCats = gallery.querySelectorAll('img[style*="display: none"]');
        
        if (hiddenCats.length > 0) {
            // Show all cats
            hiddenCats.forEach(cat => cat.style.display = '');
            this.textContent = '👆 Show Fewer Cats';
        } else {
            // Hide cats beyond the initial limit
            Array.from(gallery.querySelectorAll('img'))
                .slice(<?php echo $initial_cats_limit; ?>)
                .forEach(cat => cat.style.display = 'none');
            this.textContent = '👀 Show More Cats (<?php echo count($filtered_cats) - $initial_cats_limit; ?> more)';
        }
    });
}

// Cat search functionality
const catSearchInput = document.getElementById('catSearchInput');
if (catSearchInput) {
    catSearchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const allCats = document.querySelectorAll('#catGallery img');
        
        let visible = 0;
        allCats.forEach(cat => {
            const catName = cat.title.toLowerCase();
            const shouldShow = catName.includes(searchTerm);
            cat.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visible++;
        });
        
        // Update the toggle button text
        if (toggleCatsBtn) {
            if (searchTerm) {
                toggleCatsBtn.textContent = `Found ${visible} cats matching "${searchTerm}"`;
            } else {
                toggleCatsBtn.textContent = '👀 Show More Cats (<?php echo count($filtered_cats) - $initial_cats_limit; ?> more)';
            }
        }
    });
}
</script>