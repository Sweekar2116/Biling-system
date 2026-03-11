# Rename long product image filenames to short GitHub-friendly names
# Also generates SQL UPDATE statements to sync the database

$baseDir = $PSScriptRoot
$adminProductDir = Join-Path $baseDir "Admin\product"
$employeeProductDir = Join-Path $baseDir "Employee\product"
$sqlOutputFile = Join-Path $baseDir "update_image_names.sql"

# ---------------------------------------------------------------
# MAPPING: old filename => new short filename
# ---------------------------------------------------------------
$renameMap = [ordered]@{
    "amici-smartmcb-banner.png"                                                                                                                                          = "amici-mcb.png"
    "anchoranchor-by-panasonic-wire.jpg"                                                                                                                                 = "anchor-wire.jpg"
    "anchorimages.jpeg"                                                                                                                                                  = "anchor-img.jpeg"
    "bajaj-ceiling-fandownload-7.jpg"                                                                                                                                    = "bajaj-fan.jpg"
    "cableanchor-by-panasonic-wire.jpg"                                                                                                                                  = "cable-anchor.jpg"
    "cablec1.png"                                                                                                                                                        = "cable-c1.png"
    "cablec2.png"                                                                                                                                                        = "cable-c2.png"
    "cablec5.jpg"                                                                                                                                                        = "cable-c5.jpg"
    "cablekei-three-core-aluminium-conductor-xlpe-insulated-circular-round-wire-armoured-cable-19-33-kv-e-95-sq-mm-20-04-2021-675-226751383-jqz9r.avif"                 = "cable-kei-alum.avif"
    "cablekei-three-core-copper-conductor-xlpe-insulated-circular-strip-armoured-cable-19-33-kv-e-300-sq-mm-20-04-2021-671-226751379-36q0b.avif"                        = "cable-kei-copper.avif"
    "cablemcb-banner.png"                                                                                                                                                = "cable-mcb.png"
    "cablemoulded-case-circuit-breaker-dc-application-2217215087-ssty4xyv.avif"                                                                                         = "cable-mccb.avif"
    "cablemoulded-case-circuit-breaker-dc-application-2217215087-ssty4xyv.jpg"                                                                                          = "cable-mccb.jpg"
    "cablemoulded-case-circuit-breaker-dc-application-2217215087-ssty4xyv.png"                                                                                          = "cable-mccb.png"
    "cablemoulded-case-circuit-breakers-winbreak1-2217215069-qrwyrsml.avif"                                                                                             = "cable-winbreak1.avif"
    "cablemoulded-case-circuit-breakers-winbreak1-2217215069-qrwyrsml.png"                                                                                              = "cable-winbreak1.png"
    "Cromptonairus-fan.png"                                                                                                                                              = "crompton-fan.png"
    "EvereadyCOB-Deep-Down-Light.jpg"                                                                                                                                    = "eveready-cob.jpg"
    "EvereadyHigh-Bay-Light-With-Lens.jpg"                                                                                                                               = "eveready-bay.jpg"
    "evereadyindoasian-4-step-fan-regulator-100w-2217230635-t72u0.avif"                                                                                                 = "eveready-reg.avif"
    "fan1100x1100.jpg"                                                                                                                                                   = "fan1.jpg"
    "great-white1100x1100.jpg"                                                                                                                                           = "gw-1.jpg"
    "great-whiteconduits-pipe.png"                                                                                                                                       = "gw-pipe.png"
    "great-whiteconduits-pipe-1.png"                                                                                                                                     = "gw-pipe1.png"
    "great-whitedownload-9.jpg"                                                                                                                                          = "gw-dl9.jpg"
    "great-whitehome-cat-switch.png"                                                                                                                                     = "gw-switch.png"
    "great-whiteistockphoto-1136845083-612x612.jpg"                                                                                                                      = "gw-istock1.jpg"
    "great-whiteistockphoto-453066385-612x612.jpg"                                                                                                                       = "gw-istock2.jpg"
    "great-whiteistockphoto-901481168-612x612.jpg"                                                                                                                       = "gw-istock3.jpg"
    "great-whitetrivo-home.png"                                                                                                                                          = "gw-trivo.png"
    "great-white-wirehome-cat-wire-1.png"                                                                                                                                = "gw-wire.png"
    "greatwhiteconduits-pipe-1.png"                                                                                                                                      = "gw2-pipe1.png"
    "greatwhitedownload-9.jpg"                                                                                                                                           = "gw2-dl9.jpg"
    "greatwhitehome-cat-ha.png"                                                                                                                                          = "gw-ha.png"
    "greatwhitehpl-one-way-switch-2217216584-ie1uuina.avif"                                                                                                             = "gw-hpl-switch.avif"
    "greatwhiteindoasian-4-step-fan-regulator-100w-2217230635-t72.avif"                                                                                                 = "gw-reg1.avif"
    "greatwhiteindoasian-4-step-fan-regulator-100w-2217230635-t72u0ecr.avif"                                                                                            = "gw-reg2.avif"
    "greatwhiteistockphoto-453066385-612x612.jpg"                                                                                                                        = "gw2-istock2.jpg"
    "greatwhiteistockphoto-901481168-612x612.jpg"                                                                                                                        = "gw2-istock3.jpg"
    "greatwhitemcb-banner.png"                                                                                                                                           = "gw-mcb.png"
    "greatwhitemyrius-nextgen-6a-switch-1-way-1m-light-marking-white-2217219875-rneq15j4.avif"                                                                          = "gw-myrius.avif"
    "greatwhiteswitch.jpg"                                                                                                                                               = "gw-switch2.jpg"
    "havells1100x1100.jpg"                                                                                                                                               = "havells-1.jpg"
    "havells2-37.png"                                                                                                                                                    = "havells-2.png"
    "havells600x400_0029_Energy-Star-Rosewood.png"                                                                                                                       = "havells-energy.png"
    "havellsairus-fan.png"                                                                                                                                               = "havells-fan.png"
    "havelsCOB-Deep-Down-Light.jpg"                                                                                                                                      = "havells-cob.jpg"
    "havelshavells-standard-wire.jpg"                                                                                                                                    = "havells-wire.jpg"
    "havellskei-three-core-aluminium-conductor-xlpe-insulated-circular-round-wire-armoured-cable-19-33-kv-e-95-sq-mm-20-04-2021-675-226751383-jqz9r.avif"              = "havells-kei-alum.avif"
    "jnmijbanner_2.jpg"                                                                                                                                                  = "jnmij-b2.jpg"
    "jnmijbanner_3.jpg"                                                                                                                                                  = "jnmij-b3.jpg"
    "jnmijHigh-Bay-Light-With-Lens.jpg"                                                                                                                                  = "jnmij-bay.jpg"
    "jnmijwhatsapp-image-2022-12-14-at-17-29-56.jpg"                                                                                                                    = "jnmij-wp.jpg"
    "kei_air_compressor_ke_6kei_air_compressor_ke_6__15024320_0.avif"                                                                                                   = "kei-comp-6a.avif"
    "kei_air_compressor_ke_8c7.jpg"                                                                                                                                      = "kei-comp-8.jpg"
    "KEIkei_air_compressor_ke_6__15024320_0.avif"                                                                                                                       = "kei-comp-6.avif"
    "KEIkei_air_compressor_ke_8__15024321_0.avif"                                                                                                                       = "kei-comp-8b.avif"
    "kei-three-core-aluminium-conductorc6.jpg"                                                                                                                           = "kei-alum-c6.jpg"
    "ledled.jpg"                                                                                                                                                         = "led.jpg"
    "ledled-strip-light-product-image-1.jpg"                                                                                                                             = "led-strip.jpg"
    "legrandistockphoto-901481168-612x612.jpg"                                                                                                                           = "legrand-istock.jpg"
    "Legrandtrivo-home.png"                                                                                                                                              = "legrand-trivo.png"
    "moulded-case-circuit-breakers-winbreak2moulded-case-circuit.avif"                                                                                                  = "mccb-winbreak2.avif"
    "niiidownload-9.jpg"                                                                                                                                                 = "niii-dl9.jpg"
    "niiihCOB-Deep-Down-Light.jpg"                                                                                                                                       = "niii-cob.jpg"
    "pipeconduits-pipe.png"                                                                                                                                              = "pipe-conduit.png"
    "Polycabdownload.jpeg"                                                                                                                                               = "polycab-dl.jpeg"
    "polycabdownload-1.jpeg"                                                                                                                                             = "polycab-dl1.jpeg"
    "Polycabhome-cat-ha.png"                                                                                                                                             = "polycab-ha.png"
    "polycabhome-cat-lighting-1.png"                                                                                                                                     = "polycab-light.png"
    "Polycabhome-cat-switch.png"                                                                                                                                         = "polycab-switch.png"
    "Polycabhpl-one-way-switch-2217216584-ie1uuina.avif"                                                                                                                 = "polycab-hpl.avif"
    "Polycablegrand-myrius-nextgen-6a-switch-1-way-1m-with-fan-marking-white-2217219881-u8t8gldd.avif"                                                                  = "polycab-myrius-fan.avif"
    "Polycabmyrius-nextgen-6a-switch-1-way-1m-light-marking-white-2217219875-rneq15j4.avif"                                                                             = "polycab-myrius.avif"
    "polycabpolycab-wires.jpg"                                                                                                                                           = "polycab-wire.jpg"
    "pvc-pipesconduits-pipe.png"                                                                                                                                         = "pvc-pipe.png"
    "vgradmoulded-case-circuit-breakers-winbreak-cs-cn13-2217215052-ao7fdows.avif"                                                                                      = "vgrad-winbreak.avif"
    "vgradwires.jpg"                                                                                                                                                     = "vgrad-wire.jpg"
    "v-guardvguard-cable-1-bg.jpg"                                                                                                                                       = "vguard-cable.jpg"
    "wireanchor-by-panasonic-wire.jpg"                                                                                                                                   = "wire-anchor.jpg"
}

