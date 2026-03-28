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
    <title>Settings Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
    <style>
        .settings-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 30px auto;
        }
        .settings-title {
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            font-size: 24px;
        }
        .settings-tabs {
            display: flex;
            border-bottom: 2px solid #ddd;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 16px;
            color: #666;
            position: relative;
            transition: all 0.3s;
        }
        .tab:hover {
            color: #667eea;
        }
        .tab.active {
            color: #667eea;
        }
        .tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: #667eea;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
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
            transition: all 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #667eea;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        h3 {
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 20px;
            margin-top: 0;
        }
        .form-group small {
            display: block;
            color: #666;
            font-size: 12px;
            margin-top: 5px;
        }
        .action-button {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            margin-right: 10px;
        }
        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .action-button.secondary {
            background: #17a2b8;
        }
        .action-button.secondary:hover {
            box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);
        }
        .button-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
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
                    <h4><?php echo htmlspecialchars($_SESSION['username']); ?></h4>
                    <p><?php echo htmlspecialchars($_SESSION['designation']); ?></p>
                </div>
            </div>
            
            <!-- মেনু with <a> tags -->
            <ul class="menu">
                <li><i class="fas fa-home"></i><span>Dashboard</span></li>
                <li><i class="fas fa-user"></i><span>User Form</span></li>
                <li><i class="fas fa-box"></i><span>Product Form</span></li>
                <li><i class="fas fa-shopping-cart"></i><span>Order Form</span></li>
                <li><i class="fas fa-file"></i><span>Invoice Form</span></li>
                <li><i class="fas fa-chart-bar"></i><span>Report Form</span></li>
                <li class="active"><i class="fas fa-cog"></i><span>Settings Form</span></li>
                <li><i class="fas fa-envelope"></i><span>Contact Form</span></li>
                <li><i class="fas fa-calendar"></i><span>Event Form</span></li>
                <li ><i class="fas fa-users"></i><span>Group Form</span></li>
                <li><i class="fas fa-shopping-cart"></i><span>Orders Report</span></li>
                <li><i class="fas fa-box"></i><span>Products Report</span></li>
                <li class="logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header">
                <h1>System Settings</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <div class="settings-container">
                <h2 class="settings-title">Configuration Settings</h2>
                
                <div class="settings-tabs">
                    <button class="tab active" onclick="showTab('general')">General</button>
                    <button class="tab" onclick="showTab('security')">Security</button>
                    <button class="tab" onclick="showTab('email')">Email</button>
                    <button class="tab" onclick="showTab('backup')">Backup</button>
                </div>
                
                <form action="process_settings.php" method="POST">
                    <!-- ==================== GENERAL SETTINGS ==================== -->
                    <div id="general" class="tab-content active">
                        <h3>General Settings</h3>
                        
                        <div class="form-group">
                            <label for="site_name">Site Name</label>
                            <input type="text" id="site_name" name="site_name" value="DevPanel" placeholder="Enter site name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="site_url">Site URL</label>
                            <input type="url" id="site_url" name="site_url" value="http://localhost/login_system" placeholder="https://example.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="admin_email">Admin Email</label>
                            <input type="email" id="admin_email" name="admin_email" value="admin@example.com" placeholder="admin@example.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="site_description">Site Description</label>
                            <textarea id="site_description" name="site_description" rows="3" placeholder="Enter site description">Your complete login and dashboard system with multiple form management.</textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="timezone">Timezone</label>
                            <select id="timezone" name="timezone">
                                <option value="Asia/Dhaka" selected>Asia/Dhaka (GMT+6)</option>
                                <option value="Asia/Kolkata">Asia/Kolkata (GMT+5:30)</option>
                                <option value="Asia/Dubai">Asia/Dubai (GMT+4)</option>
                                <option value="Asia/Singapore">Asia/Singapore (GMT+8)</option>
                                <option value="Europe/London">Europe/London (GMT+0)</option>
                                <option value="America/New_York">America/New_York (GMT-5)</option>
                                <option value="UTC">UTC</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="language">Default Language</label>
                            <select id="language" name="language">
                                <option value="en" selected>English</option>
                                <option value="bn">Bangla</option>
                                <option value="hi">Hindi</option>
                                <option value="ar">Arabic</option>
                                <option value="es">Spanish</option>
                                <option value="fr">French</option>
                                <option value="de">German</option>
                                <option value="zh">Chinese</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="date_format">Date Format</label>
                            <select id="date_format" name="date_format">
                                <option value="Y-m-d" selected>2024-01-15</option>
                                <option value="d/m/Y">15/01/2024</option>
                                <option value="m/d/Y">01/15/2024</option>
                                <option value="d M, Y">15 Jan, 2024</option>
                                <option value="M d, Y">Jan 15, 2024</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="time_format">Time Format</label>
                            <select id="time_format" name="time_format">
                                <option value="H:i:s" selected>14:30:45 (24 hour)</option>
                                <option value="h:i:s A">02:30:45 PM (12 hour)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="items_per_page">Items Per Page</label>
                            <input type="number" id="items_per_page" name="items_per_page" value="20" min="5" max="100">
                        </div>
                        
                        <div class="form-group">
                            <label>Maintenance Mode</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="maintenance_mode">
                                <span class="slider"></span>
                            </label>
                            <small>Enable to put site in maintenance mode</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Debug Mode</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="debug_mode" checked>
                                <span class="slider"></span>
                            </label>
                            <small>Enable for development, disable for production</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Enable Registration</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="enable_registration" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>Email Verification</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="email_verification" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- ==================== SECURITY SETTINGS ==================== -->
                    <div id="security" class="tab-content">
                        <h3>Security Settings</h3>
                        
                        <div class="form-group">
                            <label>Two-Factor Authentication (2FA)</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="two_factor">
                                <span class="slider"></span>
                            </label>
                            <small>Require 2FA for all admin users</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="password_expiry">Password Expiry (days)</label>
                            <input type="number" id="password_expiry" name="password_expiry" value="90" min="0" max="365">
                            <small>Set 0 for never expire</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="min_password_length">Minimum Password Length</label>
                            <input type="number" id="min_password_length" name="min_password_length" value="8" min="6" max="20">
                        </div>
                        
                        <div class="form-group">
                            <label for="max_login_attempts">Max Login Attempts</label>
                            <input type="number" id="max_login_attempts" name="max_login_attempts" value="5" min="1" max="10">
                        </div>
                        
                        <div class="form-group">
                            <label for="lockout_duration">Lockout Duration (minutes)</label>
                            <input type="number" id="lockout_duration" name="lockout_duration" value="30" min="1" max="1440">
                        </div>
                        
                        <div class="form-group">
                            <label for="session_timeout">Session Timeout (minutes)</label>
                            <input type="number" name="session_timeout" value="30" min="1" max="480">
                        </div>
                        
                        <div class="form-group">
                            <label>Force HTTPS</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="force_https" checked>
                                <span class="slider"></span>
                            </label>
                            <small>Redirect all HTTP traffic to HTTPS</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Password Strength Meter</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="password_strength" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>reCAPTCHA on Login</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="recaptcha_login">
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label for="recaptcha_site_key">reCAPTCHA Site Key</label>
                            <input type="text" id="recaptcha_site_key" name="recaptcha_site_key" placeholder="Enter reCAPTCHA site key">
                        </div>
                        
                        <div class="form-group">
                            <label for="recaptcha_secret_key">reCAPTCHA Secret Key</label>
                            <input type="password" id="recaptcha_secret_key" name="recaptcha_secret_key" placeholder="Enter reCAPTCHA secret key">
                        </div>
                        
                        <div class="form-group">
                            <label>Allow Multiple Sessions</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="multiple_sessions" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>IP Whitelist</label>
                            <textarea name="ip_whitelist" rows="3" placeholder="Enter IP addresses (one per line)"></textarea>
                        </div>
                    </div>
                    
                    <!-- ==================== EMAIL SETTINGS ==================== -->
                    <div id="email" class="tab-content">
                        <h3>Email Configuration</h3>
                        
                        <div class="form-group">
                            <label for="mail_protocol">Mail Protocol</label>
                            <select id="mail_protocol" name="mail_protocol">
                                <option value="smtp" selected>SMTP</option>
                                <option value="sendmail">Sendmail</option>
                                <option value="mail">PHP Mail</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="smtp_host">SMTP Host</label>
                            <input type="text" id="smtp_host" name="smtp_host" value="smtp.gmail.com" placeholder="smtp.gmail.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="smtp_port">SMTP Port</label>
                            <input type="number" id="smtp_port" name="smtp_port" value="587" placeholder="587">
                        </div>
                        
                        <div class="form-group">
                            <label for="smtp_encryption">SMTP Encryption</label>
                            <select id="smtp_encryption" name="smtp_encryption">
                                <option value="tls" selected>TLS</option>
                                <option value="ssl">SSL</option>
                                <option value="none">None</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="smtp_user">SMTP Username</label>
                            <input type="email" id="smtp_user" name="smtp_user" placeholder="your-email@gmail.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="smtp_pass">SMTP Password</label>
                            <input type="password" id="smtp_pass" name="smtp_pass" placeholder="Enter password">
                        </div>
                        
                        <div class="form-group">
                            <label for="from_email">From Email</label>
                            <input type="email" id="from_email" name="from_email" value="noreply@example.com" placeholder="noreply@example.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="from_name">From Name</label>
                            <input type="text" id="from_name" name="from_name" value="DevPanel" placeholder="DevPanel">
                        </div>
                        
                        <div class="form-group">
                            <label>Enable SMTP Authentication</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="smtp_auth" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label for="test_email">Test Email Address</label>
                            <input type="email" id="test_email" name="test_email" placeholder="Enter email to send test">
                            <div class="button-group" style="margin-top: 10px;">
                                <button type="button" class="action-button" onclick="sendTestEmail()">
                                    <i class="fas fa-paper-plane"></i> Send Test Email
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ==================== BACKUP SETTINGS ==================== -->
                    <div id="backup" class="tab-content">
                        <h3>Backup Configuration</h3>
                        
                        <div class="form-group">
                            <label>Enable Auto Backup</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="auto_backup">
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label for="backup_frequency">Backup Frequency</label>
                            <select id="backup_frequency" name="backup_frequency">
                                <option value="hourly">Hourly</option>
                                <option value="daily" selected>Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="backup_time">Backup Time</label>
                            <input type="time" id="backup_time" name="backup_time" value="02:00">
                        </div>
                        
                        <div class="form-group">
                            <label for="backup_day">Backup Day (for weekly/monthly)</label>
                            <select id="backup_day" name="backup_day">
                                <option value="monday">Monday</option>
                                <option value="tuesday">Tuesday</option>
                                <option value="wednesday">Wednesday</option>
                                <option value="thursday">Thursday</option>
                                <option value="friday">Friday</option>
                                <option value="saturday">Saturday</option>
                                <option value="sunday" selected>Sunday</option>
                                <option value="1">1st of month</option>
                                <option value="15">15th of month</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="backup_type">Backup Type</label>
                            <select id="backup_type" name="backup_type">
                                <option value="full" selected>Full Backup (Database + Files)</option>
                                <option value="database">Database Only</option>
                                <option value="files">Files Only</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="backup_retention">Keep Backups (days)</label>
                            <input type="number" id="backup_retention" name="backup_retention" value="30" min="1" max="365">
                        </div>
                        
                        <div class="form-group">
                            <label for="backup_path">Backup Storage Path</label>
                            <input type="text" id="backup_path" name="backup_path" value="../backups/" placeholder="../backups/">
                        </div>
                        
                        <div class="form-group">
                            <label>Include Database in Backup</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="backup_database" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>Include Uploads in Backup</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="backup_uploads" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>Compress Backup</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="backup_compress" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label>Email Backup Notification</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="backup_notification" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label for="backup_email">Notification Email</label>
                            <input type="email" id="backup_email" name="backup_email" value="admin@example.com">
                        </div>
                        
                        <div class="form-group">
                            <div class="button-group">
                                <button type="button" class="action-button" onclick="backupNow()">
                                    <i class="fas fa-database"></i> Backup Now
                                </button>
                                <button type="button" class="action-button secondary" onclick="viewBackups()">
                                    <i class="fas fa-list"></i> View Backups
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save" style="margin-right: 10px;"></i> Save All Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- dashboard.js লোড করুন -->
    <script src="../dashboard.js"></script>
    
    <!-- Tab switching and utility scripts -->
    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
        
        function sendTestEmail() {
            const testEmail = document.getElementById('test_email').value;
            if(!testEmail) {
                alert('Please enter a test email address');
                return;
            }
            
            // Show loading state
            const btn = event.target;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            btn.disabled = true;
            
            // Simulate API call (replace with actual AJAX)
            setTimeout(() => {
                alert('Test email sent successfully to ' + testEmail);
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 2000);
        }
        
        function backupNow() {
            if(confirm('Start backup now? This may take a few minutes.')) {
                const btn = event.target;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Backing up...';
                btn.disabled = true;
                
                // Simulate backup process
                setTimeout(() => {
                    alert('Backup completed successfully!\nFile: backup_' + new Date().toISOString().slice(0,10) + '.zip');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 3000);
            }
        }
        
        function viewBackups() {
            window.location.href = 'view_backups.php';
        }
    </script>
</body>
</html>