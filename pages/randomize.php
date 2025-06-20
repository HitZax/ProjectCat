<?php
requireLogin();

$message = '';
$cat_data = null;

// Function to get random cat from API
function getRandomCat() {
    $api_key = 'live_hvUxE5VZmXmZMZwC1ADtYf8t5XLOO3nvBIzR3H40OTDhpZytwS1dGb1JZuT0dFIq';
    $url = 'https://api.thecatapi.com/v1/images/search?limit=1&has_breeds=1&api_key=' . $api_key;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'x-api-key: ' . $api_key
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($response, true);
}

// Function to get cat facts
function getCatFact() {
    $url = 'https://catfact.ninja/fact';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($response, true);
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['get_cat'])) {
        $cat_data = getRandomCat();
        if ($cat_data && !empty($cat_data)) {
            $cat_data = $cat_data[0];
            $cat_fact = getCatFact();
            if ($cat_fact) {
                $cat_data['fact'] = $cat_fact['fact'];
            }
        }
    } elseif (isset($_POST['save']) && isset($_POST['cat_data'])) {
        $cat_info = json_decode($_POST['cat_data'], true);
        $save_data = [
            'image_url' => $cat_info['url'],
            'cat_id' => $cat_info['id'],
            'breeds' => $cat_info['breeds'] ?? [],
            'fact' => $cat_info['fact'] ?? '',
            'saved_at' => date('Y-m-d H:i:s')
        ];
        
        $result = $firebase->insert('collections/' . $_SESSION['user_id'], $save_data);
        if ($result) {
            $message = 'Cat saved to your collection! 🐱';
        } else {
            $message = 'Failed to save cat. Please try again.';
        }
    }
}
?>

<style>
.spin-wheel {
    width: 200px;
    height: 200px;
    border: 10px solid #007bff;
    border-radius: 50%;
    border-top: 10px solid #28a745;
    border-right: 10px solid #ffc107;
    border-bottom: 10px solid #dc3545;
    border-left: 10px solid #17a2b8;
    animation: spin 2s linear infinite;
    margin: 20px auto;
    display: none;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.cat-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 20px;
    color: white;
    margin: 20px 0;
}

.cat-image {
    max-width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.breed-info {
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    padding: 15px;
    margin: 10px 0;
}

.cat-fact {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 10px;
    padding: 15px;
    margin: 15px 0;
    color: #856404;
}

.btn-spin {
    background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
    border: none;
    color: white;
    padding: 15px 30px;
    font-size: 18px;
    border-radius: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: transform 0.3s;
}

.btn-spin:hover {
    transform: translateY(-2px);
    color: white;
}
</style>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="text-center">
            <h1 class="mb-4">🎲 Random Cat Generator</h1>
            <p class="lead">Spin the wheel to discover amazing cats from around the world!</p>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <form method="POST" id="catForm">
                <button type="submit" name="get_cat" class="btn btn-spin btn-lg" onclick="showSpinner()">
                    🎰 Spin for Random Cat!
                </button>
            </form>
            
            <div class="spin-wheel" id="spinner"></div>
        </div>
        
        <?php if ($cat_data): ?>
            <div class="cat-container mt-4" id="catResult" style="display: none;">
                <div class="row">
                    <div class="col-md-6">
                        <img src="<?php echo htmlspecialchars($cat_data['url']); ?>" 
                             alt="Random Cat" class="cat-image mb-3">
                    </div>
                    <div class="col-md-6">
                        <h3>🐱 Meet Your New Cat Friend!</h3>
                        
                        <?php if (!empty($cat_data['breeds'])): ?>
                            <?php foreach ($cat_data['breeds'] as $breed): ?>
                                <div class="breed-info">
                                    <h4><?php echo htmlspecialchars($breed['name']); ?></h4>
                                    <p><strong>Origin:</strong> <?php echo htmlspecialchars($breed['origin'] ?? 'Unknown'); ?></p>
                                    <p><strong>Temperament:</strong> <?php echo htmlspecialchars($breed['temperament'] ?? 'Not specified'); ?></p>
                                    <p><strong>Life Span:</strong> <?php echo htmlspecialchars($breed['life_span'] ?? 'Unknown'); ?> years</p>
                                    <p><strong>Weight:</strong> <?php echo htmlspecialchars($breed['weight']['metric'] ?? 'Unknown'); ?> kg</p>
                                    
                                    <?php if (!empty($breed['description'])): ?>
                                        <p><strong>Description:</strong> <?php echo htmlspecialchars($breed['description']); ?></p>
                                    <?php endif; ?>
                                    
                                    <div class="row mt-3">
                                        <div class="col-6">
                                            <small><strong>Energy Level:</strong> <?php echo str_repeat('⭐', $breed['energy_level'] ?? 0); ?></small><br>
                                            <small><strong>Affection Level:</strong> <?php echo str_repeat('❤️', $breed['affection_level'] ?? 0); ?></small><br>
                                            <small><strong>Intelligence:</strong> <?php echo str_repeat('🧠', $breed['intelligence'] ?? 0); ?></small>
                                        </div>
                                        <div class="col-6">
                                            <small><strong>Playfulness:</strong> <?php echo str_repeat('🎾', $breed['playfulness'] ?? 0); ?></small><br>
                                            <small><strong>Child Friendly:</strong> <?php echo str_repeat('👶', $breed['child_friendly'] ?? 0); ?></small><br>
                                            <small><strong>Dog Friendly:</strong> <?php echo str_repeat('🐕', $breed['dog_friendly'] ?? 0); ?></small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="breed-info">
                                <h4>Mixed Breed Cat</h4>
                                <p>This beautiful cat doesn't have specific breed information, but that makes them unique! 🌟</p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($cat_data['fact'])): ?>
                            <div class="cat-fact">
                                <h5>🔍 Fun Cat Fact:</h5>
                                <p><?php echo htmlspecialchars($cat_data['fact']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" class="mt-3">
                            <input type="hidden" name="cat_data" value="<?php echo htmlspecialchars(json_encode($cat_data)); ?>">
                            <button type="submit" name="save" class="btn btn-success btn-lg">
                                💾 Save to My Collection
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="index.php?page=collection" class="btn btn-outline-primary">
                📸 View My Collection
            </a>
            <a href="index.php?page=dashboard" class="btn btn-outline-secondary">
                🏠 Back to Dashboard
            </a>
        </div>
    </div>
</div>

<script>
function showSpinner() {
    document.getElementById('spinner').style.display = 'block';
    document.getElementById('catResult').style.display = 'none';
    
    // Hide spinner and show result after 3 seconds
    setTimeout(function() {
        document.getElementById('spinner').style.display = 'none';
        setTimeout(function() {
            const result = document.getElementById('catResult');
            if (result) {
                result.style.display = 'block';
                result.scrollIntoView({ behavior: 'smooth' });
            }
        }, 500);
    }, 3000);
}

// Auto-show result if cat data exists (after form submission)
<?php if ($cat_data): ?>
    setTimeout(function() {
        const result = document.getElementById('catResult');
        if (result) {
            result.style.display = 'block';
        }
    }, 100);
<?php endif; ?>
</script>