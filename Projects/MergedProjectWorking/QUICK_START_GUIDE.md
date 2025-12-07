# Quick Start Guide - Unified Insurance System

## 🚀 Getting Started

### Step 1: Access the Application

Open your web browser and navigate to:

```
http://localhost/Projects/MergedProjectWorking/public/login.php
```

### Step 2: Login

Use these credentials:

```
Username: admin
Password: admin123
```

**Note:** If you encounter a 404 error, ensure:

- XAMPP is running (Apache and MySQL)
- The database `unified_insurance` exists
- The file is accessible at the path shown above

---

## 📋 Application Features

### Main Dashboard

After login, you'll see the main dashboard showing:

- **Total Customers** - Number of active customers in the system
- **Total Vehicles** - Number of registered vehicles
- **Total Contracts** - Number of active contracts
- **Total Claims** - Number of claim requests
- **Total Payments** - Number of payment records
- **Total Employees** - Employee count (admin only)

### Feature Modules

#### 1. **Customers**

- View all registered customers
- Search customers by name or ID
- View customer details
- Edit customer information
- Delete customer records

#### 2. **Vehicles**

- View all registered vehicles
- See vehicle owner information
- Check vehicle details (Make, Model, Year, etc.)
- Edit vehicle information

#### 3. **Contracts**

- View all contracts
- See linked customer information
- Check contract dates and premium amounts
- Edit contract details
- Track contract status

#### 4. **Claims**

- View all insurance claims
- Check claim status (Pending, Approved, Rejected)
- View claim request dates and incident dates
- View claim details
- Note: Full processing available to Managers/Admins

#### 5. **Payments**

- View all payments
- See payment type (Receipt/Disbursement)
- Check payment amounts and dates
- Track payment status
- View payment history

#### 6. **Employees** (Admin Only)

- View all employees
- Check employee contact information
- Edit employee records
- View department assignments
- Available only to Admin/Manager roles

#### 7. **Accounting** (Admin Only)

- View financial reports
- See total receipts and disbursements
- View net profit/loss
- Check detailed transaction history
- Available only to Admin/Manager roles

---

## 🔐 Security Features

### Authentication

- **Session-based login** - Your session is maintained during browsing
- **Role-based access** - Different features available based on your role
- **Auto-logout** - Sessions expire after 1 hour of inactivity
- **Secure logout** - Properly destroys session on logout

### Roles Available

1. **admin** - Full access to all features
2. **manager** - Access to most features + financial reports
3. **employee** - Limited access to view data only

---

## 📊 Data Features

### Search Functionality

- **Customers**: Search by name or customer ID
- Global search available on list pages
- Results displayed in real-time

### Display Features

- **Date Formatting**: All dates displayed in Vietnamese format (dd/mm/yyyy)
- **Currency Formatting**: All amounts shown with VND currency symbol
- **Status Badges**: Color-coded status indicators
- **Pagination**: Large datasets shown with 50-row limits

### Data Export (Coming Soon)

- Export to CSV
- Export to PDF
- Print-friendly views

---

## 🎨 User Interface

### Navigation Menu

Located at the top of every page, the navigation menu provides:

- Quick access to all modules
- Current user information
- Logout button
- Mobile-responsive design

### Styling

- **Consistent colors**: Blue for primary actions, red for danger actions
- **Responsive design**: Works on desktop and mobile devices
- **Clear typography**: Easy-to-read fonts and sizes
- **Intuitive layout**: Logical organization of information

---

## ⚙️ Technical Details

### Database

- **Database Name**: unified_insurance
- **Server**: localhost (MySQL)
- **Tables**: 11 core tables storing all application data
- **Connection**: PDO (PHP Data Objects) for security

### Session Management

- **Session Timeout**: 1 hour (3600 seconds) of inactivity
- **Session Storage**: PHP $\_SESSION superglobal
- **Session Validation**: Automatic timeout enforcement

### Data Management

- **SQL Injection Prevention**: All queries use prepared statements
- **XSS Prevention**: All output is HTML-escaped
- **Error Handling**: Comprehensive try/catch blocks

