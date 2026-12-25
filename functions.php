<?php
/**
 * ATAKET WOOD - Shared code of every page
 * Session, form token, database queries and passwords.
 * الكود المشترك بين كل الصفحات: الجلسة ورمز النماذج والاستعلامات وكلمات السر
 */

include_once 'config.php';

if(session_status() === PHP_SESSION_NONE){
   // The browser keeps a random session number for 24 hours, never the number of the user.
   // يحتفظ المتصفح برقم جلسة عشوائي لمدة 24 ساعة، ولا يحتفظ أبدًا برقم المستخدم
   ini_set('session.gc_maxlifetime', '86400');
   ini_set('session.use_strict_mode', '1');
   session_set_cookie_params([
      'lifetime' => 86400,
      'path'     => '/',
      'secure'   => !empty($_SERVER['HTTPS']),
      'httponly' => true,
      'samesite' => 'Lax',
   ]);
   session_start();
}

// Every form carries a secret of this session. A form sent from another site does not know it and is refused.
// كل نموذج يحمل رمزًا سريًا من هذه الجلسة، والنموذج المرسل من موقع آخر لا يعرفه فيُرفض
$_SESSION['token'] = $_SESSION['token'] ?? bin2hex(random_bytes(32));

if($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], field('token'))){
   http_response_code(403);
   exit('Sayfanın süresi doldu. Lütfen sayfayı yenileyip tekrar deneyin. <a href="index.php">Mağazaya Dön</a>');
}

/**
 * Hidden field with the token, for use inside a form.
 */
function token_field(){
   return '<input type="hidden" name="token" value="'.$_SESSION['token'].'">';
}

/**
 * Text of a form field. A missing field counts as empty.
 */
function field($name){
   $value = $_POST[$name] ?? '';
   return is_string($value) ? $value : '';
}

/**
 * Quantity of a product: a whole number from 1 to 999.
 */
function quantity($name){
   return max(1, min(999, (int)field($name)));
}

/**
 * Runs a query with prepared values.
 * The values travel apart from the SQL text, so nothing that a visitor types can become part of the query.
 * تُرسل القيم منفصلة عن نص الاستعلام، فلا يصبح ما يكتبه الزائر جزءًا منه
 */
function db_query($conn, $sql, $values = []){
   $statement = mysqli_prepare($conn, $sql);
   if($values){
      mysqli_stmt_bind_param($statement, str_repeat('s', count($values)), ...$values);
   }
   mysqli_stmt_execute($statement);
   return mysqli_stmt_get_result($statement);
}

/**
 * Tells whether another account already uses this e-mail address.
 */
function email_is_taken($conn, $email, $except_id = 0){
   $select = db_query($conn, "SELECT id FROM `user_form` WHERE email = ? AND id != ?", [$email, $except_id]);
   return mysqli_num_rows($select) > 0;
}

/**
 * Compares a typed password with the saved one.
 * Accounts of the first version have an md5 password. The first correct sign-in replaces it with a bcrypt hash.
 * حسابات النسخة الأولى كلماتها محفوظة بطريقة قديمة، وأول دخول صحيح يستبدلها بالطريقة الجديدة
 */
function password_is_right($conn, $user, $password){
   $is_old = hash_equals($user['password'], md5($password));

   if(!$is_old && !password_verify($password, $user['password'])){
      return false;
   }
   if($is_old || password_needs_rehash($user['password'], PASSWORD_DEFAULT)){
      save_password($conn, $user['id'], $password);
   }
   return true;
}

function save_password($conn, $user_id, $password){
   db_query($conn, "UPDATE `user_form` SET password = ? WHERE id = ?", [password_hash($password, PASSWORD_DEFAULT), $user_id]);
}
