-- Migration templates to move data from source DBs into `unified_insurance`.
-- Assumes original DBs are present on the same MySQL server as: `insurance_management`, `qlbh_xe`, `insurance_db`.
-- Run these after importing the source dumps (no DROP statements here).

USE `unified_insurance`;

-- 1) Customers: from module-1 (insurance_management.customers)
INSERT IGNORE INTO customers (customer_code, full_name, date_of_birth, id_card, address, phone, email, occupation, insurance_type, created_at)
SELECT customer_code, full_name, date_of_birth, id_card, address, phone, email, occupation, insurance_type, created_at
FROM insurance_management.customers;

-- 2) Customers: from module-2/4 (qlbh_xe.khachhang)
INSERT IGNORE INTO customers (customer_code, full_name, date_of_birth, cccd, address, phone, email, created_at)
SELECT MaKH, HoTen, NgaySinh, CCCD, DiaChi, SoDienThoai, Email, NgayTao
FROM qlbh_xe.khachhang;

-- 3) Customers: from module-3 (insurance_db.customers)
INSERT IGNORE INTO customers (customer_code, full_name, date_of_birth, id_card, address, phone, email, occupation, insurance_type, history, created_at)
SELECT code, name, dob, id_card, address, phone, email, occupation, insurance_type, history, NOW()
FROM insurance_db.customers;

-- 4) Vehicles: from qlbh_xe.xeoto -> unified vehicles
INSERT IGNORE INTO vehicles (vehicle_code, ma_xe, owner_customer_id, bien_so, hang_xe, dong_xe, nam_san_xuat, mau_sac, so_khung, so_may, created_at)
SELECT MaXe, MaXe, COALESCE(c.id, NULL), BienSo, HangXe, DongXe, NamSanXuat, MauSac, SoKhung, SoMay, NgayTao
FROM qlbh_xe.xeoto x
LEFT JOIN unified_insurance.customers c ON c.customer_code COLLATE utf8mb4_general_ci = x.MaKH COLLATE utf8mb4_general_ci;

-- 5) Packages / goibaohiem -> packages
INSERT IGNORE INTO packages (code, ma_goi, name, description, premium, coverage_amount, duration_months, status, created_at)
SELECT MaGoi, MaGoi, TenGoi, MoTa, PhiBaoHiem, MucBoiThuong, ThoiHan, CONVERT(TrangThai, UNSIGNED INTEGER), NgayTao
FROM qlbh_xe.goibaohiem;

-- 6) Employees (nhanvien)
INSERT IGNORE INTO employees (employee_code, full_name, date_of_birth, gender, address, phone, email, department, status, created_at)
SELECT MaNV, HoTen, NgaySinh, GioiTinh, DiaChi, SoDienThoai, Email, PhongBan, TrangThai, NgayTao
FROM qlbh_xe.nhanvien;

-- 7) Accounts / taikhoan -> accounts
INSERT IGNORE INTO accounts (account_code, employee_id, username, password, full_name, email, role, status, created_at)
SELECT MaTK,
    (SELECT id FROM unified_insurance.employees e WHERE e.employee_code COLLATE utf8mb4_general_ci = t.MaNV COLLATE utf8mb4_general_ci LIMIT 1),
       TenDangNhap, MatKhau, NULL, NULL, VaiTro, TrangThai, NgayTao
FROM qlbh_xe.taikhoan t;

-- 8) Contracts: from hopdong (qlbh_xe)
INSERT IGNORE INTO contracts (contract_code, ma_hd, customer_id, insurance_value, premium, sign_date, expiry_date, status, created_at)
SELECT MaHD, MaHD, (SELECT id FROM unified_insurance.customers c WHERE c.customer_code COLLATE utf8mb4_general_ci = h.MaKH COLLATE utf8mb4_general_ci LIMIT 1), PhiBaoHiem, PhiBaoHiem, NgayLap, NgayHetHan, TrangThai, NgayTao
FROM qlbh_xe.hopdong h;

