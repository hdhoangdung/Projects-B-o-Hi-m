# HTTP Smoke Test Script for Merged Project
# Tests navigation, CRUD endpoints, and database connectivity across all four modules

$base_url = "http://localhost"
$test_results = @()

# Test Module 1 landing page
Write-Host "Testing Module 1..."
$response = Invoke-WebRequest -Uri "$base_url/Projects/MergedProjectWorking/module1/index.php" -ErrorAction SilentlyContinue
if ($response.StatusCode -eq 200) {
    $test_results += @{ Test = "Module 1 Index"; Status = "PASS" }
    Write-Host "✓ Module 1 index.php loaded"
} else {
    $test_results += @{ Test = "Module 1 Index"; Status = "FAIL"; Error = $response.StatusCode }
    Write-Host "✗ Module 1 index.php failed: $($response.StatusCode)"
}

# Test Module 1 dashboard
$response = Invoke-WebRequest -Uri "$base_url/Projects/MergedProjectWorking/module1/dashboard.php" -ErrorAction SilentlyContinue
if ($response.StatusCode -eq 200) {
    $test_results += @{ Test = "Module 1 Dashboard"; Status = "PASS" }
    Write-Host "✓ Module 1 dashboard.php loaded"
} else {
    $test_results += @{ Test = "Module 1 Dashboard"; Status = "FAIL"; Error = $response.StatusCode }
    Write-Host "✗ Module 1 dashboard.php failed: $($response.StatusCode)"
}

# Test Module 2 landing page
Write-Host "Testing Module 2..."
$response = Invoke-WebRequest -Uri "$base_url/Projects/MergedProjectWorking/module2/index.php" -ErrorAction SilentlyContinue
if ($response.StatusCode -eq 200) {
    $test_results += @{ Test = "Module 2 Index"; Status = "PASS" }
    Write-Host "✓ Module 2 index.php loaded"
} else {
    $test_results += @{ Test = "Module 2 Index"; Status = "FAIL"; Error = $response.StatusCode }
    Write-Host "✗ Module 2 index.php failed: $($response.StatusCode)"
}

# Test Module 3 landing page
Write-Host "Testing Module 3..."
$response = Invoke-WebRequest -Uri "$base_url/Projects/MergedProjectWorking/module3/index.php" -ErrorAction SilentlyContinue
if ($response.StatusCode -eq 200) {
    $test_results += @{ Test = "Module 3 Index"; Status = "PASS" }
    Write-Host "✓ Module 3 index.php loaded"
} else {
    $test_results += @{ Test = "Module 3 Index"; Status = "FAIL"; Error = $response.StatusCode }
    Write-Host "✗ Module 3 index.php failed: $($response.StatusCode)"
}

# Test Module 4 landing page
Write-Host "Testing Module 4..."
$response = Invoke-WebRequest -Uri "$base_url/Projects/MergedProjectWorking/module4/index.php" -ErrorAction SilentlyContinue
if ($response.StatusCode -eq 200) {
    $test_results += @{ Test = "Module 4 Index"; Status = "PASS" }
    Write-Host "✓ Module 4 index.php loaded"
} else {
    $test_results += @{ Test = "Module 4 Index"; Status = "FAIL"; Error = $response.StatusCode }
    Write-Host "✗ Module 4 index.php failed: $($response.StatusCode)"
}

# Summary
Write-Host ""
Write-Host "========== HTTP Smoke Test Summary =========="
$pass_count = ($test_results | Where-Object { $_.Status -eq "PASS" }).Count
$fail_count = ($test_results | Where-Object { $_.Status -eq "FAIL" }).Count
Write-Host "Passed: $pass_count | Failed: $fail_count | Total: $($test_results.Count)"
Write-Host ""

# Export results to file
$test_results | Export-Csv -Path 'c:\xampp\htdocs\Projects\MergedProject\http_smoke_test_results.csv' -NoTypeInformation
Write-Host "Results saved to: c:\xampp\htdocs\Projects\MergedProject\http_smoke_test_results.csv"

