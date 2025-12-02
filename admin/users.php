<?php
include "connect.php";

$sql = "SELECT * FROM users ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Users — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <div class="brand">ExploreEra Admin</div>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="users.php" class="active">Users</a>
                <a href="admin_profile.php">Profile</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="search">Users Management</div>
                <div class="top-actions">
                    <a class="btn" href="index.php">Back</a>
                </div>
            </header>

            <section class="page">
                <h1 class="page-title">Users</h1>

                <div class="panel animated-panel">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th style="width:160px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $rank = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                <td>{$rank}</td>
                                <td>{$row['id']}</td>
                                <td>{$row['name']}</td>
                                <td>{$row['email']}</td>
                                <td>{$row['password']}</td>
                                <td>
                                    <button class='btn btn-edit' data-id='{$row['id']}'>Edit</button>
                                    <button class='btn btn-danger btn-delete' data-id='{$row['id']}'>Delete</button>
                                </td>
                            </tr>";
                                $rank++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script src="app.js"></script>
</body>

</html>