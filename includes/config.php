<?php
session_start();
define('SITE_NAME', 'BER VAN YAPI İNŞ. LTD. ŞTİ.');
define('WHATSAPP_NUMBER', '905072872760');
define('EKREM_PHONE', '0507 287 27 60');
define('DAVUT_PHONE', '0544 578 21 65');
define('ADMIN_USER', 'admin');
define('ADMIN_PASS_HASH', '$2y$12$1yogfyfC/c4OQf9yV1vwSOyW2.69ZkwrgX6YV8HNV4K5e4rRswhRa');
define('PROPERTIES_FILE', __DIR__.'/../data/properties.json');
define('PROJECTS_FILE', __DIR__.'/../data/projects.json');
define('SETTINGS_FILE', __DIR__.'/../data/settings.json');
function e($v){return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');}
function clean($v){return trim(strip_tags((string)$v));}
function json_read($file){ if(!file_exists($file)) return []; $data=json_decode(file_get_contents($file), true); return is_array($data)?$data:[]; }
function json_write($file,$data){ if(!is_dir(dirname($file))) mkdir(dirname($file),0775,true); file_put_contents($file,json_encode(array_values($data),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE)); }
function is_admin(){return !empty($_SESSION['admin_logged_in']);}
function require_admin(){ if(!is_admin()){header('Location: login.php'); exit;} }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_check(){ if($_SERVER['REQUEST_METHOD']==='POST' && (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf']??'', $_POST['csrf']))){ http_response_code(403); die('Güvenlik doğrulaması başarısız.'); } }
function upload_image($field,$folder,$old=''){
  if(empty($_FILES[$field]['name'])) return $old;
  if($_FILES[$field]['error']!==UPLOAD_ERR_OK) return $old;
  if($_FILES[$field]['size'] > 5*1024*1024) return $old;
  $ext=strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
  if(!in_array($ext,['jpg','jpeg','png','webp','gif'])) return $old;
  $dir=__DIR__.'/../uploads/'.$folder; if(!is_dir($dir)) mkdir($dir,0775,true);
  $name=uniqid($folder.'_').'.'.$ext;
  if(move_uploaded_file($_FILES[$field]['tmp_name'],$dir.'/'.$name)) return 'uploads/'.$folder.'/'.$name;
  return $old;
}
function money($v){ $v=preg_replace('/[^0-9.]/','',(string)$v); return $v!=='' ? number_format((float)$v,0,',','.').' TL' : 'Fiyat Sorunuz'; }
function whatsapp_link($message='Merhaba, BER VAN YAPI hakkında bilgi almak istiyorum.'){ return 'https://wa.me/'.WHATSAPP_NUMBER.'?text='.rawurlencode($message); }
function setting($key,$default=''){ $s=json_read(SETTINGS_FILE); return $s[$key]??$default; }
function asset($path){ return $path; }
?>
