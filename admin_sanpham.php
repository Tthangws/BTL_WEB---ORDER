<?php
if (isset($_GET['doi_tt'])) {
    $spId = (int)$_GET['doi_tt'];
    mysqli_query($conn, "UPDATE san_pham SET trang_thai = IF(trang_thai = 1, 0, 1) WHERE id = $spId");
    header("Location: admin.php?page_layout=sanpham");
    exit;
}

if (isset($_GET['xoa_id'])) {
    $xoaId = (int)$_GET['xoa_id'];
    mysqli_query($conn, "DELETE FROM san_pham WHERE id = $xoaId");
    header("Location: admin.php?page_layout=sanpham");
    exit;
}

$sql = "SELECT sp.*, dm.ten_danh_muc 
        FROM san_pham sp 
        LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id 
        ORDER BY sp.id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="hop-trang">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <h2 style="margin:0;">Quản Lý Sản Phẩm / Món Hiển Thị Trên Trang Chủ</h2>
        <a class="nut nut-xanh" href="admin.php?page_layout=themsanpham">+ Thêm món mới</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên món</th>
            <th>Danh mục</th>
            <th>Giá vốn</th>
            <th>Giá bán</th>
            <th>Lãi / 1 phần</th>
            <th>Trạng thái</th>
            <th>Chức năng</th>
        </tr>
        <?php if (mysqli_num_rows($result) == 0) { ?>
            <tr><td colspan="9">Chưa có sản phẩm nào. Hãy bấm "+ Thêm món mới"!</td></tr>
        <?php } ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { 
            $laiMotMon = (int)$row['gia_ban'] - (int)$row['gia_von'];
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if (!empty($row['hinh_anh'])) { ?>
                        <img src="<?php echo htmlspecialchars($row['hinh_anh']); ?>" width="65" height="50" style="object-fit:cover; border-radius:6px;">
                    <?php } else { ?>
                        <span style="color:#888; font-size:12px;">Chưa có ảnh</span>
                    <?php } ?>
                </td>
                <td><b><?php echo htmlspecialchars($row['ten_sp']); ?></b></td>
                <td><?php echo htmlspecialchars($row['ten_danh_muc'] ?? 'Chưa phân loại'); ?></td>
                <td><?php echo number_format($row['gia_von'], 0, ',', '.'); ?>đ</td>
                <td><b><?php echo number_format($row['gia_ban'], 0, ',', '.'); ?>đ</b></td>
                <td style="color: #1e8e3e; font-weight: bold;">+<?php echo number_format($laiMotMon, 0, ',', '.'); ?>đ</td>
                <td>
                    <?php if ((int)$row['trang_thai'] == 1) { ?>
                        <span class="ok">Đang bán</span>
                    <?php } else { ?>
                        <span class="loi">Tạm ẩn</span>
                    <?php } ?>
                </td>
                <td>
                    <a class="nut nut-xam" href="admin.php?page_layout=sanpham&doi_tt=<?php echo $row['id']; ?>">Ẩn/Hiện</a>
                    <a class="nut nut-cam" href="admin.php?page_layout=capnhatsanpham&id=<?php echo $row['id']; ?>">Sửa</a>
                    <a class="nut nut-do" href="admin.php?page_layout=sanpham&xoa_id=<?php echo $row['id']; ?>" onclick="return confirm('Xóa món này khỏi thực đơn?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
