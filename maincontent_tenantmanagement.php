<main class="main-content">
    <div class="tenant-container">
        <header class="main-header">
            <h1>Tenant Management</h1>
        </header>

        <div class="action-bar">
            <div class="search-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search tenants...">
            </div>
            <a href="Add_profile.php" class="no-underline">
                <button class="btn-add"><i class="fas fa-plus"></i> Add Tenant</button>
            </a>
        </div>

        <div class="log-card">
            <div class="log-header">
                <span>UNIT</span>
                <span>TENANT NAME</span>
                <span>EMAIL ADDRESS</span>
                <span class="text-center">ACTION</span>
            </div>
            
            <div class="log-row">
                <span class="unit-box">101</span>
                <span class="tenant-name">John Smith</span>
                <span class="tenant-email">john.smith@email.com</span>
                <span class="text-center">
                    <a href="Tenant_Profile.php"><button class="btn-view">View Profile</button></a>
                </span>
            </div>
        </div> 
    </div> 
</main>