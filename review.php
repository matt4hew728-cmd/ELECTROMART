<?php include("config.php"); session_start(); ?>
<form method="post">
  <input type="number" name="rating" min="1" max="5">
  <textarea name="comment"></textarea>
  <input type="hidden" name="product_id" value="<?php echo $_GET['id']; ?>">
  <input type="submit" value="Submit Review">
</form>

<?php
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
  $stmt = $conn->prepare("INSERT INTO reviews (product_id,user_id,rating,comment) VALUES (?,?,?,?)");
  $stmt->bind_param("iiis", $_POST['product_id'], $_SESSION['user_id'], $_POST['rating'], $_POST['comment']);
  $stmt->execute();
  echo "Review submitted!";
}
?>
