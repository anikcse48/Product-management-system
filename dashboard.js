document.addEventListener('DOMContentLoaded', function() {
    'use strict';
    
    console.log('Dashboard.js initializing...');
    
    // Detect if we're in pages folder
    const currentPath = window.location.pathname;
    const isInPagesFolder = currentPath.includes('/pages/');
    console.log('Current location:', isInPagesFolder ? 'Pages folder' : 'Root folder');
    
    const menuItems = document.querySelectorAll('.menu li');
    console.log('Found', menuItems.length, 'menu items');
    
    if (menuItems.length === 0) {
        console.error('No menu items found! Check if .menu li exists');
        return;
    }
    
    // Remove any existing event listeners and add new ones
    menuItems.forEach(item => {
        // Remove old listeners by cloning and replacing
        const newItem = item.cloneNode(true);
        item.parentNode.replaceChild(newItem, item);
        
        newItem.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Menu clicked:', this);
            
            // Remove active class from all items
            menuItems.forEach(i => i.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');
            
            // Get the menu item text
            const span = this.querySelector('span');
            if (!span) {
                console.error('No span found in menu item');
                return;
            }
            
            const menuText = span.textContent.trim();
            console.log('Menu text:', menuText);
            
            // Handle navigation based on menu item
            if (menuText === 'Logout') {
                if (confirm('Are you sure you want to logout?')) {
                    const logoutUrl = isInPagesFolder ? '../logout.php' : 'logout.php';
                    console.log('Logout URL:', logoutUrl);
                    window.location.href = logoutUrl;
                }
            } else {
                navigateToPage(menuText, isInPagesFolder);
            }
        });
    });
    
    function navigateToPage(formName, isInPagesFolder) {
        console.log('Navigating to:', formName, 'from', isInPagesFolder ? 'pages' : 'root');
        
        const pageMap = {
            'Dashboard': isInPagesFolder ? '../dashboard.php' : 'dashboard.php',
            'User Form': isInPagesFolder ? 'user_form.php' : 'pages/user_form.php',
            'Product Form': isInPagesFolder ? 'product_form.php' : 'pages/product_form.php',
            'Order Form': isInPagesFolder ? 'order_form.php' : 'pages/order_form.php',
            'Invoice Form': isInPagesFolder ? 'invoice_form.php' : 'pages/invoice_form.php',
            'Report Form': isInPagesFolder ? 'report_form.php' : 'pages/report_form.php',
            'Settings Form': isInPagesFolder ? 'settings_form.php' : 'pages/settings_form.php',
            'Contact Form': isInPagesFolder ? 'contact_form.php' : 'pages/contact_form.php',
            'Event Form': isInPagesFolder ? 'event_form.php' : 'pages/event_form.php',
            'Group Form': isInPagesFolder ? 'group_form.php' : 'pages/group_form.php',
            'Orders Report': isInPagesFolder ? 'orders_report.php' : 'pages/orders_report.php',
            'Products Report': isInPagesFolder ? 'products_report.php' : 'pages/products_report.php',
            'Product Graphs': isInPagesFolder ? 'product_graphs.php' : 'pages/product_graphs.php',
            'Order Graphs': isInPagesFolder ? 'order_graphs.php' : 'pages/order_graphs.php'
        };
        
        const pageUrl = pageMap[formName];
        
        if (pageUrl) {
            console.log('Navigating to URL:', pageUrl);
            window.location.href = pageUrl;
        } else {
            console.warn('No mapping found for:', formName);
            alert('Page under construction: ' + formName);
        }
    }
    
    // Set active menu item based on current page
    function setActiveMenuItem() {
        const currentFile = window.location.pathname.split('/').pop();
        console.log('Current file:', currentFile);
        
        const menuItems = document.querySelectorAll('.menu li');
        
        menuItems.forEach(item => {
            const span = item.querySelector('span');
            if (!span) return;
            
            const menuText = span.textContent.trim();
            
            // Define mapping
            const mapping = {
                'dashboard.php': 'Dashboard',
                'user_form.php': 'User Form',
                'product_form.php': 'Product Form',
                'order_form.php': 'Order Form',
                'invoice_form.php': 'Invoice Form',
                'report_form.php': 'Report Form',
                'settings_form.php': 'Settings Form',
                'contact_form.php': 'Contact Form',
                'event_form.php': 'Event Form',
                'group_form.php': 'Group Form',
                'orders_report.php': 'Orders Report',
                'products_report.php': 'Products Report',
                'product_graphs.php': 'Product Graphs',
                'order_graphs.php': 'Order Graphs'
            };
            
            if (mapping[currentFile] === menuText) {
                console.log('Setting active:', menuText);
                item.classList.add('active');
            }
        });
    }
    
    // Call setActiveMenuItem when page loads
    setActiveMenuItem();
});