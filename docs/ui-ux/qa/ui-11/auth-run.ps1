$ErrorActionPreference = 'Stop'
if (-not (Test-Path .tools/ui11-full.exit)) { throw 'Wait for the complete SQL suite' }
if ((Get-Content .tools/ui11-full.exit -Raw).Trim() -ne '0') { throw 'SQL suite must finish successfully before the isolated fixture' }
if (Get-CimInstance Win32_Process -Filter "Name = 'php.exe'" | Where-Object { $_.CommandLine -like '*phpunit*' }) { throw 'Do not share the test database with an active PHPUnit process' }
foreach ($flag in @('.tools/ui11-auth-ready.json','.tools/ui11-auth-stop','.tools/ui11-auth-cleanup.json')) {
    if (Test-Path -LiteralPath $flag -PathType Leaf) { Remove-Item -LiteralPath $flag }
}
New-Item -ItemType Directory -Path .tools/ui11-browser-sessions -Force | Out-Null
$fixture = Start-Process -FilePath (Join-Path $PWD '.tools/php/php.exe') -ArgumentList 'docs/ui-ux/qa/ui-11/auth-fixture.php' -WorkingDirectory $PWD -WindowStyle Hidden -RedirectStandardOutput .tools/ui11-auth-fixture.log -RedirectStandardError .tools/ui11-auth-fixture-errors.log -PassThru
$server = $null
try {
    $deadline = [DateTime]::UtcNow.AddSeconds(45)
    while (-not (Test-Path .tools/ui11-auth-ready.json)) {
        if ($fixture.HasExited) { throw 'Fixture did not become ready; inspect the private fixture logs' }
        if ([DateTime]::UtcNow -gt $deadline) { throw 'Fixture readiness timeout' }
        Start-Sleep -Milliseconds 100
    }
    $ready = Get-Content .tools/ui11-auth-ready.json -Raw | ConvertFrom-Json
    if (-not $ready.ready -or $ready.database -ne 'fresapos_test') { throw 'Unexpected database' }
    $server = Start-Process -FilePath (Join-Path $PWD '.tools/php/php.exe') -ArgumentList '-S','127.0.0.1:8106','docs/ui-ux/qa/ui-11/auth-router.php' -WorkingDirectory $PWD -WindowStyle Hidden -RedirectStandardOutput .tools/ui11-auth-server.log -RedirectStandardError .tools/ui11-auth-server-errors.log -PassThru
    $server.Id | Set-Content .tools/ui11-auth-server.pid
    Start-Sleep -Milliseconds 500
    if ($server.HasExited) { throw 'Isolated HTTP server did not start' }
    $identityResponse = Invoke-WebRequest -UseBasicParsing -Uri http://127.0.0.1:8106/login -TimeoutSec 15
    if ($identityResponse.Headers['X-FresaPOS-QA'] -ne 'ui11-auth-test') { throw 'Unexpected HTTP server; browser not started' }
    & 'C:/Users/Usuario/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/bin/node.exe' docs/ui-ux/qa/ui-11/auth-browser.cjs *> .tools/ui11-auth-browser.log
    $LASTEXITCODE | Set-Content .tools/ui11-auth-browser.exit
} finally {
    if ($server -and -not $server.HasExited) { Stop-Process -Id $server.Id -Force }
    'stop' | Set-Content .tools/ui11-auth-stop
    if (-not $fixture.WaitForExit(60000)) { throw 'Fixture cleanup pending; do not run more SQL tests' }
}
Get-Content .tools/ui11-auth-browser.log -Tail 5
Get-Content .tools/ui11-auth-cleanup.json
