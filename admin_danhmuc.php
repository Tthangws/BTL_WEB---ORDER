<?php
$loi = "";

if (isset($_GET['xoa_id'])) {
    $xoaId = (int)$_GET['xoa_id'];
    $ktSp = mysqli_query($conn, "SELECT id FROM san_pham WHERE danh_muc_id = $xoaId");
    if (mysqli_num_rows($ktSp) > 0) {
        $loi = "Không thể xóa danh mục này vì đang có món ăn/đồ uống bên trong!";
    } else {
        mysqli_query($conn, "DELETE FROM danh_muc WHERE id = $xoaId");
        header("Location: admin.php?page_layout=danhmuc");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['btnThemDm'])) {
        $tenDm = mysqli_real_escape_string($conn, trim($_POST['tenDanhMuc'] ?? ''));
        if ($tenDm != "") {
            mysqli_query($conn, "INSERT INTO danh_muc (ten_danh_muc) VALUES ('$tenDm')");
            header("Location: admin.php?page_layout=danhmuc");
            exit;
        } else {
            $loi = "Vui lòng nhập tên danh mục!";
        }
    }

    if (isset($_POST['btnSuaDm'])) {
        $suaId = (int)($_POST['sua_id'] ?? 0);
        $tenDm = mysqli_real_escape_string($conn, trim($_POST['tenDanhMuc'] ?? ''));
        if ($suaId > 0 && $tenDm != "") {
            mysqli_query($conn, "UPDATE danh_muc SET ten_danh_muc = '$tenDm' WHERE id = $suaId");
            header("Location: admin.php?page_layout=danhmuc");
            exit;
        }
    }
}

$dmDangSua = null;
if (isset($_GET['sua_id'])) {
    $idSua = (int)$_GET['sua_id'];
    $resSua = mysqli_query($conn, "SELECT * FROM danh_muc WHERE id = $idSua");
    $dmDangSua = mysqli_fetch_assoc($resSua);
}

$resDm = mysqli_query($conn, "SELECT * FROM danh_muc ORDER BY id ASC");
?>

<div class="hop-trang">
    <h2>Quản Lý Danh Mục Thực Đơn</h2>
    <p style="color:#555; font-size:14px;">
        Tùy theo mô hình quán mà Admin tạo danh mục tương ứng (VD làm quán cafe thì thêm: <i>Cà phê, Trà sữa, Sinh tố</i>; làm quán ăn thì thêm: <i>Cơm, Phở, Lẩu, Đồ ăn vặt</i>).
    </p>

    <?php if ($loi != "") { ?>
        <p class="loi"><?php echo htmlspecialchars($loi); ?></p>
    <?php } ?>

    <?php if ($dmDangSua) { ?>
        <form action="admin.php?page_layout=danhmuc" method="POST" style="max-width: 450px;">
            <input type="hidden" name="sua_id" value="<?php echo $dmDangSua['id']; ?>">
            <label>Đổi tên danh mục #<?php echo $dmDangSua['id']; ?></label>
            <input type="text" name="tenDanhMuc" value="<?php echo htmlspecialchars($dmDangSua['ten_danh_muc']); ?>" required>
            <button type="submit" name="btnSuaDm" class="nut nut-xanh">Lưu cập nhật</button>
            <a class="nut nut-xam" href="admin.php?page_layout=danhmuc">Hủy</a>
        </form>
    <?php } else { ?>
        <form action="admin.php?page_layout=danhmuc" method="POST" style="max-width: 450px;">
            <label>Tên danh mục mới</label>
            <input type="text" name="tenDanhMuc" placeholder="Nhập tên nhóm món mới..." required>
            <button type="submit" name="btnThemDm" class="nut">+ Thêm danh mục</button>
        </form>
    <?php } ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Số lượng món</th>
            <th>Chức năng</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($resDm)) { 
            $dmId = (int)$row['id'];
            $resDem = mysqli_query($conn, "SELECT COUNT(*) AS so_mon FROM san_pham WHERE danh_muc_id = $dmId");
            $dem = mysqli_fetch_assoc($resDem);
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><b><?php echo htmlspecialchars($row['ten_danh_muc']); ?></b></td>
                <td><?php echo (int)$dem['so_mon']; ?> món</td>
                <td>
                    <a class="nut nut-cam" href="admin.php?page_layout=danhmuc&sua_id=<?php echo $row['id']; ?>">Sửa</a>
                    <a class="nut nut-do" href="admin.php?page_layout=danhmuc&xoa_id=<?php echo $row['id']; ?>" onclick="return confirm('Xóa danh mục này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
