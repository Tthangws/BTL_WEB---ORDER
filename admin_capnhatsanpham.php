<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$resSp = mysqli_query($conn, "SELECT * FROM san_pham WHERE id = $id");
$sp = mysqli_fetch_assoc($resSp);

if (!$sp) {
    echo "<div class='hop-trang'><p class='loi'>Không tìm thấy sản phẩm này!</p></div>";
    return;
}

$loi = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnCapNhatSp'])) {
    $tenSp = mysqli_real_escape_string($conn, trim($_POST['tenSp'] ?? ''));
    $danhMucId = (int)($_POST['danhMucId'] ?? 0);
    $giaVon = (int)($_POST['giaVon'] ?? 0);
    $giaBan = (int)($_POST['giaBan'] ?? 0);
    $trangThai = (int)($_POST['trangThai'] ?? 1);
    $duongDanAnh = $sp['hinh_anh'];

    if (isset($_FILES['fileAnh']) && $_FILES['fileAnh']['error'] == 0) {
        $target_dir = "upload/";
        $ext = strtolower(pathinfo($_FILES["fileAnh"]["name"], PATHINFO_EXTENSION));
        if ($ext == "jpg" || $ext == "jpeg" || $ext == "png" || $ext == "gif" || $ext == "webp" || $ext == "svg") {
            $target_file = $target_dir . time() . "_" . basename($_FILES["fileAnh"]["name"]);
            if (move_uploaded_file($_FILES["fileAnh"]["tmp_name"], $target_file)) {
                $duongDanAnh = $target_file;
            }
        } else {
            $loi = "Định dạng ảnh không hợp lệ!";
        }
    }

    if ($loi == "") {
        if ($tenSp == "" || $danhMucId <= 0 || $giaBan <= 0) {
            $loi = "Vui lòng nhập đầy đủ thông tin hợp lệ!";
        } else {
            $anhEsc = mysqli_real_escape_string($conn, $duongDanAnh);
            $sql = "UPDATE san_pham 
                    SET ten_sp = '$tenSp', danh_muc_id = $danhMucId, gia_von = $giaVon, gia_ban = $giaBan, trang_thai = $trangThai, hinh_anh = '$anhEsc'
                    WHERE id = $id";
            if (mysqli_query($conn, $sql)) {
                header("Location: admin.php?page_layout=sanpham");
                exit;
            } else {
                $loi = "Cập nhật thất bại!";
            }
        }
    }
}

$resDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
?>

<div class="hop-trang" style="max-width: 550px; margin: 0 auto;">
    <h2>Cập Nhật Món #<?php echo $sp['id']; ?></h2>
    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo htmlspecialchars($loi); ?></p>
    <?php } ?>

    <form action="admin.php?page_layout=capnhatsanpham&id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
        <label>Tên món</label>
        <input type="text" name="tenSp" value="<?php echo htmlspecialchars($sp['ten_sp']); ?>" required>

        <label>Danh mục</label>
        <select name="danhMucId">
            <?php while ($dm = mysqli_fetch_array($resDm)) { ?>
                <option value="<?php echo $dm['id']; ?>" <?php if ($dm['id'] == $sp['danh_muc_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($dm['ten_danh_muc']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Giá vốn 1 phần (VNĐ)</label>
        <input type="number" name="giaVon" value="<?php echo (int)$sp['gia_von']; ?>" min="0" required>

        <label>Giá bán (VNĐ)</label>
        <input type="number" name="giaBan" value="<?php echo (int)$sp['gia_ban']; ?>" min="1000" required>

        <label>Trạng thái bán</label>
        <select name="trangThai">
            <option value="1" <?php if ($sp['trang_thai'] == 1) echo 'selected'; ?>>Đang bán</option>
            <option value="0" <?php if ($sp['trang_thai'] == 0) echo 'selected'; ?>>Tạm ẩn</option>
        </select>

        <?php if (!empty($sp['hinh_anh'])) { ?>
            <div style="margin: 8px 0;">
                <label>Ảnh hiện tại:</label><br>
                <img src="<?php echo htmlspecialchars($sp['hinh_anh']); ?>" width="110" style="border-radius:6px; margin-top:4px;">
            </div>
        <?php } ?>

        <label>Đổi ảnh mới (Bỏ trống nếu giữ nguyên ảnh cũ)</label>
        <input type="file" name="fileAnh">

        <button type="submit" name="btnCapNhatSp" class="nut nut-xanh">Lưu Cập Nhật</button>
        <a class="nut nut-xam" href="admin.php?page_layout=sanpham">Quay lại</a>
    </form>
</div>
