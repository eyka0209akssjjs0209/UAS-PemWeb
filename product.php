<?php 
session_start(); 
require_once "koneksi.php"; 

// Cek login 
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit(); 
} 

// Ambil data produk
$query = mysqli_query($conn, "SELECT * FROM products ORDER BY id_p ASC"); 
?> 
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Project UAS | Data Produk</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto"> 
      <li class="nav-item mr-3 mt-1"> 
        <strong><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></strong> 
      </li> 
      <li class="nav-item"> 
        <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin logout?')"> 
          <i class="fas fa-sign-out-alt"></i> Logout 
        </a> 
      </li> 
    </ul> 
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="dashboard.php" class="brand-link">
      <span class="brand-text font-weight-light pl-3">Project UAS</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="dashboard.php" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="user.php" class="nav-link">
              <i class="nav-icon fas fa-users"></i>
              <p>Data User</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="product.php" class="nav-link active">
              <i class="nav-icon fas fa-box"></i>
              <p>Data Produk</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Kelola Data Produk</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Daftar Produk Toko</h3>
              <div class="card-tools">
                <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahProduk">
                  <i class="fas fa-plus"></i> Tambah Produk
                </a>
              </div>
            </div>
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $no = 1;
                  while($row = mysqli_fetch_assoc($query)) { 
                  ?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['nama_p']); ?></td>
                    <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                    <td><?php echo $row['stok']; ?></td>
                    <td>
                      <?php if($row['status'] == '1' || $row['status'] == 'Aktif'): ?>
                        <span class="badge badge-success">Tersedia</span>
                      <?php else: ?>
                        <span class="badge badge-danger">Habis</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalEditProduk<?= $row['id_p']; ?>">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <a href="product_delete.php?id=<?php echo $row['id_p']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                        <i class="fas fa-trash"></i> Delete
                      </a>
                    </td>
                  </tr>

                  <div class="modal fade" id="modalEditProduk<?= $row['id_p']; ?>" role="dialog"> 
                    <div class="modal-dialog"> 
                      <div class="modal-content"> 
                        <div class="modal-header"> 
                          <h4 class="modal-title">Update Data Produk</h4> 
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div> 
                        <div class="modal-body"> 
                          <form role="form" action="edit_product.php" method="post"> 
                            <input type="hidden" name="id_p" value="<?= $row['id_p']; ?>"> 
                            <div class="form-group"> 
                              <label>Nama Produk</label> 
                              <input type="text" name="nama_p" class="form-control" value="<?= htmlspecialchars($row['nama_p']); ?>" required>       
                            </div> 
                            <div class="form-group"> 
                              <label>Harga Beli</label> 
                              <input type="number" name="harga_beli" class="form-control" value="<?= $row['harga_beli']; ?>" required>       
                            </div> 
                            <div class="form-group"> 
                              <label>Harga Jual</label> 
                              <input type="number" name="harga_jual" class="form-control" value="<?= $row['harga_jual']; ?>" required>       
                            </div> 
                            <div class="form-group"> 
                              <label>Stok</label> 
                              <input type="number" name="stok" class="form-control" value="<?= $row['stok']; ?>" required>       
                            </div>
                            <div class="form-group"> 
                              <label>Status</label> 
                              <select name="status" class="form-control">
                                <option value="1" <?= ($row['status'] == '1') ? 'selected' : ''; ?>>Tersedia (1)</option>
                                <option value="0" <?= ($row['status'] == '0') ? 'selected' : ''; ?>>Habis (0)</option>
                              </select>       
                            </div> 
                            <div class="modal-footer">   
                              <button type="submit" name="submit" class="btn btn-success">Simpan Perubahan</button> 
                              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button> 
                            </div> 
                          </form> 
                        </div> 
                      </div> 
                    </div> 
                  </div>
                  <?php } ?>
                </tbody>
              </table>

              <div class="modal fade" id="modalTambahProduk" role="dialog"> 
                <div class="modal-dialog"> 
                  <div class="modal-content"> 
                    <div class="modal-header"> 
                      <h4 class="modal-title">Tambah Data Produk Baru</h4> 
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div> 
                    <div class="modal-body"> 
                      <form role="form" action="add_product.php" method="post"> 
                        <div class="form-group"> 
                          <label>Nama Produk</label> 
                          <input type="text" name="nama_p" class="form-control" placeholder="Masukkan nama produk..." required>       
                        </div> 
                        <div class="form-group"> 
                          <label>Harga Beli</label> 
                          <input type="number" name="harga_beli" class="form-control" placeholder="0" required>       
                        </div> 
                        <div class="form-group"> 
                          <label>Harga Jual</label> 
                          <input type="number" name="harga_jual" class="form-control" placeholder="0" required>       
                        </div> 
                        <div class="form-group"> 
                          <label>Stok</label> 
                          <input type="number" name="stok" class="form-control" placeholder="0" required>       
                        </div>
                        <div class="form-group"> 
                          <label>Status</label> 
                          <select name="status" class="form-control">
                            <option value="1">Tersedia (1)</option>
                            <option value="0">Habis (0)</option>
                          </select>       
                        </div> 
                        <div class="modal-footer">   
                          <button type="submit" name="submit" class="btn btn-primary">Simpan Data</button> 
                          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button> 
                        </div> 
                      </form> 
                    </div> 
                  </div> 
                </div> 
              </div>
              </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block"><b>Version</b> 3.0.0</div>
    <strong>Copyright &copy; 2014-2019 <a href="http://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
  </footer>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script>
  $(function () {
    $("#example1").DataTable();
  });
</script>
</body>
</html>