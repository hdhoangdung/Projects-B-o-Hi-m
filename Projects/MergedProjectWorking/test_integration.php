<?php
/**
 * HTTP Integration Tests
 * Tests that all major endpoints load without fatal errors
 */

$test_urls = [
    'public/login.php',
    'public/index.php',  // This requires auth, will redirect
    'app/customers/index.php',
    'app/vehicles/index.php',
    'app/contracts/index.php',
    'app/claims/index.php',
    'app/payments/index.php',
    'app/employees/index.php',
    'app/accounting/index.php',
];

$base_url = 'http://localhost/Projects/MergedProjectWorking/';
$results = [];

foreach ($test_urls as $url) {
    $full_url = $base_url . $url;
    
    // Use curl to test each URL
    $ch = curl_init($full_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_COOKIE, 'PHPSESSID=test');
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    // Check for fatal PHP errors in response
    $has_fatal_error = (strpos($response, 'Fatal error') !== false || 
                        strpos($response, 'Parse error') !== false ||
                        strpos($response, 'Call to undefined function') !== false);
    
    $results[$url] = [
        'status' => $http_code,
        'has_fatal_error' => $has_fatal_error,
        'error' => $error
    ];
}

// Output results
echo "=====================================\n";
echo "HTTP Integration Test Results\n";
echo "=====================================\n\n";

$all_passed = true;
foreach ($results as $url => $result) {
    $status_str = $result['status'] >= 200 && $result['status'] < 400 ? 'PASS' : 'FAIL';
    $fatal_str = $result['has_fatal_error'] ? ' (HAS FATAL ERROR)' : '';
    
    echo "[$status_str] $url (HTTP {$result['status']})$fatal_str\n";
    
    if ($result['error']) {
        echo "  Error: {$result['error']}\n";
    }
    
    if ($result['status'] < 200 || $result['status'] >= 400 || $result['has_fatal_error']) {
        $all_passed = false;
    }
}

echo "\n=====================================\n";
echo "Overall Result: " . ($all_passed ? "ALL TESTS PASSED ✓" : "SOME TESTS FAILED ✗") . "\n";
echo "=====================================\n";

?>
