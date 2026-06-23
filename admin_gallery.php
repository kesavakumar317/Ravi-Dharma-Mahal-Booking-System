<?php
session_start();
include "db.php";

// Create gallery table if not exists
mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS gallery (
        id INT AUTO_INCREMENT PRIMARY KEY,
        image VARCHAR(255) NOT NULL,
        caption VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

$msg = "";
$error = "";

// HANDLE UPLOAD
if(isset($_POST['upload'])){
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        
        if(in_array(strtolower($ext), $allowed)){
            // Create uploads dir if not exists (redundant but safe)
            if(!is_dir('uploads')) mkdir('uploads', 0777, true);
            
            $filename = "gallery_" . time() . "_" . uniqid() . "." . $ext;
            if(move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $filename)){
                mysqli_query($conn, "INSERT INTO gallery (image, caption) VALUES ('$filename', '$caption')");
                $msg = "Image added to gallery!";
            } else {
                $error = "Failed to move uploaded file.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, WEBP allowed.";
        }
    } else {
        $error = "Please select an image.";
    }
}

// HANDLE DELETE
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    // Get file name to delete from folder too
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM gallery WHERE id=$id"));
    if($row){
        if(file_exists("uploads/".$row['image'])) unlink("uploads/".$row['image']);
        mysqli_query($conn, "DELETE FROM gallery WHERE id=$id");
        header("Location: admin_gallery.php");
        exit;
    }
}

// FETCH GALLERY
$result = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery | Admin</title>
    <style>
        *{box-sizing:border-box;font-family:Segoe UI,system-ui}
        body{margin:0;min-height:100vh;background:#f8fafc}
        
        /* CARD STYLES */
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .card { background: white; padding: 24px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 30px; }
        h2 { margin-top: 0; color: #1f2933; }
        
        /* FORM */
        .input-group { margin-bottom: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; color: #4b5563; }
        input[type="text"], input[type="file"] { width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 10px; }
        button.btn-add { width: 100%; background: #7b2cbf; color: white; padding: 12px; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        button.btn-add:hover { background: #5a189a; }
        
        /* GRID */
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px; }
        .gallery-item { position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); group: }
        .gallery-item img { width: 100%; height: 150px; object-fit: cover; display: block; }
        .gallery-caption { padding: 10px; background: white; font-size: 14px; color: #333; font-weight: 600; text-align: center; }
        .btn-delete {
            position: absolute; top: 10px; right: 10px;
            background: rgba(239, 68, 68, 0.9); color: white;
            width: 30px; height: 30px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; font-size: 14px;
            transition: 0.2s;
        }
        .btn-delete:hover { transform: scale(1.1); background: #dc2626; }
        
        .alert { padding: 12px; border-radius: 10px; margin-bottom: 20px; text-align: center; font-weight: 600; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<?php include "admin_navbar.php"; ?>

<div class="container">
    
    <!-- UPLOAD FORM -->
    <div class="card">
        <h2 data-i18n="admin_gallery_title">Add New Image</h2>
        
        <?php if($msg) echo "<div class='alert success'>$msg</div>"; ?>
        <?php if($error) echo "<div class='alert error'>$error</div>"; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <label>Image (JPG, PNG)</label>
                <input type="file" name="image" required>
            </div>
            <div class="input-group">
                <label>Caption (Title)</label>
                <input type="text" name="caption" placeholder="e.g. Main Hall Entry" required>
            </div>
            <button name="upload" class="btn-add">Upload Image</button>
        </form>
    </div>
    
    <!-- GALLERY LIST -->
    <div class="card">
        <h2 data-i18n="admin_current_gallery">Current Gallery</h2>
        <?php if(mysqli_num_rows($result) == 0): ?>
            <p style="color:#64748b; text-align:center;">No images uploaded yet.</p>
        <?php else: ?>
            <div class="gallery-grid">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="gallery-item">
                    <img src="uploads/<?php echo $row['image']; ?>" alt="Gallery">
                    <a href="?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')"><i class="fa fa-trash"></i></a>
                    <div class="gallery-caption"><?php echo htmlspecialchars($row['caption']); ?></div>
                </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
    
</div>

<?php include "footer.php"; ?>
<script src="assets/js/i18n.js"></script>
</body>
</html>
