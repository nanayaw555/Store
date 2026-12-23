<?php
require dirname(__DIR__).'/app/bootstrap.php';
$type=$_GET['type']??''; $id=(int)($_GET['id']??0);
if($type==='product'){$q=db()->prepare('SELECT id,name,price FROM products WHERE id=? AND active=1');}
elseif($type==='listing'){$q=db()->prepare("SELECT id,title AS name,asking_price AS price FROM listings WHERE id=? AND status='approved'");}
else{http_response_code(400);exit('Invalid item.');}
$q->execute([$id]);$item=$q->fetch();if(!$item){http_response_code(404);exit('Item not found.');}
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){try{check_csrf();$name=trim($_POST['customer_name']??'');$contact=trim($_POST['customer_contact']??'');$ref=trim($_POST['momo_reference']??'');if($name===''||$contact===''||$ref==='')throw new RuntimeException('Complete all required fields.');$proof=upload_image('proof','payments');if(!$proof)throw new RuntimeException('Upload your payment screenshot.');$orderRef='ICE'.strtoupper(bin2hex(random_bytes(4)));$s=db()->prepare("INSERT INTO orders(order_ref,customer_name,customer_contact,item_type,item_id,item_name,amount,momo_reference,proof_path) VALUES(?,?,?,?,?,?,?,?,?)");$s->execute([$orderRef,$name,$contact,$type,$id,$item['name'],$item['price'],$ref,$proof]);$success="Order submitted. Your reference is $orderRef. Payment remains pending until independently verified.";}catch(Throwable $e){$error=$e->getMessage();}}
$pageTitle='Checkout — ICEMAN STORE';require dirname(__DIR__).'/app/header.php';?>
<section class="form-panel"><span class="eyebrow">SECURE ORDER REQUEST</span><h1>Checkout</h1><div class="order-summary"><span><?=e($item['name'])?></span><strong><?=money($item['price'])?></strong></div>
<?php if($success): ?><div class="alert success"><?=e($success)?></div><?php else: ?>
<div class="momo"><b>Pay directly by MTN MoMo</b><p>Number: <strong><?=e(setting('MTN_MOMO_NUMBER','Set MoMo number in .env'))?></strong><br>Account name: <strong><?=e(setting('MTN_MOMO_NAME','Set MoMo name in .env'))?></strong></p><small>Confirm the recipient name and amount before sending. Never share your MoMo PIN or OTP.</small></div>
<?php if($error): ?><div class="alert"><?=e($error)?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf())?>"><label>Your name<input name="customer_name" required maxlength="100"></label><label>Phone / contact<input name="customer_contact" required maxlength="100"></label><label>MoMo transaction reference<input name="momo_reference" required maxlength="100"></label><label>Payment screenshot<input type="file" name="proof" accept="image/jpeg,image/png,image/webp" required></label><button class="btn primary" type="submit">Submit order for review</button></form><?php endif; ?></section>
<?php require dirname(__DIR__).'/app/footer.php'; ?>
