<?php
$title = 'Kiểm tra project';
include PATH_ROOT.'views/layouts/header.php';
?>
<h2>Kiểm tra nhanh project TechZone</h2>
<div class="card shadow-sm"><div class="card-body">
<p><b>BASE_URL:</b> <?= e(BASE_URL) ?></p>
<p><b>PATH_ROOT:</b> <?= e(PATH_ROOT) ?></p>
<p><b>PHP version:</b> <?= e(PHP_VERSION) ?></p>
<?php
$checks = [];
try {
    $db = connectDB();
    $checks[] = ['Kết nối database', true, 'OK'];
    foreach (['users','categories','products','orders','order_details','reviews'] as $table) {
        try {
            $count = $db->query("SELECT COUNT(*) c FROM `$table`")->fetch()['c'] ?? 0;
            $checks[] = ["Bảng $table", true, $count.' dòng'];
        } catch (Throwable $e) {
            $checks[] = ["Bảng $table", false, $e->getMessage()];
        }
    }
    try { (new Product())->paginate('', '', 1, 4); $checks[] = ['Query danh sách sản phẩm', true, 'OK']; } catch (Throwable $e) { $checks[] = ['Query danh sách sản phẩm', false, $e->getMessage()]; }
    try { (new Category())->all(true); $checks[] = ['Query danh mục', true, 'OK']; } catch (Throwable $e) { $checks[] = ['Query danh mục', false, $e->getMessage()]; }
} catch (Throwable $e) {
    $checks[] = ['Kết nối database', false, $e->getMessage()];
}
?>
<table class="table table-bordered"><tr><th>Mục kiểm tra</th><th>Trạng thái</th><th>Ghi chú</th></tr>
<?php foreach($checks as $c): ?>
<tr><td><?= e($c[0]) ?></td><td><?= $c[1] ? '<span class="badge bg-success">OK</span>' : '<span class="badge bg-danger">LỖI</span>' ?></td><td><?= e($c[2]) ?></td></tr>
<?php endforeach; ?>
</table>
<h5>Link test nhanh</h5>
<div class="d-flex flex-wrap gap-2">
<a class="btn btn-outline-dark" href="<?= BASE_URL ?>">Trang chủ</a>
<a class="btn btn-outline-dark" href="<?= BASE_URL ?>?act=products">Sản phẩm</a>
<a class="btn btn-outline-dark" href="<?= BASE_URL ?>?act=cart">Giỏ hàng</a>
<a class="btn btn-outline-dark" href="<?= BASE_URL ?>?act=login">Đăng nhập</a>
<a class="btn btn-outline-dark" href="<?= BASE_URL ?>?act=register">Đăng ký</a>
<a class="btn btn-warning" href="<?= BASE_URL ?>?act=admin-dashboard">Admin dashboard</a>
</div>
</div></div>
<?php include PATH_ROOT.'views/layouts/footer.php'; ?>