-- 9) Contracts: from module-1 `contracts` (insurance_management)
INSERT IGNORE INTO contracts (contract_code, ma_hd, customer_id, vehicle_id, sign_date, expiry_date, insurance_type, insurance_value, premium, status, created_at)
SELECT contract_code, contract_code, (SELECT id FROM unified_insurance.customers c WHERE c.customer_code COLLATE utf8mb4_general_ci = (
        SELECT customer_code FROM insurance_management.customers WHERE id = contracts.customer_id LIMIT 1
    ) COLLATE utf8mb4_general_ci LIMIT 1), NULL, sign_date, expiry_date, insurance_type, insurance_value, premium, status, created_at
FROM insurance_management.contracts;

-- 10) Transactions from insurance_management
INSERT IGNORE INTO transactions (contract_id, transaction_type, amount, transaction_date, description, created_at)
SELECT (SELECT id FROM unified_insurance.contracts cc WHERE cc.contract_code COLLATE utf8mb4_general_ci = (
        SELECT contract_code FROM insurance_management.contracts WHERE id = t.contract_id LIMIT 1
    ) COLLATE utf8mb4_general_ci LIMIT 1), transaction_type, amount, transaction_date, description, created_at
FROM insurance_management.transactions t;

-- 11) Claim requests (yeucauboithuong) -> claim_requests
INSERT IGNORE INTO claim_requests (request_code, ma_yc, contract_id, ngay_yeu_cau, ngay_su_co, location, description, requested_amount, approved_amount, status, reviewer_employee_id, reviewed_date, created_at)
SELECT MaYC, MaYC, (SELECT id FROM unified_insurance.contracts cc WHERE cc.contract_code COLLATE utf8mb4_general_ci = y.MaHD COLLATE utf8mb4_general_ci LIMIT 1), NgayYeuCau, NgaySuCo, DiaDiemSuCo, MoTaSuCo, SoTienDeXuat, SoTienDuyet, TrangThai, (SELECT id FROM unified_insurance.employees e WHERE e.employee_code COLLATE utf8mb4_general_ci = y.MaNVGiamDinh COLLATE utf8mb4_general_ci LIMIT 1), NgayDuyet, NgayTao
FROM qlbh_xe.yeucauboithuong y;

-- 12) Claim images (ghinhanhsuco)
INSERT IGNORE INTO claim_images (image_code, claim_request_id, filename, path, uploaded_at, description)
SELECT MaHinhAnh, (SELECT id FROM unified_insurance.claim_requests cr WHERE cr.ma_yc COLLATE utf8mb4_general_ci = g.MaYC COLLATE utf8mb4_general_ci LIMIT 1), TenFile, DuongDan, NgayTaiLen, MoTa
FROM qlbh_xe.ghinhanhsuco g;

-- 13) Payments: phieuthu/phieuchi -> payments
-- Receipts (phieuthu)
INSERT IGNORE INTO payments (payment_code, type, contract_id, amount, payment_date, note, employee_code, status, created_at)
SELECT MaPT, 'receipt', (SELECT id FROM unified_insurance.contracts cc WHERE cc.contract_code COLLATE utf8mb4_general_ci = ph.MaHD COLLATE utf8mb4_general_ci LIMIT 1), SoTien, NgayThu, GhiChu, MaNV, TrangThai, NgayTao
FROM qlbh_xe.phieuthu ph;

-- Disbursements (phieuchi)
INSERT IGNORE INTO payments (payment_code, type, contract_id, amount, payment_date, note, employee_code, status, created_at)
SELECT MaPC, 'disbursement', (SELECT cr.contract_id FROM unified_insurance.claim_requests cr WHERE cr.ma_yc COLLATE utf8mb4_general_ci = pc.MaYC COLLATE utf8mb4_general_ci LIMIT 1), SoTien, NgayChi, GhiChu, MaNV, TrangThai, NgayTao
FROM qlbh_xe.phieuchi pc;

-- End of migration templates. Review each SELECT mapping and test on a non-production DB before applying.

COMMIT;