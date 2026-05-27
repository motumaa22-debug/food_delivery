<?php
session_start();
require_once 'php/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Handle profile image upload
if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
    $target_dir = "uploads/avatars/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    
    $imageFileType = strtolower(pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION));
    $new_filename = "user_" . $user_id . "_" . time() . "." . $imageFileType;
    $target_file = $target_dir . $new_filename;
    
    $check = getimagesize($_FILES["profile_image"]["tmp_name"]);
    if ($check !== false) {
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowed_types)) {
            if ($_FILES["profile_image"]["size"] < 5000000) {
                if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
                    $stmt = $pdo->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
                    $stmt->execute([$new_filename, $user_id]);
                    $_SESSION['success'] = "Profile picture updated successfully!";
                    // Refresh user data
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch();
                } else {
                    $_SESSION['error'] = "Error uploading file.";
                }
            } else {
                $_SESSION['error'] = "File too large. Max 5MB.";
            }
        } else {
            $_SESSION['error'] = "Only JPG, PNG, GIF files allowed.";
        }
    } else {
        $_SESSION['error'] = "File is not an image.";
    }
}

// Update profile information
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['name'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
    $stmt->execute([$name, $email, $phone, $user_id]);
    
    $_SESSION['full_name'] = $name;
    $_SESSION['success'] = "Profile updated successfully!";
    
    // Refresh user data
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
}

// Get current profile image
$profile_image_path = "Asset/Images/default-avatar.png";
if (!empty($user['profile_image']) && file_exists("uploads/avatars/" . $user['profile_image'])) {
    $profile_image_path = "uploads/avatars/" . $user['profile_image'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Hara Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="Asset/Css/style.css">
</head>
<body>
    <?php include('Includes/header.php'); ?>
    
    <section class="profile-section">
        <div class="container">
            <div class="profile-container">
                <div class="profile-sidebar">
                    <div class="user-info">
                        <div class="user-avatar">
                            <img src="<?php echo $profile_image_path; ?>" alt="Profile Picture" class="profile-picture" id="sidebar-avatar">
                        </div>
                        <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                        <p><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <nav class="profile-nav">
                        <a href="profile.php" class="nav-item active"><i class="fas fa-user"></i> Profile</a>
                        <a href="orders.php" class="nav-item"><i class="fas fa-receipt"></i> My Orders</a>
                        <a href="logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </nav>
                </div>
                
                <div class="profile-content">
                    <h2>My Profile</h2>
                    
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>
                    
                    <!-- Profile Image Upload -->
                    <div class="profile-image-section">
                        <h3>Profile Picture</h3>
                        <div class="current-avatar">
                            <img src="<?php echo $profile_image_path; ?>" alt="Profile Picture" id="profile-pic-preview" class="profile-avatar-large">
                        </div>
                        
                        <form action="profile.php" method="post" enctype="multipart/form-data" class="image-upload-form">
                            <div class="file-input-group">
                                <input type="file" name="profile_image" id="profile_image" accept=".jpg,.jpeg,.png,.gif" class="file-input">
                                <label for="profile_image" class="file-label">
                                    <i class="fas fa-cloud-upload-alt"></i> Choose Photo
                                </label>
                                <div class="file-hint">JPG, PNG, GIF - Max 5MB</div>
                            </div>
                            <button type="submit" class="btn btn-secondary">Update Picture</button>
                        </form>
                    </div>
                    
                    <!-- Profile Information Form -->
                    <form method="POST" class="profile-form">
                        <h3>Personal Information</h3>
                        
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+251 ___ ______">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <style>
    .profile-section { padding: 40px 0; min-height: 70vh; }
    .profile-container { display: grid; grid-template-columns: 300px 1fr; gap: 40px; }
    .profile-sidebar, .profile-content { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .user-avatar { text-align: center; margin-bottom: 20px; }
    .profile-picture { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #E85D04; }
    .profile-avatar-large { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #E85D04; }
    .user-info h3 { text-align: center; margin: 0 0 5px 0; color: #2c3e50; }
    .user-info p { text-align: center; color: #7f8c8d; margin: 0; }
    .profile-nav { margin-top: 30px; }
    .nav-item { display: flex; align-items: center; gap: 10px; padding: 15px; color: #2c3e50; text-decoration: none; border-radius: 8px; margin-bottom: 5px; }
    .nav-item:hover { background: #f8f9fa; }
    .nav-item.active { background: #E85D04; color: white; }
    .alert-success { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    .alert-error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
    .profile-image-section { margin-bottom: 30px; padding-bottom: 30px; border-bottom: 1px solid #eee; text-align: center; }
    .profile-image-section h3 { margin-bottom: 20px; color: #2c3e50; }
    .current-avatar { margin-bottom: 20px; }
    .image-upload-form { max-width: 300px; margin: 0 auto; }
    .file-input-group { margin-bottom: 15px; }
    .file-input { display: none; }
    .file-label { display: block; padding: 12px 20px; background: #f8f9fa; border: 2px dashed #dee2e6; border-radius: 8px; cursor: pointer; color: #6c757d; transition: all 0.3s; margin-bottom: 10px; }
    .file-label:hover { background: #e9ecef; border-color: #E85D04; color: #E85D04; }
    .file-hint { font-size: 12px; color: #6c757d; text-align: center; }
    .btn-secondary { background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; width: 100%; }
    .btn-secondary:hover { background: #5a6268; }
    .btn-primary { background: #E85D04; color: white; border: none; padding: 12px 30px; border-radius: 6px; cursor: pointer; font-size: 16px; }
    .btn-primary:hover { background: #d35400; }
    .profile-form h3 { margin-bottom: 20px; color: #2c3e50; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50; }
    .form-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; box-sizing: border-box; }
    .form-group input:focus { outline: none; border-color: #E85D04; }
    </style>

    <script>
    document.getElementById('profile_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const fileLabel = document.querySelector('.file-label');
        if (file) {
            fileLabel.innerHTML = '<i class="fas fa-check"></i> ' + file.name;
            fileLabel.style.borderColor = '#28a745';
            fileLabel.style.color = '#28a745';
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profile-pic-preview').src = e.target.result;
                document.getElementById('sidebar-avatar').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
    </script>
</body>
</html>