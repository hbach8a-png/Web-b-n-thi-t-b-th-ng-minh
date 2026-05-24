<?php
session_start();
require_once __DIR__.'/commons/env.php';
require_once __DIR__.'/commons/function.php';

// Load BaseModel trước, sau đó load các model/controller còn lại để tránh lỗi class not found.
require_once __DIR__.'/models/BaseModel.php';
foreach (glob(__DIR__.'/models/*.php') as $file) {
    if (basename($file) !== 'BaseModel.php') require_once $file;
}
foreach (glob(__DIR__.'/controllers/*.php') as $file) require_once $file;

$act = $_GET['act'] ?? '';

try {
    switch($act){
        case '': (new HomeController())->index(); break;
        case 'about': (new HomeController())->about(); break;
        case 'login': (new AuthController())->login(); break;
        case 'handle-login': (new AuthController())->handleLogin(); break;
        case 'register': (new AuthController())->register(); break;
        case 'handle-register': (new AuthController())->handleRegister(); break;
        case 'logout': (new AuthController())->logout(); break;
        case 'products': (new ShopController())->products(); break;
        case 'product-detail': (new ShopController())->detail(); break;
        case 'review-store': (new ShopController())->review(); break;
        case 'cart': (new CartController())->index(); break;
        case 'cart-add': (new CartController())->add(); break;
        case 'cart-update': (new CartController())->update(); break;
        case 'cart-remove': (new CartController())->remove(); break;
        case 'cart-clear': (new CartController())->clear(); break;
        case 'checkout': (new OrderController())->checkout(); break;
        case 'place-order': (new OrderController())->place(); break;
        case 'my-orders': (new OrderController())->myOrders(); break;
        case 'order-detail': (new OrderController())->detail(); break;
        case 'admin-dashboard': (new AdminController())->dashboard(); break;
        case 'admin-categories': (new AdminController())->categories(); break;
        case 'admin-category-create': (new AdminController())->categoryCreate(); break;
        case 'admin-category-store': (new AdminController())->categoryStore(); break;
        case 'admin-category-edit': (new AdminController())->categoryEdit(); break;
        case 'admin-category-update': (new AdminController())->categoryUpdate(); break;
        case 'admin-category-delete': (new AdminController())->categoryDelete(); break;
        case 'admin-products': (new AdminController())->products(); break;
        case 'admin-product-create': (new AdminController())->productCreate(); break;
        case 'admin-product-store': (new AdminController())->productStore(); break;
        case 'admin-product-edit': (new AdminController())->productEdit(); break;
        case 'admin-product-update': (new AdminController())->productUpdate(); break;
        case 'admin-product-delete': (new AdminController())->productDelete(); break;
        case 'admin-orders': (new AdminController())->orders(); break;
        case 'admin-order-detail': (new AdminController())->orderDetail(); break;
        case 'admin-order-update': (new AdminController())->orderUpdate(); break;
        case 'admin-users': (new AdminController())->users(); break;
        case 'admin-user-toggle': (new AdminController())->userToggle(); break;
        case 'admin-reviews': (new AdminController())->reviews(); break;
        case 'admin-review-approve': (new AdminController())->reviewApprove(); break;
        case 'admin-review-delete': (new AdminController())->reviewDelete(); break;
        case 'debug': require PATH_ROOT.'debug.php'; break;
        default: http_response_code(404); view('404');
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<!doctype html><html lang="vi"><head><meta charset="utf-8"><title>Lỗi project</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body class="container py-5">';
    echo '<div class="alert alert-danger"><h3>Project đang bị lỗi nên trang trắng</h3>';
    echo '<p><b>Lỗi:</b> '.htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8').'</p>';
    echo '<p><b>File:</b> '.htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8').'</p>';
    echo '<p><b>Dòng:</b> '.(int)$e->getLine().'</p></div>';
    echo '<pre class="bg-light p-3 border rounded">'.htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, 'UTF-8').'</pre>';
    echo '<a class="btn btn-dark" href="'.BASE_URL.'?act=debug">Mở trang kiểm tra debug</a> ';
    echo '<a class="btn btn-warning" href="'.BASE_URL.'">Về trang chủ</a>';
    echo '</body></html>';
}
