<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="History.css">
    <link rel="stylesheet" href="sidebar_css.css">
    <title>History - VR-Residences</title>
</head>
<body>
    <div class="layout-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header class="content-header">
                <h1>Transaction History</h1>
                <p>View payment and billing history</p>
            </header>
    
            <?php include 'history_search_stat.php'; ?>

            <?php include 'History_transactionlog.php'; ?>
        </main>
    </div>
</body>
</html>