<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="Style.css">
    <link rel="stylesheet" href="sidebar_css.css">
    <title>Atlas Admin - Dashboard</title>
</head>
<body>
    
    <div class="layout-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <header>
                <h1>Dashboard</h1>
                <p>Overview of VR-Residences Atlas</p>
            </header>
    
            <?php include 'Overview.php'; ?>

            <?php include 'Balance_list.php'; ?>

        </main> 
    </div> 

    <script src="Script.js"></script> 
</body>
</html>