<?php
// Koneksi ke database (sesuaikan dengan konfigurasi Anda)
$db = mysqli_connect("localhost", "root", "", "report_mtc");

// Cek koneksi
if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

$success_message = "";
$error_message = "";

if (isset($_POST['tambah'])) {
    $pic = mysqli_real_escape_string($db, $_POST['pic']);
    $equipment = mysqli_real_escape_string($db, $_POST['equipment']);
    $downtime = mysqli_real_escape_string($db, $_POST['downtime']);
    $deskripsi = mysqli_real_escape_string($db, $_POST['deskripsi']);
    $duration = mysqli_real_escape_string($db, $_POST['duration']);

    // Perbaikan query INSERT (mengganti titik dengan koma)
    $sql = "INSERT INTO datalog (pic, equipment, downtime, deskripsi, duration) 
            VALUES ('$pic', '$equipment', '$downtime', '$deskripsi', '$duration')";

    if (mysqli_query($db, $sql)) {
        $success_message = "Data berhasil disimpan!";
    } else {
        $error_message = "Error: " . $sql . "<br>" . mysqli_error($db);
    }
}

$sql = "SELECT * FROM datalog";
$result = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Maintenance</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card-primary.card-outline {
            border-top: 3px solid #007bff;
        }

        .content-header {
            padding: 15px 0.5rem;
        }

        .main-header {
            box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0069d9;
            border-color: #0062cc;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0 text-dark">Input Data Maintenance Activity</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Maintenance</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h3 class="card-title">Form Input Data Maintenance</h3>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($error_message)): ?>
                                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                                    <?php endif; ?>

                                    <form method="post" action="">
                                        <div class="form-group">
                                            <label>Nama PIC</label>
                                            <input type="text" name="pic" class="form-control" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Equipment</label>
                                            <input type="text" name="equipment" class="form-control" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Downtime</label>
                                            <select class="form-control" name="downtime" required>
                                                <option value="">Pilih Status</option>
                                                <option value="Yes">Yes</option>
                                                <option value="No">No</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Deskripsi Pekerjaan</label>
                                            <textarea name="deskripsi" class="form-control" rows="3"
                                                required></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="durationMinutes">Duration (minutes)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i
                                                            class="fas fa-stopwatch"></i></span>
                                                </div>
                                                <input name="duration" type="number" class="form-control"
                                                    id="durationMinutes" min="1" max="1440" step="1"
                                                    placeholder="Enter minutes (1-1440)" required>
                                            </div>
                                            <small class="form-text text-muted">1440 minutes = 24 hours</small>
                                        </div>

                                        <div class="card-footer">
                                            <button name="tambah" type="submit" class="btn btn-primary">Submit</button>
                                            <button type="reset" class="btn btn-default">Reset</button>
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

    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    <!-- DataTables & Plugins -->
    <script src="plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="plugins/jszip/jszip.min.js"></script>
    <script src="plugins/pdfmake/pdfmake.min.js"></script>
    <script src="plugins/pdfmake/vfs_fonts.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

    <script>
        $(function () {
            $("#example1").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        });

        // Tampilkan popup jika data berhasil disimpan
        <?php if (!empty($success_message)): ?>
            $(document).ready(function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '<?php echo $success_message; ?>',
                    confirmButtonColor: '#007bff',
                    confirmButtonText: 'OK'
                });
            });
        <?php endif; ?>

        // Validasi form
        document.querySelector('form').addEventListener('submit', function (e) {
            let durationInput = document.getElementById('durationMinutes');
            if (durationInput.value < 1 || durationInput.value > 1440) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Masukkan durasi antara 1-1440 menit',
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    </script>
</body>

</html>