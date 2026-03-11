<form method="GET">
    <input type="text" name="search" placeholder="Cari buku">
    <button type="submit">Cari</button>
</form>

<?php
$conn = mysqli_connect("localhost","root","","perpustakaan");

$search = $_GET['search'];

$query = "SELECT * FROM books 
          WHERE title LIKE '%$search%' 
          OR author LIKE '%$search%'";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
    echo $row['title']." - ".$row['author']."<br>";
}
?>