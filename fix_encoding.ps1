param (
    [string]$Path = "d:\xampp\htdocs\GlocalOpportunities"
)

$extensions = "*.php"

# Char constructions used for searching
# We use [char] codes to avoid script file encoding issues in PowerShell 5.1
$bad_apo = [string][char]0x00E2 + [string][char]0x20AC + [string][char]0x2122
$bad_ldq = [string][char]0x00E2 + [string][char]0x20AC + [string][char]0x0153
$bad_hyphen_seq = [string][char]0x00E2 + [string][char]0x20AC + [string][char]0x2018
$bad_emdash_seq = [string][char]0x00E2 + [string][char]0x20AC + [string][char]0x201D
$bad_endash_seq = [string][char]0x00E2 + [string][char]0x20AC + [string][char]0x2013
$bad_nbsp_seq = [string][char]0x00C2 + [string][char]0x00A0
$bad_prefix = [string][char]0x00E2 + [string][char]0x20AC

Write-Host "Scanning $Path..." 
$files = Get-ChildItem -Path $Path -Filter $extensions -Recurse -File

Write-Host "Found $($files.Count) files."

foreach ($file in $files) {
    try {
        $content = Get-Content -Path $file.FullName -Raw -Encoding UTF8
    } catch {
        Write-Host "Error reading $($file.Name): $_"
        continue
    }
    
    $originalLength = $content.Length
    $modified = $false

    # Direct replacements
    if ($content.Contains($bad_apo)) {
            $content = $content.Replace($bad_apo, "'")
            $modified = $true
    }
    
    if ($content.Contains($bad_ldq)) {
            $content = $content.Replace($bad_ldq, [string][char]0x201C)
            $modified = $true
    }
    
    if ($content.Contains($bad_hyphen_seq)) {
            $content = $content.Replace($bad_hyphen_seq, "-")
            $modified = $true
    }
    
    if ($content.Contains($bad_emdash_seq)) {
            $content = $content.Replace($bad_emdash_seq, [string][char]0x2014)
            $modified = $true
    }
    
        if ($content.Contains($bad_endash_seq)) {
            $content = $content.Replace($bad_endash_seq, [string][char]0x2013)
            $modified = $true
    }

    if ($content.Contains($bad_nbsp_seq)) {
            $content = $content.Replace($bad_nbsp_seq, " ")
            $modified = $true
    }

    # Fallback check for remaining E2 80 prefix (usually Right Double Quote)
    $rdq_artifact = $bad_prefix 
    if ($content.Contains($rdq_artifact)) {
            $content = $content.Replace($rdq_artifact, [string][char]0x201D)
            $modified = $true
    }

    if ($modified) {
        Write-Host "Fixed: $($file.Name)"
        try {
            [System.IO.File]::WriteAllText($file.FullName, $content, [System.Text.Encoding]::UTF8)
        } catch {
            Write-Host "Error writing $($file.Name): $_"
        }
    }
}
Write-Host "Done."
