<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Project Tracker') ?></title>

    <link rel="stylesheet" href="/assets/vendor/semantic-ui/semantic.min.css">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="ui fixed inverted menu">
        <div class="ui container">
            <a href="/" class="header item">Project Tracker</a>
            <a href="/swagger/" class="item" target="_blank">API Docs</a>
        </div>
    </div>

    <div class="ui container pt-20 pb-10">
        <?= $content ?>
    </div>

    <!-- jQuery must load before page-specific scripts -->
    <script src="/assets/vendor/jquery/jquery.min.js"></script>
    <script src="/assets/vendor/semantic-ui/semantic.min.js"></script>
    <script src="/assets/js/app.js"></script>
    <script src="/assets/js/components/badge.js"></script>
    <script src="/assets/js/components/card-grid.js"></script>
    <script src="/assets/js/components/table.js"></script>
    <script src="/assets/js/components/sidebar.js"></script>
    <?= $scripts ?? '' ?>
</body>
</html>
