<?php
requireLogin();

$user_id = $_SESSION['user_id'];
$cats = $firebase->get('collections/' . $user_id);

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_cat'])) {
    $cat_key = $_POST['cat_key'];
    $result = $firebase->delete('collections/' . $user_id . '/' . $cat_key);
    if ($result !== false) {
        header('Location: index.php?page=collection');
        exit();
    }
}
?>

<style>
/* Pink gradient background for the whole page */
.collection-container {
    background: linear-gradient(135deg, #ffe6f2 0%, #ffcce0 100%);
    min-height: 100vh;
    padding: 20px 0;
}

.collection-header {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    color: #333333;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.cat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.cat-card {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
    background-color: #ffffff;
}

.cat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.cat-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}

.cat-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    color: white;
    padding: 15px;
    transform: translateY(100%);
    transition: transform 0.3s;
}

.cat-card:hover .cat-overlay {
    transform: translateY(0);
}

.modal-body img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
}

.breed-badge {
    background: linear-gradient(45deg, #ff9a9e, #fecfef);
    color: #333333;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.8em;
    margin: 2px;
    display: inline-block;
    font-weight: bold;
}

.trait-item {
    background: #fff0f5;
    border-radius: 8px;
    padding: 8px;
    margin: 5px 0;
    border-left: 4px solid #d63384;
}

.empty-collection {
    text-align: center;
    padding: 60px 20px;
    color: #d63384;
    background-color: rgba(255, 255, 255, 0.7);
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.empty-collection .empty-icon {
    font-size: 4rem;
    margin-bottom: 20px;
}

.btn-primary {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    border-color: #ffcce0;
    color: #333333;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #ff9a9e 0%, #ff758c 100%);
    border-color: #ff758c;
    color: white;
}

.btn-success {
    background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
    border: none;
}

.btn-danger {
    background: linear-gradient(135deg, #ff5858 0%, #f09819 100%);
    border: none;
}

.alert-info {
    background-color: #fff0f5;
    color: #d63384;
    border-color: #ffcce0;
}

.search-bar {
    background-color: white;
    border-radius: 15px;
    padding: 15px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(255, 154, 158, 0.2);
}
</style>

<div class="collection-container">
    <div class="container">
        <div class="collection-header">
            <div class="d-flex justify-content-between align-items-center">
                <h1>📸 My Cat Collection</h1>
                <div>
                    <a href="index.php?page=randomize" class="btn btn-primary">
                        🎲 Add More Cats
                    </a>
                    <a href="index.php?page=dashboard" class="btn btn-outline-secondary">
                        🏠 Dashboard
                    </a>
                </div>
            </div>
            <?php if ($cats && count($cats) > 0): ?>
                <p class="lead mt-2 mb-0">You have <strong><?php echo count($cats); ?></strong> adorable cats in your collection</p>
            <?php endif; ?>
        </div>

        <?php if (isset($_GET['search'])): ?>
            <div class="search-bar">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="page" value="collection">
                    <div class="col-md-8">
                        <input type="text" class="form-control" name="search" 
                            placeholder="🔍 Search by breed, traits, or origin..." 
                            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                        <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
                            <a href="index.php?page=collection" class="btn btn-link w-100">Clear Search</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($cats && count($cats) > 0): ?>
            <div class="cat-grid">
                <?php foreach ($cats as $key => $cat): ?>
                    <div class="cat-card" data-bs-toggle="modal" data-bs-target="#catModal<?php echo $key; ?>">
                        <img src="<?php echo htmlspecialchars($cat['image_url']); ?>" 
                            alt="Cat from collection" 
                            loading="lazy">
                        <div class="cat-overlay">
                            <h6 class="mb-1">
                                <?php 
                                if (!empty($cat['breeds']) && isset($cat['breeds'][0]['name'])) {
                                    echo htmlspecialchars($cat['breeds'][0]['name']);
                                } else {
                                    echo 'Beautiful Cat';
                                }
                                ?>
                            </h6>
                            <small>Saved on <?php echo date('M d, Y', strtotime($cat['saved_at'])); ?></small>
                        </div>
                    </div>

                    <!-- Modal for each cat -->
                    <div class="modal fade" id="catModal<?php echo $key; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        🐱 
                                        <?php 
                                        if (!empty($cat['breeds']) && isset($cat['breeds'][0]['name'])) {
                                            echo htmlspecialchars($cat['breeds'][0]['name']);
                                        } else {
                                            echo 'Cat Details';
                                        }
                                        ?>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <img src="<?php echo htmlspecialchars($cat['image_url']); ?>" 
                                                alt="Cat" class="img-fluid mb-3">
                                            
                                            <div class="d-grid gap-2">
                                                <a href="<?php echo htmlspecialchars($cat['image_url']); ?>" 
                                                download="cat_<?php echo $key; ?>.jpg" 
                                                class="btn btn-success">
                                                    📥 Download Image
                                                </a>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="cat_key" value="<?php echo $key; ?>">
                                                    <button type="submit" name="delete_cat" 
                                                            class="btn btn-danger w-100"
                                                            onclick="return confirm('Are you sure you want to remove this cat from your collection?')">
                                                        🗑️ Remove from Collection
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <?php if (!empty($cat['breeds'])): ?>
                                                <?php foreach ($cat['breeds'] as $breed): ?>
                                                    <div class="breed-badge">
                                                        <?php echo htmlspecialchars($breed['name']); ?>
                                                    </div>
                                                    
                                                    <div class="mt-3">
                                                        <h6>Breed Information:</h6>
                                                        
                                                        <?php if (!empty($breed['origin'])): ?>
                                                            <div class="trait-item">
                                                                <strong>Origin:</strong> <?php echo htmlspecialchars($breed['origin']); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($breed['temperament'])): ?>
                                                            <div class="trait-item">
                                                                <strong>Temperament:</strong> <?php echo htmlspecialchars($breed['temperament']); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($breed['life_span'])): ?>
                                                            <div class="trait-item">
                                                                <strong>Life Span:</strong> <?php echo htmlspecialchars($breed['life_span']); ?> years
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($breed['weight']['metric'])): ?>
                                                            <div class="trait-item">
                                                                <strong>Weight:</strong> <?php echo htmlspecialchars($breed['weight']['metric']); ?> kg
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($breed['description'])): ?>
                                                            <div class="trait-item">
                                                                <strong>Description:</strong> 
                                                                <p class="mb-0 mt-1"><?php echo htmlspecialchars($breed['description']); ?></p>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <h6 class="mt-3">Personality Traits:</h6>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <?php if (isset($breed['energy_level'])): ?>
                                                                    <small><strong>Energy:</strong> <?php echo str_repeat('⭐', $breed['energy_level']); ?></small><br>
                                                                <?php endif; ?>
                                                                <?php if (isset($breed['affection_level'])): ?>
                                                                    <small><strong>Affection:</strong> <?php echo str_repeat('❤️', $breed['affection_level']); ?></small><br>
                                                                <?php endif; ?>
                                                                <?php if (isset($breed['intelligence'])): ?>
                                                                    <small><strong>Intelligence:</strong> <?php echo str_repeat('🧠', $breed['intelligence']); ?></small>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="col-6">
                                                                <?php if (isset($breed['playfulness'])): ?>
                                                                    <small><strong>Playfulness:</strong> <?php echo str_repeat('🎾', $breed['playfulness']); ?></small><br>
                                                                <?php endif; ?>
                                                                <?php if (isset($breed['child_friendly'])): ?>
                                                                    <small><strong>Child Friendly:</strong> <?php echo str_repeat('👶', $breed['child_friendly']); ?></small><br>
                                                                <?php endif; ?>
                                                                <?php if (isset($breed['dog_friendly'])): ?>
                                                                    <small><strong>Dog Friendly:</strong> <?php echo str_repeat('🐕', $breed['dog_friendly']); ?></small>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($cat['fact'])): ?>
                                                <div class="alert alert-info mt-3">
                                                    <h6>🔍 Fun Fact:</h6>
                                                    <p class="mb-0"><?php echo htmlspecialchars($cat['fact']); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <div class="mt-3">
                                                <small class="text-muted">
                                                    <strong>Saved:</strong> <?php echo date('F j, Y \a\t g:i A', strtotime($cat['saved_at'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-collection">
                <div class="empty-icon">🐱</div>
                <h3>Your collection is empty</h3>
                <p>Start building your cat collection by discovering some amazing cats!</p>
                <a href="index.php?page=randomize" class="btn btn-primary btn-lg">
                    🎲 Get Your First Cat
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>