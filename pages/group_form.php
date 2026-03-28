<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
    <style>
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 700px;
            margin: 30px auto;
        }
        .form-title {
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            font-size: 24px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        .members-list {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            max-height: 200px;
            overflow-y: auto;
        }
        .member-item {
            display: flex;
            align-items: center;
            padding: 8px;
            border-bottom: 1px solid #eee;
        }
        .member-item:last-child {
            border-bottom: none;
        }
        .member-item input[type="checkbox"] {
            width: auto;
            margin-right: 10px;
        }
        .permissions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 10px;
        }
        .permission-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-code"></i>
                <h2>Dev<span>Panel</span></h2>
            </div>
            <div class="user-info">
                <i class="fas fa-user-circle"></i>
                <div>
                    <h4><?php echo $_SESSION['username']; ?></h4>
                    <p><?php echo $_SESSION['designation']; ?></p>
                </div>
            </div>
            <ul class="menu">
                <li><i class="fas fa-home"></i><span>Dashboard</span></li>
                <li><i class="fas fa-user"></i><span>User Form</span></li>
                <li><i class="fas fa-box"></i><span>Product Form</span></li>
                <li><i class="fas fa-shopping-cart"></i><span>Order Form</span></li>
                <li><i class="fas fa-file"></i><span>Invoice Form</span></li>
                <li><i class="fas fa-chart-bar"></i><span>Report Form</span></li>
                <li><i class="fas fa-cog"></i><span>Settings Form</span></li>
                <li><i class="fas fa-envelope"></i><span>Contact Form</span></li>
                <li><i class="fas fa-calendar"></i><span>Event Form</span></li>
                <li class="active"><i class="fas fa-users"></i><span>Group Form</span></li>
                <li><i class="fas fa-shopping-cart"></i><span>Orders Report</span></li>
                <li><i class="fas fa-box"></i><span>Products Report</span></li>
                <li class="logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header">
                <h1>Group Management</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <div class="form-container">
                <h2 class="form-title">Create New Group</h2>
                <form action="process_group.php" method="POST">
                    <div class="form-group">
                        <label for="group_name">Group Name</label>
                        <input type="text" id="group_name" name="group_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Group Description</label>
                        <textarea id="description" name="description" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="group_type">Group Type</label>
                        <select id="group_type" name="group_type" required>
                            <option value="">Select Type</option>
                            <option value="public">Public</option>
                            <option value="private">Private</option>
                            <option value="department">Department</option>
                            <option value="project">Project</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Group Permissions</label>
                        <div class="permissions">
                            <div class="permission-item">
                                <input type="checkbox" name="permissions[]" value="read">
                                <label>Read</label>
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" name="permissions[]" value="write">
                                <label>Write</label>
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" name="permissions[]" value="delete">
                                <label>Delete</label>
                            </div>
                            <div class="permission-item">
                                <input type="checkbox" name="permissions[]" value="manage">
                                <label>Manage</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Select Members</label>
                        <div class="members-list">
                            <div class="member-item">
                                <input type="checkbox" name="members[]" value="1">
                                <span>Admin User</span>
                            </div>
                            <div class="member-item">
                                <input type="checkbox" name="members[]" value="2">
                                <span>John Doe</span>
                            </div>
                            <div class="member-item">
                                <input type="checkbox" name="members[]" value="3">
                                <span>Jane Smith</span>
                            </div>
                            <div class="member-item">
                                <input type="checkbox" name="members[]" value="4">
                                <span>Mike Johnson</span>
                            </div>
                            <div class="member-item">
                                <input type="checkbox" name="members[]" value="5">
                                <span>Sarah Williams</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="group_leader">Group Leader</label>
                        <select id="group_leader" name="group_leader">
                            <option value="">Select Leader</option>
                            <option value="1">Admin User</option>
                            <option value="2">John Doe</option>
                            <option value="3">Jane Smith</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-submit">Create Group</button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="../dashboard.js"></script>
</body>
</html>