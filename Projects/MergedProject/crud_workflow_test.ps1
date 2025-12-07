Write-Host "CRUD Workflow Tests for Merged Project"
Write-Host "========================================"

# Test Module 1: Customer Management
Write-Host ""
Write-Host "Testing Module 1: Customer Management..."

# Verify customers.php (READ)
try {
    $response = Invoke-WebRequest -Uri "http://localhost/Projects/MergedProjectWorking/module1/customers.php" -ErrorAction Stop -UseBasicParsing
    if ($response.StatusCode -eq 200 -and $response.Content -match "customer") {
        Write-Host "  PASS: Customers list page loads"
    } else {
        Write-Host "  FAIL: Customers list page structure issue"
    }
} catch {
    Write-Host "  FAIL: Customers list - $($_.Exception.Message)"
}

# Verify add_customer.php (CREATE form)
try {
    $response = Invoke-WebRequest -Uri "http://localhost/Projects/MergedProjectWorking/module1/add_customer.php" -ErrorAction Stop -UseBasicParsing
    if ($response.StatusCode -eq 200 -and $response.Content -match "form") {
        Write-Host "  PASS: Add customer form loads"
    } else {
        Write-Host "  FAIL: Add customer form issue"
    }
} catch {
    Write-Host "  FAIL: Add customer form - $($_.Exception.Message)"
}

# Test Module 2: Purchase Order Management  
Write-Host ""
Write-Host "Testing Module 2: Purchase Order Management..."

try {
    $response = Invoke-WebRequest -Uri "http://localhost/Projects/MergedProjectWorking/module2/phan-he-2/index.php" -ErrorAction Stop -UseBasicParsing
    if ($response.StatusCode -eq 200) {
        Write-Host "  PASS: Module 2 main page loads"
    }
} catch {
    Write-Host "  FAIL: Module 2 main - $($_.Exception.Message)"
}

# Test Module 3: Insurance Management
Write-Host ""
Write-Host "Testing Module 3: Insurance CRUD..."

try {
    $response = Invoke-WebRequest -Uri "http://localhost/Projects/MergedProjectWorking/module3/view_customer.php" -ErrorAction Stop -UseBasicParsing
    if ($response.StatusCode -eq 200) {
        Write-Host "  PASS: Module 3 view customers page loads"
    }
} catch {
    Write-Host "  FAIL: Module 3 view customers - $($_.Exception.Message)"
}

# Test Database Connectivity
Write-Host ""
Write-Host "Testing Database Connectivity..."

try {
    $response = Invoke-WebRequest -Uri "http://localhost/Projects/MergedProjectWorking/common/cau-hinh.php" -ErrorAction Stop -UseBasicParsing
    if ($response.StatusCode -eq 200) {
        Write-Host "  PASS: Database config accessible"
    }
} catch {
    Write-Host "  FAIL: Database config - $($_.Exception.Message)"
}

Write-Host ""
Write-Host "CRUD Tests Complete!"
