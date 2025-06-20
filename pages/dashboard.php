<?php
// Don't include session_start, header, or auth files - they're already loaded by index.php
requireLogin(); // Redirect to login if not logged in

// Get user data from Firebase
$user_data = null;
if (isset($_SESSION['user_id'])) {
    $user_data = $firebase->get('users/' . $_SESSION['user_id']);
}

// Get user's collection count
$collection_count = 0;
$user_collection = $firebase->get('collections/' . $_SESSION['user_id']);
if ($user_collection) {
    $collection_count = count($user_collection);
}

// Get diary entries count
$diary_count = 0;
$user_diary = $firebase->get('diary/' . $_SESSION['user_id']);
if ($user_diary) {
    $diary_count = count($user_diary);
}

// Function to get random cat fact
function getRandomCatFact() {
    $url = 'https://catfact.ninja/fact';
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 second timeout
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $response) {
        $data = json_decode($response, true);
        return $data['fact'] ?? 'Cats are amazing creatures! 🐱';
    }
    
    // Fallback facts if API is unavailable
    $fallback_facts = [
        "Cats spend 70% of their lives sleeping. That's 13-16 hours a day! 😴",
        "A group of cats is called a 'clowder' and a group of kittens is called a 'kindle'. 📚",
        "Cats have over 20 muscles that control their ears! 👂",
        "A cat's hearing is better than a dog's. Cats can hear sounds as high as 64,000 Hz! 🔊",
        "Cats can't taste sweetness due to a genetic defect. 🍭",
        "A cat's brain is biologically more similar to a human brain than it is to a dog's. 🧠",
        "Cats have a third eyelid called a 'haw' that helps protect their eyes. 👁️",
        "The oldest known pet cat was found in a 9,000-year-old grave on the Mediterranean island of Cyprus. 🏺",
        "Cats can rotate their ears 180 degrees! 🔄",
        "A cat's whiskers are roughly as wide as its body, helping them determine if they can fit through spaces. 📏"
    ];
    
    return $fallback_facts[array_rand($fallback_facts)];
}

// Get random cat fact
$cat_fact = getRandomCatFact();
?>

<style>
/* Pink gradient background for the whole page */
body {
    background: linear-gradient(135deg, #ffe6f2 0%, #ffcce0 100%) !important;
    min-height: 100vh;
}

/* Dashboard-specific styles for better visibility */
.jumbotron {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%) !important;
    color: #333333 !important; /* Darker text for contrast */
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.card {
    background-color: #ffffff;
    border: 1px solid #ffcce0;
    box-shadow: 0 2px 8px rgba(255, 154, 158, 0.2);
}

.card-title, .card-text {
    color: #333333;
}

.stat-card {
    background-color: #ffffff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(255, 154, 158, 0.2);
}

.alert-info {
    background-color: #fff0f5;
    color: #d63384;
    border-color: #ffcce0;
}

.text-muted {
    color: #555555 !important;
}

.card-header {
    background-color: #ffebf3 !important;
    border-bottom: 1px solid #ffcce0;
}

.btn-outline-info {
    color: #d63384;
    border-color: #d63384;
}

.btn-outline-info:hover {
    background-color: #d63384;
    color: white;
}
</style>

<div class="row">
    <div class="col-12">
        <div class="jumbotron bg-gradient p-5 rounded">
            <h1 class="display-4">🐱 Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p class="lead">Ready to discover some adorable cats today?</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <div class="display-1 text-primary">🎲</div>
                <h5 class="card-title">Random Cat</h5>
                <p class="card-text">Discover a new cute cat picture and add it to your collection!</p>
                <a href="index.php?page=randomize" class="btn btn-primary">Get Random Cat</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <div class="display-1 text-success">📸</div>
                <h5 class="card-title">My Collection</h5>
                <p class="card-text">You have <strong><?php echo $collection_count; ?></strong> cat pictures saved</p>
                <a href="index.php?page=collection" class="btn btn-success">View Collection</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <div class="display-1 text-warning">📖</div>
                <h5 class="card-title">My Diary</h5>
                <p class="card-text">You have <strong><?php echo $diary_count; ?></strong> diary entries</p>
                <a href="index.php?page=diary" class="btn btn-warning">Open Diary</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">🌟 Quick Stats</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <h3 class="text-primary"><?php echo $collection_count; ?></h3>
                        <p class="text-muted">Cat Pictures Saved</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="text-success"><?php echo $diary_count; ?></h3>
                        <p class="text-muted">Diary Entries</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="text-info"><?php echo date('M d'); ?></h3>
                        <p class="text-muted">Today's Date</p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="text-warning">🐱</h3>
                        <p class="text-muted">Cat Lover</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-info">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="alert-heading">💡 Cat Fact of the Day:</h6>
                    <?php echo htmlspecialchars($cat_fact); ?>
                </div>
                <button class="btn btn-sm btn-outline-info" onclick="getNewFact()" id="refreshBtn">
                    🔄 New Fact
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function getNewFact() {
    const refreshBtn = document.getElementById('refreshBtn');
    refreshBtn.innerHTML = '⏳ Loading...';
    refreshBtn.disabled = true;
    
    // Reload the page to get a new fact
    setTimeout(() => {
        window.location.reload();
    }, 500);
}
</script>