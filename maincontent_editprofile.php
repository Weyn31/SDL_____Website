<main class="main-content">
    <div class="edit-container">
        <header class="profile-header">
            <a href="Tenant_Profile.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Profile
            </a>
            <h1 class="page-title">Edit Profile</h1>
        </header>

        <form action="process_edit_tenant.php" method="POST">
            <div class="profile-identity">
                <div class="avatar-circle">
                    <i class="fa-solid fa-user-plus"></i>
                    <div class="camera-overlay">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                </div>
            </div>

            <div class="tenant-info-card">
                <h3 class="card-title">Personal Details</h3>
                
                <div class="info-grid">
                    <div class="input-box">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="John Smith">
                    </div>
                    <div class="input-box">
                        <label>Unit Number</label>
                        <input type="text" name="unit_number" value="101">
                    </div>
                    <div class="input-box">
                        <label>Email Address</label>
                        <input type="email" name="email" value="john.smith@email.com">
                    </div>
                    <div class="input-box">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="+63 912 345 6789">
                    </div>
                </div>
                
                <div class="card-footer">
                    <a href="Tenant_Profile.php" style="text-decoration: none;">
                        <button type="button" class="btn-save">Save Changes</button>
                    </a>
                </div>
            </div>
        </form>
    </div>
</main>