# Image Rename Script - Fixes filenames with spaces, parentheses, and special characters
# Also renames '1 img' directories to '1img' and updates all PHP references

$root = "c:\Users\HP\Documents\sai-durga-billing-system\sai-durga-billing-system\sai-durga-billing-system"
Set-Location $root

function Get-CleanName {
    param([string]$name)
    $ext = [System.IO.Path]::GetExtension($name).ToLower()
    $base = [System.IO.Path]::GetFileNameWithoutExtension($name)

    # WhatsApp images: keep hash at end for uniqueness
    if ($base -match '^WhatsApp Image \d{4}-\d{2}-\d{2} at [\d.]+_([a-fA-F0-9]+)$') {
        $hash = $matches[1].ToLower()
        return "whatsapp-img-$hash$ext"
    }

    $base = $base.ToLower()

    # Remove parentheses keeping number e.g. " (1)" -> "-1"
    $base = $base -replace '\s*\(\s*(\d+)\s*\)', '-$1'
    # Remove empty parentheses
    $base = $base -replace '\s*\(\s*\)', ''

    # Replace spaces with hyphens
    $base = $base -replace '\s+', '-'

    # Remove commas
    $base = $base -replace ',', ''

    # Remove trailing underscores and dots in basename
    $base = $base -replace '[_\.]+$', ''

    # Replace sequences of underscores/hyphens/dots with a single hyphen
    $base = $base -replace '[_\-\.]+', '-'

    # Trim leading/trailing hyphens
    $base = $base.Trim('-')

    # Truncate to 60 chars if too long
    if ($base.Length -gt 60) {
        $base = $base.Substring(0, 60).TrimEnd('-')
    }

    return "$base$ext"
}

# -----------------------------------------------------------------------
# STEP 1: Rename image files with problematic characters
# -----------------------------------------------------------------------
Write-Host "`n=== STEP 1: Renaming image files ===" -ForegroundColor Cyan

$extensions = "*.jpg","*.jpeg","*.png","*.gif","*.svg","*.webp","*.bmp","*.ico","*.avif"

# Collect all problem images (has space, ( ) , or trailing _ before extension)
$imgs = Get-ChildItem -Recurse -Include $extensions |
    Where-Object { $_.Name -match ' |\(|\)|,|_\.' }

# Build mapping first (to avoid mid-rename conflicts)
$renameMap = @()
foreach ($img in $imgs) {
    $newName = Get-CleanName $img.Name
    if ($img.Name -ne $newName) {
        $renameMap += [PSCustomObject]@{
            OldPath = $img.FullName
            OldName = $img.Name
            NewName = $newName
            Dir     = $img.DirectoryName
        }
    }
}

# Apply renames (skip if destination already exists)
$fileRenames = @{}  # oldName -> newName for PHP update
foreach ($r in $renameMap) {
    $newPath = Join-Path $r.Dir $r.NewName
    if (Test-Path $newPath) {
        Write-Host "SKIP (exists): $($r.OldName) -> $($r.NewName)" -ForegroundColor Yellow
    } else {
        Rename-Item -Path $r.OldPath -NewName $r.NewName
        Write-Host "Renamed: $($r.OldName) -> $($r.NewName)" -ForegroundColor Green
        # Store for PHP update (use last seen mapping; same name in multiple dirs gets same new name)
        $fileRenames[$r.OldName] = $r.NewName
    }
}

# -----------------------------------------------------------------------
# STEP 2: Rename '1 img' directories to '1img'
# -----------------------------------------------------------------------
Write-Host "`n=== STEP 2: Renaming directories ===" -ForegroundColor Cyan

# Sort descending so deepest paths are renamed first
$spaceDirs = Get-ChildItem -Recurse -Directory |
    Where-Object { $_.Name -match ' ' } |
    Sort-Object FullName -Descending

foreach ($dir in $spaceDirs) {
    $newDirName = $dir.Name -replace '\s+', ''
    $newDirPath = Join-Path $dir.Parent.FullName $newDirName
    if (Test-Path $newDirPath) {
        Write-Host "SKIP dir (exists): $($dir.Name) -> $newDirName" -ForegroundColor Yellow
    } else {
        Rename-Item -Path $dir.FullName -NewName $newDirName
        Write-Host "Dir renamed: $($dir.Name) -> $newDirName" -ForegroundColor Green
    }
}

# -----------------------------------------------------------------------
# STEP 3: Update PHP file references
# -----------------------------------------------------------------------
Write-Host "`n=== STEP 3: Updating PHP file references ===" -ForegroundColor Cyan

$phpFiles = Get-ChildItem -Recurse -Include "*.php"

foreach ($php in $phpFiles) {
    $content = Get-Content $php.FullName -Raw -Encoding UTF8
    if ($null -eq $content) { continue }

    $original = $content

    # Replace '1 img/' with '1img/' (directory rename)
    $content = $content -replace '1 img/', '1img/'

    # Replace each old image filename with new name
    foreach ($key in $fileRenames.Keys) {
        $oldEsc = [regex]::Escape($key)
        $newVal = $fileRenames[$key]
        $content = $content -replace $oldEsc, $newVal
    }

    # If content changed, write back
    if ($content -ne $original) {
        Set-Content -Path $php.FullName -Value $content -Encoding UTF8 -NoNewline
        Write-Host "Updated PHP: $($php.Name)" -ForegroundColor Green
    }
}

Write-Host "`n=== DONE ===" -ForegroundColor Cyan
Write-Host "Total files renamed: $($fileRenames.Count)" -ForegroundColor White
Write-Host "Total directories renamed: $($spaceDirs.Count)" -ForegroundColor White
