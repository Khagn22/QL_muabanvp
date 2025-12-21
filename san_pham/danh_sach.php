<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_login();
$page_title = 'Sản phẩm';

$q = get_str('q', '');
$cat_id = (int) get_str('cat_id', '0');
$only_active = get_str('active', '1'); // 1: chi hien thi dang hoat dong
$page = (int) get_str('page', '1');
if ($page < 1)
  $page = 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Prepare categories for dropdown
$categories = $pdo->query("SELECT id, ten_loai FROM loai_san_pham ORDER BY ten_loai ASC")->fetchAll();

$sql = "
  SELECT sp.*, lsp.ten_loai,
         (COALESCE(nhap.tong_nhap, 0) - COALESCE(ban.tong_ban, 0)) AS ton_kho
  FROM san_pham sp
  JOIN loai_san_pham lsp ON lsp.id = sp.loai_id
  LEFT JOIN (
    SELECT pnct.san_pham_id, SUM(pnct.so_luong) AS tong_nhap
    FROM phieu_nhap_ct pnct
    JOIN phieu_nhap pn ON pn.id = pnct.phieu_nhap_id
    WHERE pn.trang_thai <> 'da_huy'
    GROUP BY pnct.san_pham_id
  ) nhap ON nhap.san_pham_id = sp.id
  LEFT JOIN (
    SELECT hdct.san_pham_id, SUM(hdct.so_luong) AS tong_ban
    FROM hoa_don_ct hdct
    JOIN hoa_don hd ON hd.id = hdct.hoa_don_id
    WHERE hd.trang_thai <> 'da_huy'
    GROUP BY hdct.san_pham_id
  ) ban ON ban.san_pham_id = sp.id
  WHERE 1=1
";
$params = [];
if ($only_active === '1') {
  $sql .= " AND sp.trang_thai = 1";
}
if ($q !== '') {
  $sql .= " AND (sp.ma_san_pham LIKE ? OR sp.ten_san_pham LIKE ?)";
  $params[] = "%{$q}%";
  $params[] = "%{$q}%";
}
if ($cat_id > 0) {
  $sql .= " AND sp.loai_id = ?";
  $params[] = $cat_id;
}

// Get total count for pagination
$count_sql = "SELECT COUNT(*) FROM (" . $sql . ") AS total";
$count_st = $pdo->prepare($count_sql);
$count_st->execute($params);
$total_items = (int) $count_st->fetchColumn();
$total_pages = ceil($total_items / $limit);

$sql .= " ORDER BY sp.id DESC LIMIT $limit OFFSET $offset";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$role = (current_user()['vai_tro'] ?? '');

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-box"></i> Sản phẩm</h2>
  </div>
  <div class="actions" style="margin-top: 16px;">
    <form method="get" style="display:flex; gap:8px; align-items:center; flex-wrap: wrap;">
      <input name="q" placeholder="Tìm mã/tên sản phẩm" value="<?php echo e($q); ?>" style="width:260px;">

      <select name="cat_id" style="width:200px;">
        <option value="0">-- Tất cả loại --</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?php echo (int) $cat['id']; ?>" <?php echo $cat_id === (int) $cat['id'] ? 'selected' : ''; ?>>
            <?php echo e($cat['ten_loai']); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <select name="active" style="width:200px;">
        <option value="1" <?php echo $only_active === '1' ? 'selected' : ''; ?>>Chỉ sản phẩm hoạt động</option>
        <option value="0" <?php echo $only_active === '0' ? 'selected' : ''; ?>>Tất cả (kể cả ngừng)</option>
      </select>
      <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Lọc</button>
    </form>

    <?php if (in_array($role, ['quan_ly', 'chu'], true)): ?>
      <a class="btn" href="<?php echo e(url('san_pham/them.php')); ?>"><i class="fas fa-plus"></i> Thêm sản phẩm</a>
    <?php endif; ?>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th style="width: 80px; text-align: center;">Hình</th>
      <th style="width: 100px;">Mã SP</th>
      <th>Tên sản phẩm</th>
      <th style="width: 140px;">Danh mục</th>
      <th style="width: 70px;">ĐVT</th>
      <th style="width: 110px; text-align: right;">Giá nhập</th>
      <th style="width: 110px; text-align: right;">Giá bán</th>
      <th style="width: 90px; text-align: center;">Tồn</th>
      <th style="width: 110px; text-align: center;">Trạng thái</th>
      <th style="width: 120px; text-align: center;">Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td>
          <?php
          $img = $r['hinh_anh'] ?? '';
          if ($img):
            ?>
            <img src="<?php echo e(product_image_url($img)); ?>" alt=""
              style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border);">
          <?php else: ?>
            <div
              style="width: 50px; height: 50px; background: var(--bg-secondary); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: var(--muted);">
              <i class="fas fa-image"></i>
            </div>
          <?php endif; ?>
        </td>
        <td><code><?php echo e($r['ma_san_pham']); ?></code></td>
        <td><strong><?php echo e($r['ten_san_pham']); ?></strong></td>
        <td><?php echo e($r['ten_loai']); ?></td>
        <td><?php echo e($r['don_vi_tinh']); ?></td>
        <td><?php echo e(money($r['gia_nhap_mac_dinh'])); ?></td>
        <td><?php echo e(money($r['gia_ban_mac_dinh'])); ?></td>
        <td>
          <?php
          $ton = (int) ($r['ton_kho'] ?? 0);
          $badge_class = 'badge-ok';
          $icon = 'fa-check';
          if ($ton < 5) {
            $badge_class = 'badge-danger';
            $icon = 'fa-exclamation-triangle';
          } elseif ($ton <= 15) {
            $badge_class = 'badge-warn';
            $icon = 'fa-exclamation-circle';
          }
          ?>
          <span class="badge <?php echo $badge_class; ?>">
            <i class="fas <?php echo $icon; ?>"></i> <?php echo (string) $ton; ?>
          </span>
        </td>
        <td>
          <?php if ((int) $r['trang_thai'] === 1): ?>
            <span class="badge badge-ok"><i class="fas fa-check"></i> Hoạt động</span>
          <?php else: ?>
            <span class="badge badge-danger"><i class="fas fa-times"></i> Ngừng</span>
          <?php endif; ?>
        </td>
        <td class="actions">
          <?php if (in_array($role, ['quan_ly', 'chu'], true)): ?>
            <a class="btn btn-small btn-outline" href="<?php echo e(url('san_pham/sua.php?id=' . (int) $r['id'])); ?>">
              <i class="fas fa-edit"></i> Sửa
            </a>
            <a class="btn btn-small btn-danger" href="<?php echo e(url('san_pham/xoa.php?id=' . (int) $r['id'])); ?>"
              onclick="return confirm('Ngừng sử dụng sản phẩm này?');">
              <i class="fas fa-trash"></i> Xóa
            </a>
          <?php else: ?>
            <span class="muted">-</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php if ($total_pages > 1): ?>
  <div class="pagination">
    <a href="<?php echo url('san_pham/danh_sach.php?' . http_build_query(array_merge($_GET, ['page' => $page - 1]))); ?>"
      class="pagination-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
      <i class="fas fa-chevron-left"></i>
    </a>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
      <a href="<?php echo url('san_pham/danh_sach.php?' . http_build_query(array_merge($_GET, ['page' => $i]))); ?>"
        class="pagination-item <?php echo $i === $page ? 'active' : ''; ?>">
        <?php echo $i; ?>
      </a>
    <?php endfor; ?>

    <a href="<?php echo url('san_pham/danh_sach.php?' . http_build_query(array_merge($_GET, ['page' => $page + 1]))); ?>"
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