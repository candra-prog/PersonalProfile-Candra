<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy">
      <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
      <div>
        <p class="eyebrow mb-1">Tambah Data</p>
        <h1 class="h3 mb-1">About Section</h1>
        <p class="text-muted mb-0">
          Form penambahan data untuk about section</p>
      </div>
    </div>
  </div>
  <?php 
  require 'function/AboutFunction.php';

  if (isset($_POST['submit'])){
      if (tambah($_POST) > 0){
          echo "<script>
          alert('Data berhasil ditambahkan');
          document.location.href = 'index.php?page=about';
          </script>";
      } else {
          echo "<script>
          alert('Data gagal ditambahkan!');
          </script>";
      }
  }
  ?>


  <form class="panel needs-validation" method="POST" enctype="multipart/form-data">
    <div class="row g-3">
      <div class="col-md-12">
        <label class="form-label" for="judul">Judul</label>
        <input class="form-control" id="judul" type="text" name="judul" required>
        <div class="invalid-feedback">Judul wajib di isi.</div>
      </div>
      <div class="col-md-12">
        <label class="form-label" for="gambar">Gambar About</label>
        <input class="form-control" id="gambar" type="file" name="gambar" required>
        <div class="invalid-feedback">Gambar wajib di input.</div>
      </div>
      <div class="col-md-12">
        <label class="form-label" for="deskripsi">Deskripsi About</label>
        <input class="form-control" id="deskripsi" type="text" name="deskripsi" required>
        <div class="invalid-feedback">Deskripsi wajib di isi.</div>
      </div>
    </div>
    <div class="d-flex justify-content-end mt-4">
      <button class="btn btn-primary" type="submit" name="submit">
        <i class="bi bi-send" aria-hidden="true">Submit </i>
      </button>
    </div>
  </form>