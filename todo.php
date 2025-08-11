<?php
$koneksi = mysqli_connect('localhost','root','','ukk_todolist');

// Hitung tanggal besok
$min_date = date('Y-m-d', strtotime('+1 day'));

//Tambah Task
if (isset($_POST['add_task'])) {
    $task = $_POST['task'];
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    if (!empty($task) && !empty($priority) && !empty($due_date)) {
        mysqli_query($koneksi, "INSERT INTO tasks VALUES('','$task','$priority','$due_date','0')");
        echo "<script>alert('Data berhasil disimpan');</script>";
    } else {
        echo "<script>alert('Semua Kolom Harus Diisi!');</script>";
    }
}

// menandai task selesai
if (isset($_GET['complete'])) {
    $id = $_GET['complete'];
    mysqli_query($koneksi, "UPDATE tasks SET status=1 WHERE id=$id");
    echo "<script>alert('Data berhasil di Perbarui');</script>";
    header('Location:todo.php');
}

//menghapus task
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM tasks WHERE id=$id");
    echo "<script>alert('Data berhasil di Hapus');</script>";
    header('Location:todo.php');
}

$result = mysqli_query($koneksi, "SELECT * FROM tasks ORDER BY status ASC, priority DESC, due_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Todo List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2 {
            margin-top: 20px;
            color: #333;
        }

        form {
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 20px;
            border-radius: 8px;
        }

        label {
            font-weight: 600;
            margin-top: 10px;
        }

        .btn-primary {
            background-color: rgba(0, 17, 255, 1);
            border-color: rgba(55, 12, 243, 1);
            font-weight: bold;
        }

        .btn-success {
            background-color: rgb(23, 188, 97);
            border: none;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        table {
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }

        table th {
            background-color: rgba(14, 57, 247, 1);
            color: white;
        }

        table td, table th {
            vertical-align: middle;
            text-align: center;
        }

        .btn {
            margin: 2px;
        }

        .text-center {
            text-align: center !important;
        }

        @media (max-width: 576px) {
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-2">
        <div class="logout">
            <a href="index.php" style="background-color: #33d656ff; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px;">Back</a>
        </div>

        <div class="container mt-2">
            <h2 class="text-center">Aplikasi Todo List</h2>
            <form method="POST" class="border rounded bg-light p-2">
                <label class="form-label">Nama Task</label>
                <input type="text" name="task" class="form-control" placeholder="Masukkan Task Baru" autocomplete="off" autofocus required>

                <label class="form-label">Prioritas</label>
                <select name="priority" class="form-control" required>
                    <option value="">--Pilih Prioritas--</option>
                    <option value="1">Low</option>
                    <option value="2">Medium</option>
                    <option value="3">High</option>
                </select>

                <label class="form-label">Tanggal</label>
                <input type="date" name="due_date" class="form-control"
                    min="<?php echo $min_date; ?>"
                    value="<?php echo $min_date; ?>"
                    required>

                <button class="btn btn-primary w-100 mt-2" name="add_task">Tambah</button>
            </form>

            <hr>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Task</th>
                        <th>Prioritas</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row['task']; ?></td>
                                <td>
                                    <?php
                                    if ($row['priority'] == 1) echo "Low";
                                    else if ($row['priority'] == 2) echo "Medium";
                                    else echo "High";
                                    ?>
                                </td>
                                <td><?php echo $row['due_date']; ?></td>
                                <td>
                                    <?php
                                    if ($row['status'] == 0) {
                                        echo '<span class="btn btn-warning btn-sm disabled">Belum Selesai</span>';
                                    } else {
                                        echo '<span class="btn btn-success btn-sm disabled">Selesai</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 0) { ?>
                                        <a href="?complete=<?php echo $row['id'] ?>" class="btn btn-success">Selesai</a>
                                    <?php } ?>
                                    <a href="?delete=<?php echo $row['id'] ?>" class="btn btn-danger">Hapus</a>
                                </td>
                            </tr>
                        <?php }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>Tidak ada Data</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
