<?php
require "connect.php";

if ($_SERVER['REQUEST_METHOD'] === "Post" && isset($_POST['add_books'])){
	$title = trim($_POST['title']);
	$pages = (int)$_POST['pages'];

	if ($title !== '' && $pages !== ''){
		$stmt = $pdo->prepare("INSERT INTO exam_books(title, pages) VALUES (:title, :pages)");
		$stmt->execute([
			'title'=> $title,
			'pages'=> $pages
		]);
		header("Location: index.php");
		exit;
	}
}

$books = $pdo->query("SELECT * FROM exam_books")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Book List</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Book Lists</h1>
	<form method="post" action="index.php">
		<label>Title: </label>
		<input type="text" name="title" required>

		<label>Pages: </label>
		<input type="number" name="pages" required>

		<button type="submit" name="add_books">Add</button>
	</form>
		<?php foreach($books as $book): ?>
			<div class="card">
				<div class="box">
					Title:<?= htmlspecialchars($book['title']) ?>
					Pages:<?= htmlspecialchars($book['pages'])?>
				</div>
			</div>
		<?php endforeach; ?>
	 
</body>
</html>