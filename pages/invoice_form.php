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
    <title>Invoice Form</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../dashboard.css">
    <style>
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 800px;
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
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .invoice-table th,
        .invoice-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .invoice-table th {
            background: #667eea;
            color: white;
        }
        .total-section {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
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
                <li class="active"><i class="fas fa-file"></i><span>Invoice Form</span></li>
                <li><i class="fas fa-chart-bar"></i><span>Report Form</span></li>
                <li><i class="fas fa-cog"></i><span>Settings Form</span></li>
                <li><i class="fas fa-envelope"></i><span>Contact Form</span></li>
                <li><i class="fas fa-calendar"></i><span>Event Form</span></li>
                <li><i class="fas fa-users"></i><span>Group Form</span></li>
                <<li><i class="fas fa-shopping-cart"></i><span>Orders Report</span></li>
                <li><i class="fas fa-box"></i><span>Products Report</span></li>
                <li class="logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></li>
            </ul>
        </div>
        
        <div class="main-content">
            <div class="header">
                <h1>Invoice Generator</h1>
                <div class="header-right">
                    <i class="fas fa-bell"></i>
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
            
            <div class="form-container">
                <h2 class="form-title">Create New Invoice</h2>
                <form action="process_invoice.php" method="POST">
                    <div class="invoice-header">
                        <div>
                            <h3>Invoice #: INV-<?php echo date('Ymd').rand(100,999); ?></h3>
                            <p>Date: <?php echo date('Y-m-d'); ?></p>
                        </div>
                        <div>
                            <label for="due_date">Due Date:</label>
                            <input type="date" id="due_date" name="due_date" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="client_name">Client Name</label>
                        <input type="text" id="client_name" name="client_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="client_email">Client Email</label>
                        <input type="email" id="client_email" name="client_email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="client_address">Client Address</label>
                        <textarea id="client_address" name="client_address" rows="2" required></textarea>
                    </div>
                    
                    <table class="invoice-table" id="invoice-items">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="text" name="description[]" placeholder="Item description" required></td>
                                <td><input type="number" name="quantity[]" min="1" value="1" required></td>
                                <td><input type="number" name="unit_price[]" step="0.01" required></td>
                                <td><input type="number" name="item_total[]" readonly></td>
                                <td><button type="button" onclick="addRow()">+</button></td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="total-section">
                        <p>Subtotal: $<span id="subtotal">0.00</span></p>
                        <p>Tax (10%): $<span id="tax">0.00</span></p>
                        <p>Total: $<span id="grand_total">0.00</span></p>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Additional notes..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Generate Invoice</button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="../dashboard.js"></script>
    <script>
        function addRow() {
            const tbody = document.querySelector('#invoice-items tbody');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td><input type="text" name="description[]" placeholder="Item description" required></td>
                <td><input type="number" name="quantity[]" min="1" value="1" required></td>
                <td><input type="number" name="unit_price[]" step="0.01" required></td>
                <td><input type="number" name="item_total[]" readonly></td>
                <td><button type="button" onclick="removeRow(this)">-</button></td>
            `;
            tbody.appendChild(newRow);
        }
        
        function removeRow(btn) {
            if(document.querySelectorAll('#invoice-items tbody tr').length > 1) {
                btn.closest('tr').remove();
            }
        }
    </script>
</body>
</html>