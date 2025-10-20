<?php
session_start();
require_once("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $nama_umkm = $_POST['nama_umkm'];
    $deskripsi = $_POST['deskripsi'];
    $jenis_umkm = $_POST['jenis_umkm'];
    $kontak = $_POST['kontak'];
    $foto_name = null;
    // $id_user = $_SESSION['id_user']; // asumsinya sudah login

    // Proses upload file

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $folder = "fotoUmkm/";
        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = uniqid("IMG_") . "." . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $foto_name);
    }

    $stmt = $koneksi->prepare("INSERT INTO umkm (nama, nama_umkm, deskripsi, jenis_umkm, kontak, gambar) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $nama, $nama_umkm, $deskripsi, $jenis_umkm, $kontak, $foto_name);

    // if ($stmt->execute()) {
    //     echo "<script>alert('Laporan berhasil dikirim!'); window.location='../halaman/beranda.php';</script>";
    // } else {
    //     echo "<script>alert('Gagal mengirim laporan.'); window.history.back();</script>";
    // }

    if ($stmt->execute()) {
    echo "
    <script>
    window.onload = function() {
        const modal = document.createElement('div');
        modal.className = 'fixed top-0 left-0 w-full h-full bg-gray-500 bg-opacity-75 flex justify-center items-center z-50';
        modal.innerHTML = `
            <div class='bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden animate-fade-in-up'>
                <div class='bg-blue-50 p-6 flex justify-center'>
                    <div class='bg-blue-100 rounded-full p-3'>
                        <svg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='text-emerald-500'>
                            <polyline points='20 6 9 17 4 12'></polyline>
                        </svg>
                    </div>
                </div>
                <div class='p-6 text-center'>
                    <h3 class='text-2xl font-bold text-gray-800 mb-2'>Berhasil!</h3>
                    <p class='text-gray-600 mb-6'>Laporan Anda telah berhasil dikirim.</p>
                    <button id='btnOk' class='bg-blue-500 text-white px-4 py-2 rounded-lg w-full hover:bg-blue-600'>OK</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        document.getElementById('btnOk').addEventListener('click', function() {
            modal.remove(); // hilangkan modal
            window.location.href = 'index.html'; // redirect ke beranda
        });
    }
</script>

    ";
}
    else {
        echo "
    <script>
    window.onload = function() {
        const modal = document.createElement('div');
        modal.className = 'fixed top-0 left-0 w-full h-full bg-gray-500 bg-opacity-75 flex justify-center items-center z-50';
        modal.innerHTML = `
            <div class='bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden animate-fade-in-up'>
                <div class='bg-blue-50 p-6 flex justify-center'>
                    <div class='bg-blue-100 rounded-full p-3'>
                        <svg xmlns='http://www.w3.org/2000/svg' width='50' height='50' fill='none'
                          viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'
                          stroke-linecap='round' stroke-linejoin='round' class='text-red-500'>
                          <path d='M10.29 3.86L1.82 18a1 1 0 0 0 .86 1.5h18.64a1 1 0 0 0 .86-1.5L13.71 3.86a1 1 0 0 0-1.72 0z' />
                          <line x1='12' y1='9' x2='12' y2='13' />
                          <line x1='12' y1='17' x2='12.01' y2='17' />
                        </svg>

                        
                    </div>
                </div>
                <div class='p-6 text-center'>
                    <h3 class='text-2xl font-bold text-gray-800 mb-2'>Gagal!</h3>
                    <p class='text-gray-600 mb-6'>Laporan Anda gagal dikirim.</p>
                    <button id='btnOk' class='bg-blue-500 text-white px-4 py-2 rounded-lg w-full hover:bg-blue-600'>OK</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        document.getElementById('btnOk').addEventListener('click', function() {
            modal.remove(); // hilangkan modal
            
        });
    }
</script>

    ";
    }

    $stmt->close();
    $koneksi->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registrasi UMKM</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <a href=""></a>
  <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-xl">
    <h2 class="text-2xl font-bold mb-6 text-center">Form Registrasi UMKM</h2>
    <form class="space-y-4" action="#" method="POST" enctype="multipart/form-data">
      <!-- Nama -->
      <div>
        <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" id="nama" name="nama" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required />
      </div>

      <!-- Nama UMKM -->
      <div>
        <label for="nama_umkm" class="block text-sm font-medium text-gray-700">Nama UMKM</label>
        <input type="text" id="nama_umkm" name="nama_umkm" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required />
      </div>

      <!-- Deskripsi -->
      <div>
        <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required></textarea>
      </div>

      <!-- Jenis UMKM -->
      <div>
        <label for="jenis_umkm" class="block text-sm font-medium text-gray-700">Jenis UMKM</label>
        <select id="jenis_umkm" name="jenis_umkm" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required>
          <option value="">Pilih jenis</option>
          <option value="makanan">Makanan</option>
          <option value="fashion">Fashion</option>
          <option value="kerajinan">Kerajinan</option>
          <option value="jasa">Jasa</option>
          <option value="lainnya">Lainnya</option>
        </select>
      </div>

      <!-- Kontak -->
      <div>
        <label for="kontak" class="block text-sm font-medium text-gray-700">Kontak (No. HP / Email)</label>
        <input type="text" id="kontak" name="kontak" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" required />
      </div>

      <!-- Upload Gambar -->
      <div>
        <label for="gambar" class="block text-sm font-medium text-gray-700">Upload Gambar Produk</label>
        <input type="file" id="gambar" name="foto" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200" required />
      </div>

      <!-- Tombol Submit -->
      <div class="text-center">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">Daftar</button>
      </div>
    </form>
  </div>
</body>
</html>
