$tests = @{
    "Module 1 Login" = "http://localhost/Projects/MergedProjectWorking/module1/login.php"
    "Module 1 Dashboard" = "http://localhost/Projects/MergedProjectWorking/module1/dashboard.php"
    "Module 2 Index" = "http://localhost/Projects/MergedProjectWorking/module2/index.php"
    "Module 3 Index" = "http://localhost/Projects/MergedProjectWorking/module3/index.php"
    "Module 4 Login" = "http://localhost/Projects/MergedProjectWorking/module4/dang-nhap.php"
}

Write-Host "Starting HTTP Smoke Tests..."
$results = @()

foreach ($test in $tests.GetEnumerator()) {
    $name = $test.Key
    $url = $test.Value
    Write-Host "Testing $name..."
    try {
        $response = Invoke-WebRequest -Uri $url -ErrorAction Stop -UseBasicParsing
        if ($response.StatusCode -eq 200) {
            Write-Host "  PASS: $name (Status: $($response.StatusCode))"
            $results += @{Name = $name; Status = "PASS"; Code = $response.StatusCode}
        }
    } catch {
        Write-Host "  FAIL: $name - $($_.Exception.Message)"
        $results += @{Name = $name; Status = "FAIL"; Error = $_.Exception.Message}
    }
}

Write-Host ""
Write-Host "Test Summary:"
$pass = ($results | Where-Object {$_.Status -eq "PASS"}).Count
$fail = ($results | Where-Object {$_.Status -eq "FAIL"}).Count
Write-Host "Passed: $pass | Failed: $fail"
