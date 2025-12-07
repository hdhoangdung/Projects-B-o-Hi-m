# Merge script for local execution
# Usage: Open PowerShell as administrator and run:
#   cd 'c:\xampp\htdocs\Projects' ; .\MergedProject\create_merge.ps1

$projectsRoot = Join-Path $PSScriptRoot ".."
$projectsRoot = (Resolve-Path "$PSScriptRoot\..\").ProviderPath
$srcRoot = "$projectsRoot"
$dest = Join-Path $projectsRoot "MergedProjectWorking"

Write-Host "Source root: $srcRoot"
Write-Host "Destination (merged): $dest"

# Create destination and module folders
New-Item -Path $dest -ItemType Directory -Force | Out-Null
$moduleMap = @{
    "Phan-he-1" = "module1";
    "Phan-he-2" = "module2";
    "Phan-he-3" = "module3";
    "Phan-he-4" = "module4";
}

foreach ($src in $moduleMap.Keys) {
    $fullSrc = Join-Path $srcRoot $src
    if (-Not (Test-Path $fullSrc)) {
        Write-Warning "Source folder not found: $fullSrc"
        continue
    }
    $destModule = Join-Path $dest $($moduleMap[$src])
    Write-Host "Copying $fullSrc -> $destModule"
    Copy-Item -Path $fullSrc -Destination $destModule -Recurse -Force
}

# Create common folder
$common = Join-Path $dest "common"
New-Item -Path $common -ItemType Directory -Force | Out-Null

# Find duplicate filenames across modules (by name only) and move first occurrence to common
$filesByName = @{}
$moduleDirs = Get-ChildItem -Path $dest -Directory | Where-Object { $_.Name -like 'module*' }
foreach ($m in $moduleDirs) {
    $files = Get-ChildItem -Path $m.FullName -Recurse -File -ErrorAction SilentlyContinue
    foreach ($f in $files) {
        $name = $f.Name.ToLower()
        if (-not $filesByName.ContainsKey($name)) { $filesByName[$name] = @() }
        $filesByName[$name] += $f.FullName
    }
}

$duplicates = $filesByName.GetEnumerator() | Where-Object { $_.Value.Count -gt 1 }

foreach ($dup in $duplicates) {
    $name = $dup.Key
    $paths = $dup.Value
    # Move the first file to common (if not already in common)
    $first = $paths[0]
    $target = Join-Path $common $name
    if ($first -notlike "*\\common\\*") {
        Write-Host "Moving canonical $name -> common"
        Move-Item -Path $first -Destination $target -Force
    }
    # For remaining files, replace with a small include or a pointer file for manual review
    for ($i=1; $i -lt $paths.Count; $i++) {
        $p = $paths[$i]
        if ($p -like "*\\common\\*") { continue }
        $ext = [io.path]::GetExtension($p).ToLower()
        if ($ext -eq '.css' -or $ext -eq '.js') {
            # Replace with small loader file that imports from ../common
            $rel = "../common/$name"
            $content = "/* Auto-generated: centralized to /common/$name */`n@import url('$rel');"
            Set-Content -Path $p -Value $content -Force;
        } elseif ($ext -eq '.php') {
            # Replace file with PHP include to common file
            $rel = "../common/$name"
            $content = "<?php // Auto-include centralized file\nrequire_once __DIR__ . '/..\\common\\$name'; ?>"
            Set-Content -Path $p -Value $content -Force;
        } else {
            # leave binary files but notify
            Write-Host "Duplicate resource needs manual review: $p"
        }
    }
}

# Place database_final.sql into dest
$schemaSrc = Join-Path $PSScriptRoot 'database_final.sql'
if (Test-Path $schemaSrc) {
    Copy-Item -Path $schemaSrc -Destination (Join-Path $dest 'database_final.sql') -Force
    Write-Host "Copied database_final.sql to merged folder."
} else {
    Write-Warning "database_final.sql not found next to script. Please place it there."
}

# Run quick PHP lint on top-level index files of each module (if php is installed)
$php = Get-Command php -ErrorAction SilentlyContinue
if ($php) {
    foreach ($m in $moduleDirs) {
        $idx = Join-Path $m.FullName 'index.php'
        if (Test-Path $idx) {
            Write-Host "Checking PHP syntax of $idx"
            & php -l $idx | Write-Host
        }
    }
} else {
    Write-Host "PHP CLI not found; skipping php -l checks."
}

# Generate a simple actions log
$log = Join-Path $dest 'merge_actions.log'
$report = @()
$report += "Merged on: $(Get-Date -Format u)"
$report += "Source root: $srcRoot"
$report += "Destination: $dest"
$report += "Modules copied: $($moduleMap.Keys -join ', ')"
$report += "Duplicates moved to: $common"
$report | Out-File -FilePath $log -Encoding utf8

Write-Host "Merge script finished. Review $dest and run the app (XAMPP) to validate."