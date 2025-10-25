<?php
require_once __DIR__.'/../lib/helpers.php'; require_login(url('checkout_info.php'));
if(!csrf_check($_POST['csrf']??'')){ http_response_code(400); exit('CSRF'); }
ensure_session(); $_SESSION['checkout']=['address'=>trim($_POST['address']??''),'doc'=>trim($_POST['doc']??''),'phone'=>trim($_POST['phone']??''),'method'=>'delivery'];
header('Location: '.url('checkout_payment.php'));
?>