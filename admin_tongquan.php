<?php
$tuNgay = isset($_GET['tu_ngay']) ? trim($_GET['tu_ngay']) : '';
$denNgay = isset($_GET['den_ngay']) ? trim($_GET['den_ngay']) : '';

$dkNgayDon = "WHERE 1=1";
$dkNgayJoin = "";
if ($tuNgay != '') {
    $tuEsc = mysqli_real_escape_string($conn, $tuNgay);
    $dkNgayDon .= " AND DATE(ngay_tao) >= '$tuEsc'";
    $dkNgayJoin .= " AND DATE(dh.ngay_tao) >= '$tuEsc'";
}
if ($denNgay != '') {
    $denEsc = mysqli_real_escape_string($conn, $denNgay);
    $dkNgayDon .= " AND DATE(ngay_tao) <= '$denEsc'";
    $dkNgayJoin .= " AND DATE(dh.ngay_tao) <= '$denEsc'";
}

// 1. Tính Doanh thu, Giá vốn hàng bán và số đơn từ bảng don_hang
$doanhThu = 0;
$giaVonHangBan = 0;
$soDonHoanThanh = 0;
$soDonCho = 0;

$resDon = mysqli_query($conn, "SELECT * FROM don_hang $dkNgayDon");
while ($d = mysqli_fetch_assoc($resDon)) {
    if ($d['trang_thai'] == 'Đã hoàn thành') {
        $doanhThu += (int)$d['tong_tien'];
        $giaVonHangBan += (int)$d['tong_gia_von'];
        $soDonHoanThanh++;
    } elseif ($d['trang_thai'] == 'Chờ xác nhận') {
        $soDonCho++;
    }
}
$loiNhuanBanMon = $doanhThu - $giaVonHangBan;

// 2. Tính tổng dòng vốn hiện tại của quán (Vốn ban đầu + Thu vốn - Chi vốn + Tổng doanh thu thực thu)
$vonBanDau = (int)$cauHinh['von_ban_dau'];
$tongThuVon = 0;
$tongChiVon = 0;
$resDv = mysqli_query($conn, "SELECT * FROM dong_von");
while ($dv = mysqli_fetch_assoc($resDv)) {
    if ($dv['loai_giao_dich'] == 'Thu') {
        $tongThuVon += (int)$dv['so_tien'];
    } else {
        $tongChiVon += (int)$dv['so_tien'];
    }
}

$tongDoanhThuToanThoiGian = 0;
$resDtAll = mysqli_query($conn, "SELECT tong_tien FROM don_hang WHERE trang_thai = 'Đã hoàn thành'");
while ($rAll = mysqli_fetch_assoc($resDtAll)) {
    $tongDoanhThuToanThoiGian += (int)$rAll['tong_tien'];
}

$quyVonHienTai = $vonBanDau + $tongThuVon + $tongDoanhThuToanThoiGian - $tongChiVon;

// 3. Thống kê số lượng bán & doanh thu theo từng món
$sqlMonBan = "SELECT ct.ten_sp, 
                     SUM(ct.so_luong) AS tong_sl, 
                     SUM(ct.thanh_tien) AS tong_thu,
                     SUM(ct.gia_von * ct.so_luong) AS tong_von
              FROM chi_tiet_don_hang ct
              INNER JOIN don_hang dh ON ct.don_hang_id = dh.id
              WHERE dh.trang_thai = 'Đã hoàn thành' $dkNgayJoin
              GROUP BY ct.ten_sp
              ORDER BY tong_sl DESC";
$resMonBan = mysqli_query($conn, $sqlMonBan);
?>

<div class="luoi-thong-ke">
    <div class="o-thong-ke">
        <span>Tổng Doanh Thu Bán Hàng</span>
        <b style="color: #1e8e3e;"><?php echo number_format($doanhThu, 0, ',', '.'); ?>đ</b>
        <small><?php echo $soDonHoanThanh; ?> đơn hoàn thành</small>
    </div>
    <div class="o-thong-ke">
        <span>Giá Vốn Món Đã Bán</span>
        <b style="color: #555;"><?php echo number_format($giaVonHangBan, 0, ',', '.'); ?>đ</b>
        <small>Chi phí nguyên liệu món</small>
    </div>
    <div class="o-thong-ke">
        <span>Lợi Nhuận Gộp Bán Món</span>
        <b style="color: #0b57d0;"><?php echo number_format($loiNhuanBanMon, 0, ',', '.'); ?>đ</b>
        <small>Doanh thu trừ giá vốn món</small>
    </div>
    <div class="o-thong-ke">
        <span>Quỹ Dòng Vốn Hiện Có</span>
        <b style="color: #b85c00;"><?php echo number_format($quyVonHienTai, 0, ',', '.'); ?>đ</b>
        <small>Vốn đầu + Thu + Doanh thu - Chi</small>
    </div>
</div>

<?php if ($soDonCho > 0) { ?>
    <div class="hop-trang" style="background: #fff8e6; border-color: #f0c36d;">
        <b>Thông báo:</b> Đang có <b><?php echo $soDonCho; ?></b> đơn order mới chờ xác nhận!
        <a class="nut nut-cam" href="admin.php?page_layout=donhang&tt=Chờ xác nhận" style="margin-left: 10px;">Xem & Duyệt ngay</a>
    </div>
<?php } ?>

<div class="hop-trang">
    <h2>Lọc Báo Cáo Doanh Thu Theo Ngày</h2>
    <form action="admin.php" method="GET" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
        <input type="hidden" name="page_layout" value="tongquan">
        <div>
            <label>Từ ngày</label>
            <input type="date" name="tu_ngay" value="<?php echo htmlspecialchars($tuNgay); ?>" style="margin-bottom:0;">
        </div>
        <div>
            <label>Đến ngày</label>
            <input type="date" name="den_ngay" value="<?php echo htmlspecialchars($denNgay); ?>" style="margin-bottom:0;">
        </div>
        <div>
            <button type="submit" class="nut">Xem doanh thu</button>
            <a class="nut nut-xam" href="admin.php?page_layout=tongquan">Tất cả thời gian</a>
        </div>
    </form>

    <h3 style="margin-top: 24px;">Thống Kê Doanh Thu & Lợi Nhuận Từng Món (Đơn Đã Hoàn Thành)</h3>
    <table>
        <tr>
            <th>Tên món</th>
            <th>Số lượng đã bán</th>
            <th>Tổng giá vốn</th>
            <th>Tổng doanh thu</th>
            <th>Lãi gộp</th>
        </tr>
        <?php if (mysqli_num_rows($resMonBan) == 0) { ?>
            <tr><td colspan="5">Chưa có món nào hoàn thành trong khoảng thời gian này.</td></tr>
        <?php } ?>
        <?php while ($m = mysqli_fetch_assoc($resMonBan)) { 
            $laiGop = (int)$m['tong_thu'] - (int)$m['tong_von'];
        ?>
            <tr>
                <td><b><?php echo htmlspecialchars($m['ten_sp']); ?></b></td>
                <td><?php echo (int)$m['tong_sl']; ?> phần</td>
                <td><?php echo number_format($m['tong_von'], 0, ',', '.'); ?>đ</td>
                <td><b><?php echo number_format($m['tong_thu'], 0, ',', '.'); ?>đ</b></td>
                <td style="color:#1e8e3e; font-weight:bold;">+<?php echo number_format($laiGop, 0, ',', '.'); ?>đ</td>
            </tr>
        <?php } ?>
    </table>
</div>
