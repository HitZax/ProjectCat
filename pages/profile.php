<?php
requireLogin();

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Get current user data
$user_data = $firebase->get('users/' . $user_id);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // If changing password, validate current password
        if ($new_password || $current_password) {
            if (!password_verify($current_password, $user_data['password'])) {
                $error = 'Current password is incorrect.';
            } elseif ($new_password !== $confirm_password) {
                $error = 'New passwords do not match.';
            } elseif (strlen($new_password) < 6) {
                $error = 'New password must be at least 6 characters long.';
            }
        }
        
        if (!$error) {
            // Check if email is taken by another user
            $all_users = $firebase->get('users');
            $email_taken = false;
            if ($all_users) {
                foreach ($all_users as $key => $user) {
                    if ($key !== $user_id && $user['email'] === $email) {
                        $email_taken = true;
                        break;
                    }
                }
            }
            
            if ($email_taken) {
                $error = 'Email is already taken by another user.';
            } else {
                // Update user data
                $update_data = [
                    'username' => $username,
                    'email' => $email,
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                // Update password if provided
                if ($new_password) {
                    $update_data['password'] = password_hash($new_password, PASSWORD_DEFAULT);
                }
                
                $result = $firebase->update('users/' . $user_id, $update_data);
                
                if ($result !== false) {
                    $_SESSION['username'] = $username; // Update session
                    $user_data = array_merge($user_data, $update_data); // Update local data
                    $message = 'Profile updated successfully! ✨';
                } else {
                    $error = 'Failed to update profile. Please try again.';
                }
            }
        }
    }
}

// Get user statistics
$collection_count = 0;
$diary_count = 0;
$user_collection = $firebase->get('collections/' . $user_id);
$user_diary = $firebase->get('diary/' . $user_id);

if ($user_collection) {
    $collection_count = count($user_collection);
}
if ($user_diary) {
    $diary_count = count($user_diary);
}

$join_date = date('F j, Y', strtotime($user_data['created_at']));
$days_since_join = ceil((time() - strtotime($user_data['created_at'])) / (60 * 60 * 24));
?>

<style>
.profile-container {
    background: linear-gradient(135deg, #ffeef8 0%, #f0e6ff 100%);
    min-height: 100vh;
    padding: 20px 0;
}

.profile-header {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
    color: white;
    padding: 40px;
    border-radius: 20px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(255, 154, 158, 0.3);
    text-align: center;
}

.profile-avatar {
    width: 120px;
    height: 120px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    margin: 0 auto 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.profile-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 30px 0;
}

.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 10px;
}

.form-control {
    border-radius: 10px;
    border: 1px solid #dee2e6;
    padding: 12px 15px;
    margin-bottom: 15px;
}

.form-control:focus {
    border-color: #ff9a9e;
    box-shadow: 0 0 0 0.2rem rgba(255, 154, 158, 0.25);
}

.btn-profile {
    background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 500;
    transition: transform 0.3s;
}

.btn-profile:hover {
    transform: translateY(-2px);
    color: white;
}

.achievement-badge {
    display: inline-block;
    background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
    color: #856404;
    padding: 8px 15px;
    border-radius: 20px;
    margin: 5px;
    font-size: 0.9em;
    font-weight: 500;
}

.editable-field {
    cursor: pointer;
    padding: 8px 12px;
    border: 2px dashed transparent;
    border-radius: 8px;
    transition: all 0.3s;
    display: inline-block;
    min-width: 200px;
}

.editable-field:hover {
    background: #f8f9fa;
    border-color: #ff9a9e;
}

.edit-mode {
    background: #fff;
    border-color: #ff9a9e !important;
}

.edit-icon {
    margin-left: 8px;
    opacity: 0.5;
    font-size: 0.8em;
}

.password-section {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 25px;
    margin-top: 20px;
    display: none;
}

.info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 15px 0;
    padding: 10px 0;
    border-bottom: 1px solid #eee;
}

.save-buttons {
    display: none;
    margin-top: 20px;
    text-align: center;
}
</style>

