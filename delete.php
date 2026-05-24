
<?php 

session_start();
$conexion=mysqli_connect('localhost','root','','php_login_database');

require 'db/database.php';


if (isset($_SESSION['user_id'])) {
  $records = $conn->prepare('SELECT id, email, password FROM users WHERE id = :id');

  $records->bindParam(':id', $_SESSION['user_id']);
  $records->execute();
  $results = $records->fetch(PDO::FETCH_ASSOC);

  $user = null;

  if (count($results) > 0) {
    $user = $results;
  }
}
?>
<?php if(!empty($user)): ?>


<?php 

$conexion=mysqli_connect('localhost','root','','php_login_database');

require 'db/database.php';


if (isset($_SESSION['user_id'])) {
  $records = $conn->prepare('SELECT id, email, password FROM users WHERE id = :id');

  $records->bindParam(':id', $_SESSION['user_id']);
  $records->execute();
  $results = $records->fetch(PDO::FETCH_ASSOC);

  $user = null;

  if (count($results) > 0) {
    $user = $results;
  }
}
?>
<?php if(!empty($user)): ?>




<?php
$id= $_GET["id"];
if (!empty($id)) {
require_once 'db/conexion_db.php';
$sql = "DELETE FROM `product` WHERE `product`.`id` = '$id'";
mysqli_query($conex,$sql);
header('Location: home.php');
}else{

    header('Location: home.php');
    exit;
}

?>


<?php else: ?>

    <?php
    header('Location: home.php');
    exit;
    ?>
    <?php endif; ?>
<?php
  $sql="select * from php_login_database";


  ?>

<?php else: ?>

    <?php
    header('Location: home.php');
    exit;
    ?>

    <?php endif; ?>
<?php
  $sql="select * from php_login_database";


  ?>