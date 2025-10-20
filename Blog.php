<?php
  include 'koneksi.php';

  $query = "SELECT * FROM umkm";
  $result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog Produk UMKM</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-orange-50 text-gray-800 font-sans text-xl">
  <header class="flex items-center justify-between p-6 shadow-md">
    <h1 class="text-4xl font-bold text-blue-300">GoPub.UMKM </h1>
    <nav class="space-x-6 hidden md:block ">
      <a href="index.html" class="text-gray-700 hover:text-blue-400">DashBoard</a>
      <a href="Blog.php" class="text-gray-700 hover:text-blue-400">Blog</a>
      <a href="Education.html" class="text-gray-700 hover:text-blue-400">Education</a>
      <a href="Registration.php" class="text-gray-700 hover:text-blue-400">Registration</a>
      <a href="contact.html" class="text-gray-700 hover:text-blue-400">Contact</a>
    </nav>
  </header>

  <main class="container mx-auto p-6">
    <section class="mb-10">
      <h2 class="text-xl font-semibold text-gray-800 mb-4">Blog Produk UMKM</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

      <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <div class="bg-white rounded-lg shadow p-4">
          <img src="fotoUmkm/<?= $row['gambar']; ?>" class="w-full h-40 object-cover rounded mb-3">
          <h3 class="text-lg font-semibold text-gray-800"><?php echo $row['nama_umkm']; ?></h3>
          <p class="text-gray-600"><?php echo $row['deskripsi']; ?></p>
        </div>
      <?php endwhile; ?>

      </div>
    </section>
  </main>

  <footer class="bg-orange-50 text-gray-700 text-center p-4">
    <p>2025 New Revision with CasdeVierta. All Rights Reserved.</p>
  </footer>
</body>
</html>
