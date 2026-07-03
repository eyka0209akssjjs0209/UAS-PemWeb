<?php 
session_start(); 
require_once "koneksi.php"; 

// Cek login 
if (!isset($_SESSION['login'])) { 
    header("Location: login.php"); 
    exit(); 
} 

// Ambil data user
$query = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC"); 
?> 
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Project UAS | Data User</title>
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
            <a href="user.php" class="nav-link active">
              <i class="nav-icon fas fa-users"></i>
              <p>Data User</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="product.php" class="nav-link">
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
            <h1>Kelola Data User</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Daftar Pengguna Sistem</h3>
              <div class="card-tools">
                <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambahUser">
                  <i class="fas fa-plus"></i> Tambah User
                </a>
              </div>
            </div>
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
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
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td>
                      <?php if($row['status'] == '1' || $row['status'] == 'Aktif'): ?>
                        <span class="badge badge-success">Aktif</span>
                      <?php else: ?>
                        <span class="badge badge-danger">Tidak Aktif</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalEditUser<?= $row['id']; ?>">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <a href="user_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus user ini?')">
                        <i class="fas fa-trash"></i> Delete
                      </a>
                    </td>
                  </tr>

                  <div class="modal fade" id="modalEditUser<?= $row['id']; ?>" role="dialog"> 
                    <div class="modal-dialog"> 
                      <div class="modal-content"> 
                        <div class="modal-header"> 
                          <h4 class="modal-title">Update Data User</h4> 
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div> 
                        <div class="modal-body"> 
                          <form role="form" action="ubah.php" method="post"> 
                            <input type="hidden" name="id_user" value="<?= $row['id']; ?>"> 
                            <div class="form-group"> 
                              <label>Username</label> 
                              <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($row['username']); ?>" required>       
                            </div> 
                            <div class="form-group"> 
                              <label>Password Baru</label> 
                              <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah">       
                            </div> 
                            <div class="form-group"> 
                              <label>Nama Lengkap</label> 
                              <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($row['nama_lengkap']); ?>" required>       
                            </div> 
                            <div class="form-group"> 
                              <label>Status</label> 
                              <select name="status" class="form-control">
                                <option value="1" <?= ($row['status'] == '1' || $row['status'] == 'Aktif') ? 'selected' : ''; ?>>Aktif (1)</option>
                                <option value="0" <?= ($row['status'] == '0' || $row['status'] == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif (0)</option>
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

              <div class="modal fade" id="modalTambahUser" role="dialog"> 
                <div class="modal-dialog"> 
                  <div class="modal-content"> 
                    <div class="modal-header"> 
                      <h4 class="modal-title">Tambah Data User Baru</h4> 
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div> 
                    <div class="modal-body"> 
                      <form role="form" action="add_user.php" method="post"> 
                        <div class="form-group"> 
                          <label>Username</label> 
                          <input type="text" name="username" class="form-control" placeholder="Masukkan username baru..." required>       
                        </div> 
                        <div class="form-group"> 
                          <label>Password</label> 
                          <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>       
                        </div> 
                        <div class="form-group"> 
                          <label>Nama Lengkap</label> 
                          <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap..." required>       
                        </div> 
                        <div class="form-group"> 
                          <label>Status</label> 
                          <select name="status" class="form-control">
                            <option value="1">Aktif (1)</option>
                            <option value="0">Tidak Aktif (0)</option>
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