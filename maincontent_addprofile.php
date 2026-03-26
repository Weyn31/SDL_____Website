<main class="main-content">
    <div class="profile-container">
        <header class="profile-header">
            <a href="Tenant_management.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
            <h1>Add New Tenant</h1>
        </header>

        <form action="process_add_tenant.php" method="POST">
            <div class="tenant-info-card">
                <h3>Personal Details</h3>
                <div class="info-grid">
                    <div class="input-box">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="e.g. John Smith" required>
                    </div>
                    <div class="input-box">
                        <label>Unit Number</label>
                        <input type="text" name="unit_number" placeholder="e.g. 101" required>
                    </div>
                    <div class="input-box">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="john.smith@email.com" required>
                    </div>
                    <div class="input-box">
                        <label>Phone Number</label>
                        <input type="text" name="phone" placeholder="+63 900 000 0000" required>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn-edit">Add Tenant</button>
                </div>
            </div>
        </form>
    </div>
</main>