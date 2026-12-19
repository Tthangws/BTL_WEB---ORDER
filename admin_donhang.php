<?php
if (isset($_GET['hoanthanh_id'])) {
    $dhId = (int)$_GET['hoanthanh_id'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã hoàn thành' WHERE id = $dhId");
    header("Location: admin.php?page_layout=donhang");
    exit;
}

if (isset($_GET['huy_id'])) {
    $dhId = (int)$_GET['huy_id'];
    mysqli_query($conn, "UPDATE don_hang SET trang_thai = 'Đã hủy' WHERE id = $dhId");
    header("Location: admin.php?page_layout=donhang");
    exit;
}

if (isset($_GET['xoa_id'])) {
    $dhId = (int)$_GET['xoa_id'];
    mysqli_query($conn, "DELETE FROM chi_tiet_don_hang WHERE don_hang_id = $dhId");
    mysqli_query($conn, "DELETE FROM don_hang WHERE id = $dhId");
    header("Location: admin.php?page_layout=donhang");
    exit;
}

$locTrangThai = isset($_GET['tt']) ? trim($_GET['tt']) : '';
$sqlDon = "SELECT * FROM don_hang";
if ($locTrangThai != '') {
    $ttEsc = mysqli_real_escape_string($conn, $locTrangThai);
    $sqlDon .= " WHERE trang_thai = '$ttEsc'";
}
$sqlDon .= " ORDER BY id DESC";
$resDon = mysqli_query($conn, $sqlDon);
?>

<div class="hop-trang">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <h2 style="margin:0;">Quản Lý Đơn Khách Order</h2>
        <div>
            <a class="nut <?php echo ($locTrangThai == '') ? '' : 'nut-xam'; ?>" href="admin.php?page_layout=donhang">Tất cả</a>
            <a class="nut <?php echo ($locTrangThai == 'Chờ xác nhận') ? 'nut-cam' : 'nut-xam'; ?>" href="admin.php?page_layout=donhang&tt=Chờ xác nhận">Chờ xác nhận</a>
            <a class="nut <?php echo ($locTrangThai == 'Đã hoàn thành') ? 'nut-xanh' : 'nut-xam'; ?>" href="admin.php?page_layout=donhang&tt=Đã hoàn thành">Đã hoàn thành</a>
            <a class="nut <?php echo ($locTrangThai == 'Đã hủy') ? 'nut-do' : 'nut-xam'; ?>" href="admin.php?page_layout=donhang&tt=Đã hủy">Đã hủy</a>
        </div>
    </div>

    <table>
        <tr>
            <th>Mã đơn</th>
            <th>Khách hàng</th>
            <th>Bàn / Địa chỉ</th>
            <th>Các món đã đặt</th>
            <th>Tổng vốn món</th>
            <th>Tổng thu</th>
            <th>Lãi đơn</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
        <?php if (mysqli_num_rows($resDon) == 0) { ?>
            <tr><td colspan="9">Chưa có đơn hàng nào trong mục này.</td></tr>
        <?php } ?>

        <?php while ($dh = mysqli_fetch_assoc($resDon)) { 
            $dhId = (int)$dh['id'];
            $resCt = mysqli_query($conn, "SELECT * FROM chi_tiet_don_hang WHERE don_hang_id = $dhId");
            $laiDon = (int)$dh['tong_tien'] - (int)$dh['tong_gia_von'];
        ?>
            <tr>
                <td><b>#<?php echo $dh['id']; ?></b><br><small><?php echo $dh['ngay_tao']; ?></small></td>
                <td>
                    <b><?php echo htmlspecialchars($dh['ho_ten']); ?></b><br>
                    <?php echo htmlspecialchars($dh['sdt']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($dh['ban_dia_chi']); ?>
                    <?php if (!empty($dh['ghi_chu'])) { ?>
                        <br><small style="color:#b85c00;">Ghi chú: <?php echo htmlspecialchars($dh['ghi_chu']); ?></small>
                    <?php } ?>
                </td>
                <td style="text-align: left;">
                    <?php while ($ct = mysqli_fetch_assoc($resCt)) { ?>
                        <div>• <?php echo htmlspecialchars($ct['ten_sp']); ?> <b>x<?php echo $ct['so_luong']; ?></b> (<?php echo number_format($ct['thanh_tien'], 0, ',', '.'); ?>đ)</div>
                    <?php } ?>
                </td>
                <td><?php echo number_format($dh['tong_gia_von'], 0, ',', '.'); ?>đ</td>
                <td><b><?php echo number_format($dh['tong_tien'], 0, ',', '.'); ?>đ</b></td>
                <td style="color:#1e8e3e; font-weight:bold;">+<?php echo number_format($laiDon, 0, ',', '.'); ?>đ</td>
                <td>
                    <?php if ($dh['trang_thai'] == 'Đã hoàn thành') { ?>
                        <span class="ok">Đã hoàn thành</span>
                    <?php } elseif ($dh['trang_thai'] == 'Đã hủy') { ?>
                        <span class="loi">Đã hủy</span>
                    <?php } else { ?>
                        <span style="color:#e67e22; font-weight:bold;">Chờ xác nhận</span>
                    <?php } ?>
                </td>
                <td>
                    <?php if ($dh['trang_thai'] == 'Chờ xác nhận') { ?>
                        <a class="nut nut-xanh" href="admin.php?page_layout=donhang&hoanthanh_id=<?php echo $dh['id']; ?>">Hoàn thành</a>
                        <a class="nut nut-cam" href="admin.php?page_layout=donhang&huy_id=<?php echo $dh['id']; ?>">Hủy</a>
                    <?php } ?>
                    <a class="nut nut-do" href="admin.php?page_layout=donhang&xoa_id=<?php echo $dh['id']; ?>" onclick="return confirm('Xóa hẳn đơn hàng này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