<div class="profile-container">
    <div class="container">
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                👤
            </div>
            <h1 class="mb-2">Hello, <?php echo htmlspecialchars($user_data['username']); ?>! 🌟</h1>
            <p class="lead mb-0">Cat lover since <?php echo $join_date; ?></p>
            <small>You've been with us for <?php echo $days_since_join; ?> days!</small>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- User Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $collection_count; ?></div>
                <div>🐱 Cats Collected</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $diary_count; ?></div>
                <div>📖 Diary Entries</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $days_since_join; ?></div>
                <div>📅 Days Active</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $collection_count + $diary_count; ?></div>
                <div>✨ Total Activity</div>
            </div>
        </div>

        <!-- Achievements -->
        <div class="profile-card">
            <h4 class="mb-3">🏆 Your Achievements</h4>
            <div class="text-center">
                <?php if ($collection_count >= 1): ?>
                    <span class="achievement-badge">🐱 First Cat Collector</span>
                <?php endif; ?>
                
                <?php if ($collection_count >= 5): ?>
                    <span class="achievement-badge">📸 Cat Photographer</span>
                <?php endif; ?>
                
                <?php if ($collection_count >= 10): ?>
                    <span class="achievement-badge">🏆 Cat Expert</span>
                <?php endif; ?>
                
                <?php if ($diary_count >= 1): ?>
                    <span class="achievement-badge">✍️ First Entry</span>
                <?php endif; ?>
                
                <?php if ($diary_count >= 5): ?>
                    <span class="achievement-badge">📝 Daily Writer</span>
                <?php endif; ?>
                
                <?php if ($diary_count >= 10): ?>
                    <span class="achievement-badge">📚 Storyteller</span>
                <?php endif; ?>
                
                <?php if ($days_since_join >= 7): ?>
                    <span class="achievement-badge">⭐ One Week Strong</span>
                <?php endif; ?>
                
                <?php if ($days_since_join >= 30): ?>
                    <span class="achievement-badge">💎 Monthly Member</span>
                <?php endif; ?>
                
                <?php if ($collection_count >= 20): ?>
                    <span class="achievement-badge">🐾 Cat Master</span>
                <?php endif; ?>

                <?php if ($diary_count >= 20): ?>
                    <span class="achievement-badge">🖋️ Prolific Writer</span>
                <?php endif; ?>

                <?php if ($days_since_join >= 100): ?>
                    <span class="achievement-badge">🏅 100 Days Club</span>
                <?php endif; ?>

                <?php if ($collection_count >= 1 && $diary_count >= 1): ?>
                    <span class="achievement-badge">🌟 All-Rounder</span>
                <?php endif; ?>

                <?php if ($collection_count >= 50): ?>
                    <span class="achievement-badge">👑 Cat Legend</span>
                <?php endif; ?>

                <?php if ($diary_count >= 50): ?>
                    <span class="achievement-badge">📖 Diary Legend</span>
                <?php endif; ?>
                
                <?php if ($collection_count == 0 && $diary_count == 0): ?>
                    <p class="text-muted">Start collecting cats and writing diary entries to unlock achievements! 🌟</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="profile-card">
            <h4 class="mb-4">✏️ Profile Information</h4>
            
            <form method="POST" id="profileForm">
                <!-- Username Field -->
                <div class="info-row">
                    <div>
                        <strong>👤 Username:</strong>
                        <span class="editable-field" id="username-display" onclick="editField('username')">
                            <?php echo htmlspecialchars($user_data['username']); ?>
                            <span class="edit-icon">✏️</span>
                        </span>
                        <input type="text" class="form-control edit-mode" id="username-input" name="username" 
                               value="<?php echo htmlspecialchars($user_data['username']); ?>" style="display: none;" required>
                    </div>
                </div>

                <!-- Email Field -->
                <div class="info-row">
                    <div>
                        <strong>📧 Email:</strong>
                        <span class="editable-field" id="email-display" onclick="editField('email')">
                            <?php echo htmlspecialchars($user_data['email']); ?>
                            <span class="edit-icon">✏️</span>
                        </span>
                        <input type="email" class="form-control edit-mode" id="email-input" name="email" 
                               value="<?php echo htmlspecialchars($user_data['email']); ?>" style="display: none;" required>
                    </div>
                </div>

                <!-- Password Section -->
                <div class="info-row">
                    <div>
                        <strong>🔐 Password:</strong>
                        <span class="editable-field" onclick="togglePasswordSection()">
                            ••••••••••
                            <span class="edit-icon">✏️</span>
                        </span>
                    </div>
                </div>

                <div class="password-section" id="passwordSection">
                    <h5 class="mb-3">🔐 Change Password</h5>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" name="current_password" 
                                   placeholder="Enter current password">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control" name="new_password" 
                                   placeholder="Enter new password">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" name="confirm_password" 
                                   placeholder="Confirm new password">
                        </div>
                    </div>
                </div>

                <div class="save-buttons" id="saveButtons">
                    <button type="submit" name="update_profile" class="btn btn-profile">
                        💾 Save Changes
                    </button>
                    <button type="button" class="btn btn-outline-secondary ms-2" onclick="cancelEdit()">
                        ❌ Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- Account Information -->
        <div class="profile-card">
            <h4 class="mb-3">ℹ️ Account Information</h4>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Joined On:</strong> <?php echo $join_date; ?></p>
                    <p><strong>Last Updated:</strong> 
                        <?php 
                        if (isset($user_data['updated_at'])) {
                            echo date('F j, Y g:i A', strtotime($user_data['updated_at']));
                        } else {
                            echo 'Never';
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let editingFields = [];

function editField(fieldName) {
    const display = document.getElementById(fieldName + '-display');
    const input = document.getElementById(fieldName + '-input');
    
    display.style.display = 'none';
    input.style.display = 'inline-block';
    input.focus();
    
    if (!editingFields.includes(fieldName)) {
        editingFields.push(fieldName);
    }
    
    showSaveButtons();
}

function togglePasswordSection() {
    const passwordSection = document.getElementById('passwordSection');
    const isVisible = passwordSection.style.display === 'block';
    
    if (isVisible) {
        passwordSection.style.display = 'none';
        editingFields = editingFields.filter(field => field !== 'password');
    } else {
        passwordSection.style.display = 'block';
        editingFields.push('password');
    }
    
    if (editingFields.length > 0) {
        showSaveButtons();
    } else {
        hideSaveButtons();
    }
}

function showSaveButtons() {
    document.getElementById('saveButtons').style.display = 'block';
}

function hideSaveButtons() {
    document.getElementById('saveButtons').style.display = 'none';
}

function cancelEdit() {
    // Reset all fields
    editingFields.forEach(fieldName => {
        if (fieldName === 'password') {
            document.getElementById('passwordSection').style.display = 'none';
        } else {
            const display = document.getElementById(fieldName + '-display');
            const input = document.getElementById(fieldName + '-input');
            
            display.style.display = 'inline-block';
            input.style.display = 'none';
            
            // Reset input value to original
            input.value = input.defaultValue;
        }
    });
    
    // Clear password fields
    document.querySelectorAll('input[type="password"]').forEach(field => {
        field.value = '';
    });
    
    editingFields = [];
    hideSaveButtons();
}

// Allow Enter key to save changes
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && editingFields.length > 0) {
        document.querySelector('button[name="update_profile"]').click();
    }
    
    if (e.key === 'Escape') {
        cancelEdit();
    }
});
</script>