# ---------------------------------------------------------------
# Function: rename files in a given directory
# ---------------------------------------------------------------
function Rename-ProductImages {
    param([string]$dir)

    if (-not (Test-Path $dir)) {
        Write-Host "  [SKIP] Directory not found: $dir" -ForegroundColor Yellow
        return
    }

    Write-Host "`nProcessing: $dir" -ForegroundColor Cyan

    foreach ($entry in $renameMap.GetEnumerator()) {
        $oldPath = Join-Path $dir $entry.Key
        $newPath = Join-Path $dir $entry.Value

        if (Test-Path $oldPath) {
            if ($entry.Key -ne $entry.Value) {
                Rename-Item -LiteralPath $oldPath -NewName $entry.Value -Force
                Write-Host "  RENAMED: $($entry.Key)  ->  $($entry.Value)" -ForegroundColor Green
            }
        }
        # else: file not in this folder, silently skip
    }
}

# ---------------------------------------------------------------
# Rename files
# ---------------------------------------------------------------
Rename-ProductImages -dir $adminProductDir
Rename-ProductImages -dir $employeeProductDir

# ---------------------------------------------------------------
# Generate SQL UPDATE statements
# ---------------------------------------------------------------
$sqlLines = @()
$sqlLines += "-- Run this against your 'sai dugra' database after renaming images"
$sqlLines += "-- Table: addproduct   Column: image"
$sqlLines += ""
$sqlLines += "USE \`sai dugra\`;"
$sqlLines += ""

foreach ($entry in $renameMap.GetEnumerator()) {
    if ($entry.Key -ne $entry.Value) {
        $old = $entry.Key -replace "'", "''"
        $new = $entry.Value -replace "'", "''"
        $sqlLines += "UPDATE \`addproduct\` SET \`image\` = '$new' WHERE \`image\` = '$old';"
    }
}

$sqlLines | Set-Content -Path $sqlOutputFile -Encoding UTF8
Write-Host "`nSQL UPDATE file written to: $sqlOutputFile" -ForegroundColor Cyan
Write-Host "`nDone! Run update_image_names.sql in phpMyAdmin to update the database." -ForegroundColor Green
