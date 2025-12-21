<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['chu']);
$page_title = 'Lịch sử thao tác';

$u_id = (int) get_str('u_id', '0');
$thao_tac = get_str('thao_tac', '');
$tu_ngay = get_str('tu_ngay', '');
$den_ngay = get_str('den_ngay', '');

$page = (int) get_str('page', '1');
if ($page < 1)
    $page = 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$sql = "
  SELECT ls.*, u.ho_ten, u.ten_dang_nhap
  FROM lich_su_thao_tac ls
  JOIN nguoi_dung u ON u.id = ls.nguoi_dung_id
  WHERE 1=1
";
$params = [];

if ($u_id > 0) {
    $sql .= " AND ls.nguoi_dung_id = ? ";
    $params[] = $u_id;
}
if ($thao_tac !== '') {
    $sql .= " AND ls.thao_tac LIKE ? ";
    $params[] = "%$thao_tac%";
}
if ($tu_ngay !== '') {
    $sql .= " AND ls.ngay_thao_tac >= ? ";
    $params[] = $tu_ngay . " 00:00:00";
}
if ($den_ngay !== '') {
    $sql .= " AND ls.ngay_thao_tac <= ? ";
    $params[] = $den_ngay . " 23:59:59";
}

$count_sql = "SELECT COUNT(*) FROM (" . $sql . ") AS total";
$st_count = $pdo->prepare($count_sql);
$st_count->execute($params);
$total_items = (int) $st_count->fetchColumn();
$total_pages = ceil($total_items / $limit);

$sql .= " ORDER BY ls.id DESC LIMIT $limit OFFSET $offset";
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$user_list = $pdo->query("SELECT id, ho_ten, vai_tro FROM nguoi_dung ORDER BY ho_ten")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <div class="page-header" style="border:none; margin:0; padding:0;">
        <h2><i class="fas fa-history"></i> Lịch sử thao tác hệ thống</h2>
    </div>
    <div class="muted" style="margin-top: 4px;"><i class="fas fa-info-circle"></i> Chỉ quản trị viên cấp cao (Chủ) mới
        có quyền xem trang này.</div>

    <form method="get" style="margin-top: 16px;">
        <div class="form-row">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Người dùng</label>
                <select name="u_id">
                    <option value="0">-- Tất cả người dùng --</option>
                    <?php foreach ($user_list as $user): ?>
                        <option value="<?php echo $user['id']; ?>" <?php echo $u_id === (int) $user['id'] ? 'selected' : ''; ?>>
                            <?php echo e($user['ho_ten']); ?> (<?php echo e($user['vai_tro']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label><i class="fas fa-terminal"></i> Hành động</label>
                <input name="thao_tac" placeholder="VD: hóa đơn, khách hàng..." value="<?php echo e($thao_tac); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label><i class="fas fa-calendar-alt"></i> Từ ngày</label>
                <input type="date" name="tu_ngay" value="<?php echo e($tu_ngay); ?>">
            </div>
            <div class="form-group">
                <label><i class="fas fa-calendar-alt"></i> Đến ngày</label>
                <input type="date" name="den_ngay" value="<?php echo e($den_ngay); ?>">
            </div>
        </div>
        <div class="actions">
            <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Lọc dữ liệu</button>
            <a class="btn btn-outline" href="<?php echo e(url('he_thong/lich_su.php')); ?>"><i class="fas fa-times"></i>
                Xóa lọc</a>
        </div>
    </form>
</div>

<table class="table" style="margin-top:16px;">
    <thead>
        <tr>
            <th style="width: 155px;">Thời gian</th>
            <th style="width: 180px;">Nhân viên</th>
            <th style="width: 180px;">Hành động</th>
            <th style="width: 110px; text-align: center;">ID Đối tượng</th>
            <th>Chi tiết thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="5" class="text-center muted">Không có dữ liệu thao tác nào.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td style="white-space: nowrap;">
                        <span style="font-size: 14px; color: var(--text-secondary);">
                            <i class="far fa-clock" style="margin-right: 4px; opacity: 0.7;"></i>
                            <?php echo e(date('d/m/Y', strtotime($r['ngay_thao_tac']))); ?>
                        </span><br>
                        <small class="muted"><?php echo e(date('H:i:s', strtotime($r['ngay_thao_tac']))); ?></small>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="flex: 1;">
                                <div style="font-weight: 600; font-size: 15px; color: var(--text);">
                                    <?php echo e($r['ho_ten']); ?>
                                </div>
                                <div style="font-size: 12px; color: var(--muted);">@<?php echo e($r['ten_dang_nhap']); ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-info" style="padding: 6px 12px; font-weight: 500;">
                            <?php echo e($r['thao_tac']); ?>
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <?php if ($r['doi_tuong_id']): ?>
                            <code>#<?php echo e($r['doi_tuong_id']); ?></code>
                        <?php else: ?>
                            <span class="muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="font-size: 14px; line-height: 1.5; color: var(--text-secondary);">
                            <?php echo e($r['chi_tiet'] ?: '—'); ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php if ($total_pages > 1): ?>
    <div class="pagination">
        <a href="<?php echo url('he_thong/lich_su.php?' . http_build_query(array_merge($_GET, ['page' => $page - 1]))); ?>"
            class="pagination-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
            <i class="fas fa-chevron-left"></i>
        </a>
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?php echo url('he_thong/lich_su.php?' . http_build_query(array_merge($_GET, ['page' => $i]))); ?>"
                class="pagination-item <?php echo $i === $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
        <a href="<?php echo url('he_thong/lich_su.php?' . http_build_query(array_merge($_GET, ['page' => $page + 1]))); ?>"
            class="pagination-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>
<?php endif; ?>

<style>
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 24px;
        padding-bottom: 24px;
    }

    .pagination-item {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 14px;
        border-radius: 8px;
        background: var(--panel);
        border: 1px solid var(--border);
        color: var(--text-secondary);
        font-size: 14px;
        font-weight: 500;
        transition: var(--transition);
        text-decoration: none;
    }

    .pagination-item:hover {
        background: rgba(99, 102, 241, 0.1);
        border-color: var(--primary-light);
        color: var(--primary-light);
    }

    .pagination-item.active {
        background: var(--gradient-primary);
        border-color: transparent;
        color: white;
        box-shadow: var(--shadow-glow);
    }

    .pagination-item.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>