<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Loại sản phẩm';

$q = get_str('q', '');

$sql = "
  SELECT lsp.*,
    (SELECT COUNT(*) FROM san_pham sp WHERE sp.loai_id = lsp.id AND sp.trang_thai=1) AS so_san_pham
  FROM loai_san_pham lsp
  WHERE 1=1
";
$params = [];
if ($q !== '') {
  $sql .= " AND lsp.ten_loai LIKE ? ";
  $params[] = "%{$q}%";
}
$sql .= " ORDER BY lsp.id DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <div class="page-header" style="border:none; margin:0; padding:0;">
    <h2><i class="fas fa-tags"></i> Loại sản phẩm</h2>
  </div>
  <div class="actions" style="margin-top: 16px;">
    <form method="get" style="display:flex; gap:8px; align-items:center;">
      <input name="q" placeholder="Tìm tên loại" value="<?php echo e($q); ?>" style="width:260px;">
      <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Tìm</button>
    </form>
    <a class="btn" href="<?php echo e(url('loai_san_pham/them.php')); ?>"><i class="fas fa-plus"></i> Thêm loại</a>
  </div>
</div>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Tên loại</th>
      <th>Ghi chú</th>
      <th>Số sản phẩm</th>
      <th>Hành động</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo e((string) $r['id']); ?></td>
        <td><strong><?php echo e($r['ten_loai']); ?></strong></td>
        <td><?php echo e($r['ghi_chu']); ?></td>
        <td><span class="badge badge-info"><?php echo e((string) $r['so_san_pham']); ?></span></td>
        <td class="actions">
          <a class="btn btn-small btn-outline" href="<?php echo e(url('loai_san_pham/sua.php?id=' . (int) $r['id'])); ?>">
            <i class="fas fa-edit"></i> Sửa
          </a>
          <a class="btn btn-small btn-danger" href="<?php echo e(url('loai_san_pham/xoa.php?id=' . (int) $r['id'])); ?>"
            onclick="return confirm('Xóa loại này? Nếu đang có sản phẩm thì sẽ không xóa được.');">
            <i class="fas fa-trash"></i> Xóa
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>