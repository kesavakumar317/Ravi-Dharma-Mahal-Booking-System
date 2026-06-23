<?php
session_start();
include "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: admin_login.php");
    exit;
}

$id = $_GET['id'];
$hall = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM hall WHERE hall_id=$id"));
$msg = "";

if(isset($_POST['update'])){
    $name = $_POST['hall_name'];
    $desc = $_POST['description'];
    $cap  = $_POST['capacity'];
    $price= $_POST['price'];
    $loc  = $_POST['location'];

    // Image update (optional)
    if($_FILES['image']['name']){
        $imgName = $_FILES['image']['name'];
        $tmp     = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp,"uploads/".$imgName);

        mysqli_query($conn,"
            UPDATE hall SET
            hall_name='$name',
            description='$desc',
            capacity='$cap',
            price_per_day='$price',
            location='$loc',
            image='$imgName'
            WHERE hall_id=$id
        ");
    } else {
        mysqli_query($conn,"
            UPDATE hall SET
            hall_name='$name',
            description='$desc',
            capacity='$cap',
            price_per_day='$price',
            location='$loc'
            WHERE hall_id=$id
        ");
    }

    $msg = "Hall updated successfully";
    // Refresh data
    $hall = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM hall WHERE hall_id=$id"));
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Hall | Admin</title>

<style>
*{box-sizing:border-box;font-family:Segoe UI}
body{margin:0;background:#f8fafc}
.wrap{max-width:600px;margin:50px auto;padding:20px}
.card{
    background:#fff;padding:40px;border-radius:24px;
    box-shadow:0 20px 50px rgba(0,0,0,.1);
}
h2 {
    text-align:center;
    color:#1f2933;
    margin-bottom:24px;
}
input,textarea{
    width:100%;padding:14px;margin:10px 0;
    border:1px solid #d1d5db;border-radius:12px;
    font-size:15px;
}
input:focus, textarea:focus {
    outline:none;
    border-color:#7b2cbf;
}
button{
    width:100%;padding:16px;
    background:#7b2cbf;color:#fff;
    border:0;border-radius:14px;font-weight:700;
    font-size:16px;margin-top:10px;
    cursor:pointer;
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
}
button:hover{
    background:#5a189a;
    transform: translateY(-2px);
    box-shadow:0 14px 28px rgba(123,44,191,.22);
}
img{width:100%;border-radius:12px;margin:10px 0;max-height:200px;object-fit:cover;}
.msg{
    background:#dcfce7;color:#166534;
    padding:12px;border-radius:12px;
    margin-bottom:20px;text-align:center;
    font-weight:600;
}
</style>
</head>

<body>

<?php include "admin_navbar.php"; ?>

<div class="wrap">
<div class="card">
    <h2 data-i18n="admin_edit_title">Edit Hall</h2>

    <?php if($msg) echo "<div class='msg' data-i18n='admin_hall_updated'>$msg</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <label style="font-weight:600;font-size:14px;color:#64748b;display:block;margin-top:10px">Hall Name</label>
        <input name="hall_name" value="<?php echo htmlspecialchars($hall['hall_name']); ?>" required>

        <label style="font-weight:600;font-size:14px;color:#64748b;display:block;margin-top:10px">Description</label>
        <textarea name="description" rows="4"><?php echo htmlspecialchars($hall['description']); ?></textarea>

        <label style="font-weight:600;font-size:14px;color:#64748b;display:block;margin-top:10px">Capacity</label>
        <input name="capacity" value="<?php echo htmlspecialchars($hall['capacity']); ?>" required>

        <label style="font-weight:600;font-size:14px;color:#64748b;display:block;margin-top:10px">Price per Day</label>
        <input name="price" value="<?php echo htmlspecialchars($hall['price_per_day']); ?>" required>

        <label style="font-weight:600;font-size:14px;color:#64748b;display:block;margin-top:10px">Location</label>
        <input name="location" value="<?php echo htmlspecialchars($hall['location']); ?>">

        <label style="font-weight:600;font-size:14px;color:#64748b;display:block;margin-top:10px">Current Image</label>
        <?php if($hall['image']){ ?>
            <img src="uploads/<?php echo $hall['image']; ?>">
        <?php } else { echo "<p>No image</p>"; } ?>

        <label style="font-weight:600;font-size:14px;color:#64748b;display:block;margin-top:10px">Change Image</label>
        <input type="file" name="image">

        <button name="update" data-i18n="admin_update_hall">Update Hall</button>
    </form>
</div>
</div>

<?php include "footer.php"; ?>
<script src="assets/js/i18n.js"></script>
</body>
</html>
