<?php
$loi = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnThemSp'])) {
    $tenSp = mysqli_real_escape_string($conn, trim($_POST['tenSp'] ?? ''));
    $danhMucId = (int)($_POST['danhMucId'] ?? 0);
    $giaVon = (int)($_POST['giaVon'] ?? 0);
    $giaBan = (int)($_POST['giaBan'] ?? 0);
    $duongDanAnh = "";

    if (isset($_FILES['fileAnh']) && $_FILES['fileAnh']['error'] == 0) {
        $target_dir = "upload/";
        $ext = strtolower(pathinfo($_FILES["fileAnh"]["name"], PATHINFO_EXTENSION));
        if ($ext == "jpg" || $ext == "jpeg" || $ext == "png" || $ext == "gif" || $ext == "webp" || $ext == "svg") {
            $target_file = $target_dir . time() . "_" . basename($_FILES["fileAnh"]["name"]);
            if (move_uploaded_file($_FILES["fileAnh"]["tmp_name"], $target_file)) {
                $duongDanAnh = mysqli_real_escape_string($conn, $target_file);
            }
        } else {
            $loi = "Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WEBP, SVG)!";
        }
    }

    if ($loi == "") {
        if ($tenSp == "" || $danhMucId <= 0 || $giaBan <= 0) {
            $loi = "Vui lòng nhập Tên món, chọn Danh mục và Giá bán lớn hơn 0!";
        } else {
            $sql = "INSERT INTO san_pham (danh_muc_id, ten_sp, gia_von, gia_ban, hinh_anh, trang_thai)
                    VALUES ($danhMucId, '$tenSp', $giaVon, $giaBan, '$duongDanAnh', 1)";
            if (mysqli_query($conn, $sql)) {
                header("Location: admin.php?page_layout=sanpham");
                exit;
            } else {
                $loi = "Thêm món thất bại!";
            }
        }
    }
}

$resDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
?>

<div class="hop-trang" style="max-width: 550px; margin: 0 auto;">
    <h2>Thêm Món Mới Vào Thực Đơn</h2>
    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo htmlspecialchars($loi); ?></p>
    <?php } ?>

    <?php if (mysqli_num_rows($resDm) == 0) { ?>
        <p class="loi">Chưa có danh mục nào. Hãy <a href="admin.php?page_layout=danhmuc">tạo danh mục trước</a>!</p>
    <?php } else { ?>
        <form action="admin.php?page_layout=themsanpham" method="POST" enctype="multipart/form-data">
            <label>Tên đồ uống / món ăn</label>
            <input type="text" name="tenSp" placeholder="VD: Trà đào cam sả, Cơm sườn nướng..." required>

            <label>Thuộc danh mục</label>
            <select name="danhMucId">
                <?php while ($dm = mysqli_fetch_array($resDm)) { ?>
                    <option value="<?php echo $dm['id']; ?>"><?php echo htmlspecialchars($dm['ten_danh_muc']); ?></option>
                <?php } ?>
            </select>

            <label>Giá vốn nguyên liệu 1 phần (VNĐ)</label>
            <input type="number" name="giaVon" value="10000" min="0" required>

            <label>Giá bán cho khách (VNĐ)</label>
            <input type="number" name="giaBan" value="30000" min="1000" required>

            <label>Ảnh sản phẩm (Tùy chọn - Tải từ máy lên)</label>
            <input type="file" name="fileAnh">

            <button type="submit" name="btnThemSp" class="nut nut-xanh">Lưu Món Mới</button>
            <a class="nut nut-xam" href="admin.php?page_layout=sanpham">Quay lại</a>
        </form>
    <?php } ?>
</div>
