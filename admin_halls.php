<?php
session_start();
include "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: admin_login.php");
    exit;
}

$msg = "";

/* HANDLE ADD HALL */
if(isset($_POST['save'])){
    $name  = $_POST['name'];
    $desc  = $_POST['desc'];
    $cap   = $_POST['cap'];
    $price = $_POST['price'];

    // Image Upload
    $image = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if(in_array(strtolower($ext), $allowed)){
            $image = time() . "_" . uniqid() . "." . $ext;
            if(!is_dir('uploads')) mkdir('uploads', 0777, true);
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
        }
    }

    mysqli_query($conn,"INSERT INTO halls(hall_name,description,capacity,price_per_day,image)
    VALUES('$name','$desc','$cap','$price','$image')");

    $msg = "Hall Added Successfully";
}

/* HANDLE DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $img = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM halls WHERE hall_id=$id"));
    if($img['image'] && file_exists("uploads/".$img['image'])) unlink("uploads/".$img['image']);
    mysqli_query($conn,"DELETE FROM halls WHERE hall_id=$id");
    header("Location: admin_halls.php");
    exit;
}

$result = mysqli_query($conn,"SELECT * FROM halls ORDER BY hall_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Halls | Admin</title>
<style>
    *{box-sizing:border-box;font-family:Segoe UI,system-ui}
    body{background:#f8fafc;margin:0;}
    
    .container { max-width: 1200px; margin: 30px auto; padding: 20px; display: grid; grid-template-columns: 1fr; gap: 40px; }
    @media(min-width: 900px) {
        .container { grid-template-columns: 350px 1fr; }
    }

    .card { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); height: fit-content; }
    h2 { margin-top: 0; color: #1f2933; font-size: 20px; margin-bottom: 20px; }

    /* Form Styles */
    .input-grp { margin-bottom: 15px; }
    .input-grp label { display: block; font-weight: 600; margin-bottom: 5px; color: #4b5563; font-size: 14px; }
    .input-grp input, .input-grp textarea { width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 14px; }
    .input-grp textarea { height: 80px; resize: none; }
    .btn-submit { width: 100%; padding: 12px; background: #7b2cbf; color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.2s; }
    .btn-submit:hover { background: #5a189a; }

    /* Alert */
    .alert { padding: 10px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 15px; font-size: 14px; text-align: center; }

    /* Table Styles */
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; padding: 12px; background: #f1e8ff; color: #5a189a; font-size: 14px; }
    td { padding: 12px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 14px; }
    .btn-action { padding: 6px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-block; margin-right: 4px; }
    .btn-edit { background: #e0e7ff; color: #3730a3; }
    .btn-del { background: #fee2e2; color: #991b1b; }
</style>
</head>

<body>

<?php include "admin_navbar.php"; ?>

<div class="container">
    
    <!-- ADD HALL FORM -->
    <div class="card">
        <h2 data-i18n="admin_add_new_hall">Add New Hall</h2>
        <?php if($msg) echo "<div class='alert'>$msg</div>"; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="input-grp">
                <label data-i18n="admin_hall_name">Hall Name</label>
                <input name="name" required placeholder="e.g. Grand Ballroom">
            </div>
            <div class="input-grp">
                <label data-i18n="admin_hall_desc">Description</label>
                <textarea name="desc" required placeholder="Features..."></textarea>
            </div>
            <div class="input-grp">
                <label data-i18n="admin_seating">Capacity</label>
                <input type="number" name="cap" required placeholder="e.g. 500">
            </div>
            <div class="input-grp">
                <label data-i18n="admin_price_per_day">Price (₹)</label>
                <input type="number" name="price" required placeholder="e.g. 50000">
            </div>
            <div class="input-grp">
                <label>Hall Image</label>
                <input type="file" name="image" accept="image/*" required>
            </div>
            <button name="save" class="btn-submit" data-i18n="admin_save_hall">Save Hall</button>
        </form>
    </div>

    <!-- MANAGE HALLS TABLE -->
    <div class="card" style="overflow-x:auto;">
        <h2 data-i18n="admin_manage_halls">Existing Halls</h2>
        <table>
            <thead>
                <tr>
                    <th style="width:80px">Image</th>
                    <th>Details</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row=mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td>
                    <?php if($row['image']){ ?>
                        <img src="uploads/<?php echo $row['image']; ?>" style="width:60px;height:40px;object-fit:cover;border-radius:6px;">
                    <?php } else { echo "-"; } ?>
                </td>
                <td>
                    <div style="font-weight:700;color:#1f2933"><?php echo htmlspecialchars($row['hall_name']); ?></div>
                    <div style="font-size:12px;color:#64748b">Cap: <?php echo htmlspecialchars($row['capacity']); ?></div>
                </td>
                <td style="font-weight:700;color:#7b2cbf">₹<?php echo number_format($row['price_per_day']); ?></td>
                <td>
                    <a href="admin_edit_hall.php?id=<?php echo $row['hall_id']; ?>" class="btn-action btn-edit"><i class="fa fa-pen"></i></a>
                    <a href="?delete=<?php echo $row['hall_id']; ?>" class="btn-action btn-del" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<?php include "footer.php"; ?>
<script src="assets/js/i18n.js"></script>
</body>
</html>
