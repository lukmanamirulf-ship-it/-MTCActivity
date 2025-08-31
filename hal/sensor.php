<?php
$sql = "SELECT *FROM datalog";  //PILIH DATABASE TABEL SENSOR
$result = mysqli_query($db, $sql); //HASIL QUERY SQL



// Handle delete multiple data
if (isset($_POST['delete_selected'])) {
    if (!empty($_POST['selected_rows'])) {
        $selected_ids = implode(",", $_POST['selected_rows']);
        $delete_sql = "DELETE FROM datalog WHERE no IN ($selected_ids)";

        if (mysqli_query($db, $delete_sql)) {
            $delete_success = "Data berhasil dihapus!";
        } else {
            $delete_error = "Error: " . mysqli_error($db);
        }
    } else {
        $delete_error = "Tidak ada data yang dipilih untuk dihapus.";
    }
}

$sql = "SELECT * FROM datalog";  //PILIH DATABASE TABEL SENSOR
$result = mysqli_query($db, $sql); //HASIL QUERY SQL
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Sensor</title>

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

        .content-header {
            padding: 15px 0.5rem;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .table th {
            background-color: #f8f9fa;
        }

        .action-column {
            width: 100px;
        }

        .select-all-checkbox {
            margin-right: 5px;
        }

        .table-container {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        .bulk-actions {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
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
                            <h1 class="m-0">Sensor</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Starter Page</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-container">
                                <div class="card-header">
                                    <h3 class="card-title">Riwayat Sensor</h3>
                                </div>

                                <?php if (isset($delete_success)): ?>
                                    <div class="alert alert-success"><?php echo $delete_success; ?></div>
                                <?php endif; ?>

                                <?php if (isset($delete_error)): ?>
                                    <div class="alert alert-danger"><?php echo $delete_error; ?></div>
                                <?php endif; ?>

                                <form method="post" action="" id="bulkActionForm">
                                    <div class="bulk-actions">
                                        <button type="button" class="btn btn-danger" id="deleteSelected">
                                            <i class="fas fa-trash"></i> Hapus Data Terpilih
                                        </button>
                                        <div class="form-check" style="display: inline-block; margin-left: 10px;">
                                            <input class="form-check-input" type="checkbox" id="selectAll">
                                            <label class="form-check-label" for="selectAll">
                                                Pilih Semua
                                            </label>
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <table id="example1" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Pilih</th>
                                                    <th>NO</th>
                                                    <th>Waktu</th>
                                                    <th>Nama PIC</th>
                                                    <th>Equipment</th>
                                                    <th>Deskripsi</th>
                                                    <th>Downtime</th>
                                                    <th>Duration</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_array($result)) {
                                                        ?>
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" name="selected_rows[]"
                                                                    value="<?php echo $row['no']; ?>" class="row-checkbox">
                                                            </td>
                                                            <td><?php echo $row['no']; ?></td>
                                                            <td><?php echo $row['waktu']; ?></td>
                                                            <td><?php echo $row['pic']; ?></td>
                                                            <td><?php echo $row['equipment']; ?></td>
                                                            <td><?php echo $row['deskripsi']; ?></td>
                                                            <td><?php echo $row['downtime']; ?></td>
                                                            <td><?php echo $row['duration']; ?></td>
                                                        </tr>
                                                        <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <tr>
                                                        <td colspan="8" class="text-center">Tidak ada data</td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th>Pilih</th>
                                                    <th>NO</th>
                                                    <th>Waktu</th>
                                                    <th>Nama PIC</th>
                                                    <th>Equipment</th>
                                                    <th>Deskripsi</th>
                                                    <th>Downtime</th>
                                                    <th>Duration</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <input type="hidden" name="delete_selected" value="1">
                                </form>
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
                "lengthChange": true,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');

            // Select all checkbox
            $('#selectAll').change(function () {
                $('.row-checkbox').prop('checked', this.checked);
            });

            // Delete selected rows
            $('#deleteSelected').click(function () {
                if ($('.row-checkbox:checked').length > 0) {
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data yang dipilih akan dihapus secara permanen!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $('#bulkActionForm').submit();
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Pilih setidaknya satu data untuk dihapus.',
                        confirmButtonColor: '#3085d6'
                    });
                }
            });

            // Uncheck select all when individual checkbox is unchecked
            $('.row-checkbox').change(function () {
                if (!this.checked) {
                    $('#selectAll').prop('checked', false);
                }
            });
        });
    </script>
</body>

</html>