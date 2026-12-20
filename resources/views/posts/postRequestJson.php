<html>
<head>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
</head>
<body>
    <div class="container">
        <h1>List Post</h1>
        <table class="table table-striped">
            <tbody>
                <tr>
                    <td>ID</td>
                    <td><?php echo htmlspecialchars((string) ($result['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>User ID</td>
                    <td><?php echo htmlspecialchars((string) ($result['user_id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Title</td>
                    <td><?php echo htmlspecialchars((string) ($result['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Content</td>
                    <td><?php echo htmlspecialchars((string) ($result['content'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td><?php echo htmlspecialchars((string) ($result['status'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Created At</td>
                    <td><?php echo htmlspecialchars((string) ($result['created_at'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <td>Updated At</td>
                    <td><?php echo htmlspecialchars((string) ($result['updated_at'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>