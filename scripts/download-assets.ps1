# Télécharge les images du site d'origine vers public/img (usage local de développement)
param([string]$Root = "C:\Project\technodata")
$ErrorActionPreference = "Continue"
$base = "https://technodatasolutions.bj"
function Get-Img($url, $dest) {
  $dir = Split-Path $dest; if (!(Test-Path $dir)) { New-Item -ItemType Directory -Path $dir -Force | Out-Null }
  try { Invoke-WebRequest -Uri $url -OutFile $dest -UserAgent "Mozilla/5.0" -ErrorAction Stop; Write-Host "OK   $url" -ForegroundColor Green }
  catch { Write-Host "FAIL $url" -ForegroundColor Red }
}
$top = @("slide-1-1.jpg","experience3.jpg","slide-3-1.jpg","service.jpg","achievement.jpg","contact.jpg","Group.jpg","img-mission.jpg","img-strategie.jpg","img-objectif.jpg")
foreach ($f in $top) { Get-Img "$base/img/$f" "$Root\public\img\$f" }
$clients = @("soneb.jpg","afgc.jpg","assemble.png","boa.jpg","maep.png","fhi-360.jpg","sgds.jpg","poste.jpg","nsia.jpg","giz.png","sodeco.png","sistern.jpg","cmmb.png")
foreach ($f in $clients) { Get-Img "$base/img/clients/$f" "$Root\public\img\clients\$f" }
$ach = @("G2AgWquDKfjyAl5Iv7yyPsKJIjgk9cWrVhF0XZBa.png","GBOpruzvFRlAWdOLkQ6jfkbxdinVJKwZbZdyYlC4","oCtcaJMMnQiujBxZd91L6SsXf3gjHDZ4X6EQvGNJ.jpg","99pWntjqMiBHioy10l4oW3Ted1Q6G5JW7rTSyioz.jpg","fUsLhSjijDgj3ioLOmm5NfIOPJIouRqhQ4UsYLNz.jpg","SHV8Dka9pnkbPvcEywbyTpw9Y1njMrh2Gwg8ziEa.jpg","iHVYvhyPMRZ4xbXZxsFdtA8VJ4n0oCU5OID10HiI.jpg","HXDHNiLBWePlJHH6aDo36JqlQWsC2IKhFAig0rVx.jpg","QvAX9jFgM1VVfOiHwsf3EbqAy8BTq4HmAmO0y8XE.png","YD6BANMNvkxXT2o9PT5GceeAv5B291RB4iH8s94v.png","nzPPSzU64OV5CC661lTLNkEPhwTuFyvNwvhQJuuq.jpg","nUbx1ca0mFJkRyStKSx0paQHZMhFmlnmfOOYQSRT.png","dZTYTkPNB7M9WIDUFIuwMl5DEnHxaJeEbcQq3Ays.png","emybOQfj0WlVPQ7wIjNbvxN37UuP55VDSPikr191.png","ereadLaSpCli5lBwtpFYrZjEhU35q2uL9oNMzbjM.png","FDdF4On9OckeS7kbJRDeE6058tUBcQGqM9l5STHm.png","21hA18qdQ4Cm8Ed5vCamURV2eold6zFTMar4TjGS.png")
foreach ($f in $ach) { Get-Img "$base/storage/achievements/$f" "$Root\public\img\achievements\$f" }
