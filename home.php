<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #f4f6f9;
        color: #333;
    }

    nav {
        background: #111;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #fff;
    }
    nav a {
        color: #f1f1f1;
        text-decoration: none;
        margin-left: 15px;
        font-weight: bold;
    }
    nav a:hover {
        color: #ffcc00;
    }

    h1 {
        text-align: center;
        margin: 30px 0;
        font-size: 2.5rem;
        color: #222;
    }

    .gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        padding: 20px;
        max-width: 1200px;
        margin: auto;
    }

    .card {
        border-radius: 10px;
        background: #fff;
        text-align: center;
        padding: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 8px;
    }

    .card h3 {
        margin: 12px 0 8px;
        font-size: 1.2rem;
        color: #111;
    }

    .card p {
        font-size: 0.9rem;
        color: #555;
    }
</style>
<body>
    <h1>Our Premium Watches</h1>

<div class="gallery">
    <?php
    $result = $conn->query("SELECT * FROM watches");
    if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
    ?>
        <div class="card">
            <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['watchname']) ?>">
            <h3><?= htmlspecialchars($row['watchname']) ?></h3>
            <p><?= htmlspecialchars($row['watchdescription']) ?></p>
            <a href="add_to_cart.php"   class="btn btn-primary mt-4" style="width:150px; font-size:20px">add to cart</a>
        </div>
    <?php
        endwhile;
    else:
        echo "<p>No watches available.</p>";
    endif;
    ?>
    <?php
 
  $searchTerm = '';
  if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchTerm = mysqli_real_escape_string($conn, $_GET['search']);
     $sql = "SELECT * FROM admin WHERE `watchname` LIKE '%$searchTerm%'";
} 
else 
{
  $sql ="SELECT * FROM admin";
}
  ?>

<?php
if($result=mysqli_query($conn,$sql))
{
  echo '<div class="row 10rem">';
  while($row=mysqli_fetch_array($result))
  {
       $btitle = $row['watchname'];
       $bdesc= $row['watchdescription'];
       $img= $row['image'];
       $id=$row['id'];
?> 
    <div class="card" id="html" style="width: 15rem;">
      <img src="<?=  $img; ?>" class="card-img-top"  alt="Image Not Found" style="width:15rem; height:23rem;">
        <div class="card-body">
          <div class="card-title">
          <h5  style="width: 20rem;"><?php echo $btitle;?></h5>
          </div>
            <a href="html.php?id=<?= $id;?>"   class="btn btn-primary mt-4" style="width:150px; font-size:20px">View</a>
        </div>
    </div>
<?php } } ?>
</div>

</body>
</html> -->