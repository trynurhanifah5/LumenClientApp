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
                foreach ($results as $result) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars((string) ($result['id'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars((string) ($result['user_id'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars((string) ($result['title'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars((string) ($result['status'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars((string) ($result['content'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars((string) ($result['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "<td>" . htmlspecialchars((string) ($result['updated_at'] ?? ''), ENT_QUOTES, 'UTF-8') . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>