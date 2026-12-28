        <div class="container-fluid px-3 px-lg-4 py-4">
          <div class="page-heading">
            <div class="page-heading-copy">
              <span class="page-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
              <div>
                <p class="eyebrow mb-1">Tambah Data</p>
                <h1 class="h3 mb-1">Portfolio Section</h1>
                <p class="text-muted mb-0">
                  Form penambahan data untuk Portfolio section</p>
              </div>
            </div>
          </div>
          <?php
          require 'function/PortfolioFunction.php';

          if (isset($_POST['submit'])) {
            if (tambah($_POST) > 0) {
              echo "<script>
              alert('Data berhasil ditambahkan');
              document.location.href = 'index.php?page=portfolio';
              </script>";
            } else {
              echo "<script>
              alert('Data gagal ditambahkan!');
              </script>";
            }
          }
          ?>

          <form class="panel needs-validation" method="POST" enctype="multipart/form-data" novalidate>
            <div class="panel-header">
              <div>
                <h2 class="h5 mb-1 section-title">
                  <i class="bi bi-ui-checks-grid" aria-hidden="true">
                  </i>
                  <span>Form Portfolio</span>
                </h2>
                <p class="text-muted mb-0">isi data portfolio dengan benar.</p>
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label" for="judul">Judul</label>
                    <input class="form-control" id="judul" type="text" name="judul" required>
                    <div class="invalid-feedback">Judul wajib di isi.</div>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="gambar">Gambar Portfolio</label>
                    <input class="form-control" id="gambar" type="file" name="gambar" required>
                    <div class="invalid-feedback">Gambar wajib di input.</div>
                  </div>
                  <div class="col-12">
                    <label class="form-label" for="deskripsi">Deskripsi About</label>
                    <input class="form-control" id="deskripsi" type="text" name="deskripsi" required>
                    <div class="invalid-feedback">Deskripsi wajib di isi.</div>
                  </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                  <a href="index.php?page=portfolio" class="btn btn-secondary">kembali</a>
                  <button class="btn btn-primary" type="submit" name="submit">
                    <i class="bi bi-send" aria-hidden="true"></i>Submit Form
                  </button>
                </div>
              </div>
            </div>
          </form>