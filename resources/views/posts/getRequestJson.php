<html>
<head>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
</head>
<body>
    <div class="container">
        <h1>List Post</h1>
        <table class="table table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Content</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $rows = is_array($results ?? null) ? $results : [];

                    // Jika respons JSON terbungkus di key 'data' (mis. {"data": [...]})
                    if (isset($rows['data']) && is_array($rows['data'])) {
                        $rows = $rows['data'];
                    }

                    $hasRow = false;
                    foreach ($rows as $result) {
                        if (is_object($result)) {
                            $result = (array) $result;
                        }
                        if (!is_array($result) || !array_key_exists('id', $result)) {
                            continue;
                        }

                        $hasRow = true;
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars((string) ($result['id'] ?? '')) . "</td>";
                        echo "<td>" . htmlspecialchars((string) ($result['user_id'] ?? '')) . "</td>";
                        echo "<td>" . htmlspecialchars((string) ($result['title'] ?? '')) . "</td>";
                        echo "<td>" . htmlspecialchars((string) ($result['status'] ?? '')) . "</td>";
                        echo "<td>" . htmlspecialchars((string) ($result['content'] ?? '')) . "</td>";
                        echo "<td>" . htmlspecialchars((string) ($result['created_at'] ?? '')) . "</td>";
                        echo "<td>" . htmlspecialchars((string) ($result['updated_at'] ?? '')) . "</td>";
                        echo "</tr>";
                    }

                    if (!$hasRow) {
                        echo '<tr><td colspan="7" class="text-center">Data tidak tersedia atau format respons tidak sesuai.</td></tr>';
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
