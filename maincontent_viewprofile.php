<main class="main-content">
    <div class="profile-container">
        <header class="profile-header">
            <a href="Tenant_management.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to List
            </a>
            <h1>Tenant Profile</h1>
        </header>

        <div class="profile-identity">
            <div class="avatar-circle">
                <i class="fa-solid fa-user"></i>
            </div>
            <h2>John Smith</h2>
            <span class="unit-badge">Unit 101</span>
        </div>

        <div class="tenant-info-card">
            <h3>Personal Details</h3>
            <div class="info-grid">
                <div class="input-box">
                    <label>Full Name</label>
                    <input type="text" value="John Smith" disabled>
                </div>
                <div class="input-box">
                    <label>Unit Number</label>
                    <input type="text" value="101" disabled>
                </div>
                <div class="input-box">
                    <label>Email Address</label>
                    <input type="email" value="john.smith@email.com" disabled>
                </div>
                <div class="input-box">
                    <label>Phone Number</label>
                    <input type="text" value="+63 912 345 6789" disabled>
                </div>
            </div>
            
            <div class="card-footer">
                <a href="Edit_profile.php" style="text-decoration: none;">
                    <button type="button" class="btn-edit" id="editBtn">Edit Profile</button>
                </a>
            </div>
        </div>
    </div>
</main>