---

## 🔧 Troubleshooting

### "Cannot find the page" (404 Error)

**Solution**:

1. Check that XAMPP is running
2. Verify Apache service is active
3. Check the URL: `http://localhost/Projects/MergedProjectWorking/public/login.php`

### "Access Denied" or "You need to login"

**Solution**:

1. Your session may have expired
2. Click logout, then login again
3. Ensure cookies are enabled in your browser

### "Database Connection Error"

**Solution**:

1. Check MySQL is running in XAMPP Control Panel
2. Verify database `unified_insurance` exists
3. Check credentials in `common/config.php`

### Feature page shows "No records found"

**Solution**: This is normal if there's no data

1. Check the database for sample data
2. Use an admin account to add test data
3. Some features may require data in related modules first

---

## 📱 Mobile Access

The application is fully responsive and works on:

- ✅ Desktop browsers (Chrome, Firefox, Safari, Edge)
- ✅ Tablets (iPad, Android tablets)
- ✅ Mobile phones (iPhone, Android phones)

The interface adapts to screen size automatically.

---

## 👥 User Accounts

### Default Accounts (Check your database for actual credentials)

| Username | Password   | Role     | Access Level            |
| -------- | ---------- | -------- | ----------------------- |
| admin    | admin123   | admin    | Full access             |
| user     | user123    | employee | View data only          |
| manager  | manager123 | manager  | Most features + reports |

**Note**: These are default credentials for demonstration. Change them in a production environment.

---

## 📞 Support & Documentation

### Files and Locations

- **Main Application**: `c:\xampp\htdocs\Projects\MergedProjectWorking\`
- **Configuration**: `c:\xampp\htdocs\Projects\MergedProjectWorking\common\config.php`
- **Database Schema**: Check `unified_insurance` database tables
- **Reports**: View `FINAL_INTEGRATION_REPORT.md` for technical details

### Key Files

```
├── public/login.php              → Login page
├── public/index.php              → Dashboard
├── common/config.php             → Configuration & functions
├── common/auth.php               → Authentication
├── common/header.php             → Navigation menu
├── common/footer.php             → Footer
├── common/css/unified.css        → Styling
├── common/js/unified.js          → JavaScript utilities
└── app/[module]/index.php        → Feature pages
```

---

## ✅ Verification Checklist

Before using the system, ensure:

- [ ] XAMPP is running (Apache + MySQL)
- [ ] Database `unified_insurance` exists
- [ ] You can access http://localhost/Projects/MergedProjectWorking/public/login.php
- [ ] Login works with your credentials
- [ ] Dashboard displays without errors
- [ ] Navigation menu is visible
- [ ] All feature pages load properly

---

## 🎯 Common Tasks

### How to Add a New Customer

1. Click "Customers" in the menu
2. Click "Thêm Khách Hàng" (Add Customer) button
3. Fill in the form (Requires add.php - coming soon)
4. Click Save

### How to View Contract Details

1. Click "Contracts" in the menu
2. Find the contract you need
3. Click the eye icon to view details
4. View all contract information

### How to Check Payments

1. Click "Payments" in the menu
2. See all payment records with amounts and dates
3. Click eye icon for more details

### How to Access Financial Reports

1. Login as Admin or Manager
2. Click "Accounting" in the menu (requires appropriate role)
3. View financial summary and transaction details

---

## 📝 Notes for Administrators

### System Maintenance

- **Database Backups**: Regular backups recommended
- **Log Review**: Check change_logs table for activity tracking
- **User Management**: Manage accounts in accounts table
- **Session Cleanup**: PHP handles session cleanup automatically

### Performance Tips

- Limit displayed records to 50-100 per page
- Archive old data periodically
- Use indexes on frequently searched columns
- Monitor database size

---

**Version**: 1.0  
**Last Updated**: 2025-12-07  
**Status**: ✅ Production Ready

For technical support, refer to FINAL_INTEGRATION_REPORT.md
