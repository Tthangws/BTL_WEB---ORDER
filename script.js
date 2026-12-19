// 1. Lời chào tự động theo khung giờ trong ngày
var gio = new Date().getHours();
var chao = "Chào buổi tối!";
if (gio < 12) {
    chao = "Chào buổi sáng!";
} else if (gio < 18) {
    chao = "Chào buổi chiều!";
}
var theLoiChao = document.getElementById("loiChao");
if (theLoiChao) {
    theLoiChao.innerHTML = chao;
}

// 2. Mảng lưu giỏ Order nhiều món khác nhau
var gioHang = [];

function themVaoGio(id, ten, gia) {
    var daCo = false;
    for (var i = 0; i < gioHang.length; i++) {
        if (gioHang[i].id === id) {
            gioHang[i].soLuong++;
            daCo = true;
            break;
        }
    }
    if (!daCo) {
        gioHang.push({
            id: id,
            ten: ten,
            gia: Number(gia),
            soLuong: 1
        });
    }
    hienThiGioHang();
}

function doiSoLuong(id, thayDoi) {
    var mangMoi = [];
    for (var i = 0; i < gioHang.length; i++) {
        if (gioHang[i].id === id) {
            gioHang[i].soLuong += thayDoi;
        }
        if (gioHang[i].soLuong > 0) {
            mangMoi.push(gioHang[i]);
        }
    }
    gioHang = mangMoi;
    hienThiGioHang();
}

function xoaKhoiGio(id) {
    var mangMoi = [];
    for (var i = 0; i < gioHang.length; i++) {
        if (gioHang[i].id !== id) {
            mangMoi.push(gioHang[i]);
        }
    }
    gioHang = mangMoi;
    hienThiGioHang();
}

function xoaHetGio() {
    gioHang = [];
    hienThiGioHang();
}

function hienThiGioHang() {
    var khung = document.getElementById("danhSachChon");
    var tongCongEl = document.getElementById("tongCong");
    var oDuLieu = document.getElementById("duLieuMon");

    if (gioHang.length === 0) {
        khung.innerHTML = '<p class="gio-trong">Chưa có món nào. Hãy bấm <b>+ Thêm món</b> ở thực đơn bên phải!</p>';
        tongCongEl.innerHTML = "Đã chọn: <b>0</b> món | Tổng tiền: <b>0đ</b>";
        oDuLieu.value = "";
        return;
    }

    var html = "";
    var tongSoMon = 0;
    var tongTien = 0;
    var chuoiGuiDi = [];

    for (var i = 0; i < gioHang.length; i++) {
        var mon = gioHang[i];
        var thanhTien = mon.gia * mon.soLuong;
        tongSoMon += mon.soLuong;
        tongTien += thanhTien;
        chuoiGuiDi.push(mon.id + ":" + mon.soLuong);

        html += '<div class="dong-gio">';
        html += '  <div style="flex: 1;"><b>' + mon.ten + '</b><br><small>' + mon.gia.toLocaleString("vi-VN") + 'đ</small></div>';
        html += '  <div>';
        html += '    <button type="button" class="nut-sl" onclick="doiSoLuong(' + mon.id + ', -1)">-</button> ';
        html += '    <b>' + mon.soLuong + '</b> ';
        html += '    <button type="button" class="nut-sl" onclick="doiSoLuong(' + mon.id + ', 1)">+</button> ';
        html += '    <button type="button" class="nut-xoa-mon" onclick="xoaKhoiGio(' + mon.id + ')">X</button>';
        html += '  </div>';
        html += '</div>';
    }

    khung.innerHTML = html;
    tongCongEl.innerHTML = "Đã chọn: <b>" + tongSoMon + "</b> món | Tổng tiền: <b>" + tongTien.toLocaleString("vi-VN") + "đ</b>";
    oDuLieu.value = chuoiGuiDi.join("|");
}

// 3. Kiểm tra form trước khi gửi đơn đặt món
function kiemTraDatMon() {
    var duLieuMon = document.getElementById("duLieuMon").value;
    var hoTen = document.getElementById("hoTen").value.trim();
    var sdt = document.getElementById("sdt").value.trim();
    var banDiaChi = document.getElementById("banDiaChi").value.trim();
    var loi = document.getElementById("loi");

    if (duLieuMon === "" || gioHang.length === 0) {
        loi.innerHTML = "Vui lòng chọn ít nhất 1 món trước khi đặt!";
        return false;
    }
    if (hoTen === "" || sdt === "" || banDiaChi === "") {
        loi.innerHTML = "Vui lòng nhập đầy đủ Họ tên, SĐT và Số bàn / Địa chỉ!";
        return false;
    }
    if (sdt.charAt(0) !== "0" || sdt.length !== 10 || isNaN(sdt)) {
        loi.innerHTML = "Số điện thoại phải đủ 10 chữ số và bắt đầu bằng số 0!";
        return false;
    }
    loi.innerHTML = "";
    return true;
}

// 4. Đổi chế độ Sáng / Tối
function doiCheDo() {
    document.body.classList.toggle("toi");
}
