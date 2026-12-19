<?php
$loi = "";
$thongBao = "";

if (isset($_GET['xoa_id'])) {
    $xoaId = (int)$_GET['xoa_id'];
    mysqli_query($conn, "DELETE FROM dong_von WHERE id = $xoaId");
    header("Location: admin.php?page_layout=dongvon");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnCapNhatVonDau'])) {
    $vonMoi = (int)($_POST['vonBanDau'] ?? 0);
    if ($vonMoi >= 0) {
        mysqli_query($conn, "UPDATE cau_hinh SET von_ban_dau = $vonMoi WHERE id = 1");
        header("Location: admin.php?page_layout=dongvon&ok=1");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnThemGiaoDich'])) {
    $loai = ($_POST['loaiGiaoDich'] == 'Thu') ? 'Thu' : 'Chi';
    $soTien = (int)($_POST['soTien'] ?? 0);
    $noiDung = mysqli_real_escape_string($conn, trim($_POST['noiDung'] ?? ''));
    $ngayGd = mysqli_real_escape_string($conn, $_POST['ngayGiaoDich'] ?? date('Y-m-d'));

    if ($soTien <= 0 || $noiDung == "" || $ngayGd == "") {
        $loi = "Vui lòng nhập Số tiền lớn hơn 0, Nội dung và Ngày giao dịch!";
    } else {
        mysqli_query($conn, "INSERT INTO dong_von (loai_giao_dich, so_tien, noi_dung, ngay_giao_dich)
                             VALUES ('$loai', $soTien, '$noiDung', '$ngayGd')");
        header("Location: admin.php?page_layout=dongvon&ok=2");
        exit;
    }
}

if (isset($_GET['ok'])) {
    $thongBao = "Đã lưu thông tin dòng vốn thành công!";
}

$resCh = mysqli_query($conn, "SELECT von_ban_dau FROM cau_hinh WHERE id = 1");
$chRow = mysqli_fetch_assoc($resCh);
$vonBanDau = (int)$chRow['von_ban_dau'];

$tongThu = 0;
$tongChi = 0;
$dsGiaoDich = [];
$resDv = mysqli_query($conn, "SELECT * FROM dong_von ORDER BY ngay_giao_dich DESC, id DESC");
while ($row = mysqli_fetch_assoc($resDv)) {
    if ($row['loai_giao_dich'] == 'Thu') {
        $tongThu += (int)$row['so_tien'];
    } else {
        $tongChi += (int)$row['so_tien'];
    }
    $dsGiaoDich[] = $row;
}

$doanhThuDon = 0;
$resDt = mysqli_query($conn, "SELECT tong_tien FROM don_hang WHERE trang_thai = 'Đã hoàn thành'");
while ($r = mysqli_fetch_assoc($resDt)) {
    $doanhThuDon += (int)$r['tong_tien'];
}

$soDuHienTai = $vonBanDau + $tongThu + $doanhThuDon - $tongChi;
?>

<div class="luoi-thong-ke">
    <div class="o-thong-ke">
        <span>Vốn Đầu Tư Ban Đầu</span>
        <b><?php echo number_format($vonBanDau, 0, ',', '.'); ?>đ</b>
    </div>
    <div class="o-thong-ke">
        <span>Tổng Vốn Nạp Thêm (Thu)</span>
        <b style="color:#1e8e3e;">+<?php echo number_format($tongThu, 0, ',', '.'); ?>đ</b>
    </div>
    <div class="o-thong-ke">
        <span>Doanh Thu Bán Món Thực Thu</span>
        <b style="color:#0b57d0;">+<?php echo number_format($doanhThuDon, 0, ',', '.'); ?>đ</b>
    </div>
    <div class="o-thong-ke">
        <span>Tổng Chi Nhập Hàng / Vận Hành</span>
        <b style="color:#d93025;">-<?php echo number_format($tongChi, 0, ',', '.'); ?>đ</b>
    </div>
    <div class="o-thong-ke">
        <span>Số Dư Dòng Vốn Hiện Tại</span>
        <b style="color:#b85c00;"><?php echo number_format($soDuHienTai, 0, ',', '.'); ?>đ</b>
    </div>
</div>

<?php if ($loi != "") { ?>
    <p class="loi"><?php echo htmlspecialchars($loi); ?></p>
<?php } ?>
<?php if ($thongBao != "") { ?>
    <p class="ok"><?php echo htmlspecialchars($thongBao); ?></p>
<?php } ?>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <div class="hop-trang" style="flex: 1; min-width: 280px;">
        <h3>Thiết Lập Vốn Ban Đầu</h3>
        <form action="admin.php?page_layout=dongvon" method="POST">
            <label>Số vốn ban đầu của quán (VNĐ)</label>
            <input type="number" name="vonBanDau" value="<?php echo $vonBanDau; ?>" min="0" required>
            <button type="submit" name="btnCapNhatVonDau" class="nut">Cập nhật vốn ban đầu</button>
        </form>
    </div>

    <div class="hop-trang" style="flex: 2; min-width: 340px;">
        <h3>Ghi Nhận Biến Động Dòng Vốn (Thu / Chi)</h3>
        <form action="admin.php?page_layout=dongvon" method="POST">
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <div style="flex:1; min-width:160px;">
                    <label>Loại phiếu</label>
                    <select name="loaiGiaoDich">
                        <option value="Chi">Chi ra (Nhập nguyên liệu, mặt bằng, điện nước...)</option>
                        <option value="Thu">Thu vào (Bổ sung thêm vốn đầu tư...)</option>
                    </select>
                </div>
                <div style="flex:1; min-width:150px;">
                    <label>Số tiền (VNĐ)</label>
                    <input type="number" name="soTien" placeholder="VD: 1500000" min="1000" required>
                </div>
                <div style="flex:1; min-width:140px;">
                    <label>Ngày giao dịch</label>
                    <input type="date" name="ngayGiaoDich" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <label>Nội dung chi tiết</label>
            <input type="text" name="noiDung" placeholder="VD: Nhập 10kg cà phê hạt / Mua thực phẩm đầu tuần..." required>
            <button type="submit" name="btnThemGiaoDich" class="nut nut-xanh">+ Lưu phiếu dòng vốn</button>
        </form>
    </div>
</div>

<div class="hop-trang">
    <h3>Lịch Sử Thu / Chi Dòng Vốn</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Ngày</th>
            <th>Loại</th>
            <th>Nội dung</th>
            <th>Số tiền</th>
            <th>Chức năng</th>
        </tr>
        <?php if (count($dsGiaoDich) == 0) { ?>
            <tr><td colspan="6">Chưa có bản ghi dòng vốn nào.</td></tr>
        <?php } ?>
        <?php for ($i = 0; $i < count($dsGiaoDich); $i++) { 
            $gd = $dsGiaoDich[$i];
        ?>
            <tr>
                <td><?php echo $gd['id']; ?></td>
                <td><?php echo $gd['ngay_giao_dich']; ?></td>
                <td>
                    <?php if ($gd['loai_giao_dich'] == 'Thu') { ?>
                        <span class="ok">Thu / Thêm vốn</span>
                    <?php } else { ?>
                        <span class="loi">Chi / Vận hành</span>
                    <?php } ?>
                </td>
                <td style="text-align:left;"><?php echo htmlspecialchars($gd['noi_dung']); ?></td>
                <td>
                    <b>
                        <?php echo ($gd['loai_giao_dich'] == 'Thu' ? '+' : '-') . number_format($gd['so_tien'], 0, ',', '.'); ?>đ
                    </b>
                </td>
                <td>
                    <a class="nut nut-do" href="admin.php?page_layout=dongvon&xoa_id=<?php echo $gd['id']; ?>" onclick="return confirm('Xóa phiếu này?')">Xóa</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
