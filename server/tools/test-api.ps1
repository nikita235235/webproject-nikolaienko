param([ValidateSet('Read','Errors','Write','Cors')][string]$Mode='Read')
$ErrorActionPreference = 'Stop'
[Console]::OutputEncoding = [Text.Encoding]::UTF8
$base = 'http://localhost:8000/api'
$origin = 'http://localhost:5173'
function Test-Request {
    param([string]$Method,[string]$Path,[int]$Expected,[object]$Body=$null,[string[]]$Extra=@())
    Write-Host "`n$Method $Path"
    $arguments = @('-sS','-i','-X',$Method,'-H',"Origin: $origin")
    $temp = $null
    try {
        if ($null -ne $Body) {
            $temp = [IO.Path]::GetTempFileName()
            [IO.File]::WriteAllText($temp,($Body | ConvertTo-Json -Compress), ([Text.UTF8Encoding]::new($false)))
            $arguments += @('-H','Content-Type: application/json','--data-binary',"@$temp")
        }
        $arguments += $Extra
        $arguments += "$base$Path"
        $lines = @(& curl.exe @arguments)
        if ($LASTEXITCODE -ne 0) { throw 'curl failed. Is PHP server running?' }
        $pattern = if ($Mode -eq 'Cors') { '^(HTTP/|Content-Type:|Location:|Allow:|Access-Control-Allow-|Vary:)' } else { '^(HTTP/|Content-Type:|Location:|Allow:)' }
        $headers = $lines | Where-Object { $_ -match $pattern }
        $headers | ForEach-Object { Write-Host $_ }
        $bodyLine = $lines | Where-Object { $_ -match '^\s*\{' } | Select-Object -Last 1
        $result = $null
        if ($bodyLine) { Write-Host $bodyLine; $result = $bodyLine | ConvertFrom-Json }
        $statusLine = $lines | Where-Object { $_ -match '^HTTP/' } | Select-Object -Last 1
        if ($statusLine -notmatch "^HTTP/[^ ]+ $Expected( |$)") { throw "Expected $Expected, received $statusLine" }
        return $result
    } finally {
        if ($temp) { Remove-Item $temp -ErrorAction SilentlyContinue }
    }
}
switch ($Mode) {
    'Read' {
        $null = Test-Request GET '/sneakers?category=1&q=Nike&sort=price-asc&page=1&limit=2' 200
        $null = Test-Request GET '/sneakers/1' 200
        $null = Test-Request GET '/brands' 200
    }
    'Errors' {
        $null = Test-Request GET '/sneakers/2147483647' 404
        $null = Test-Request GET '/unknown' 404
        $null = Test-Request PUT '/sneakers/1' 405
        $null = Test-Request POST '/sneakers' 422 @{name='';brand_id=999999;price=-1}
    }
    'Write' {
        $created = Test-Request POST '/sneakers' 201 @{name='Nike API PR17';brand_id=1;price=4500}
        $id = [int]$created.data.id
        if ($id -le 0) { throw 'Invalid ID returned by API' }
        $deleted = $false
        try {
            $null = Test-Request PATCH "/sneakers/$id" 200 @{name='Nike API PR17 Updated';price=4999}
            $null = Test-Request DELETE "/sneakers/$id" 204
            $deleted = $true
            $null = Test-Request GET "/sneakers/$id" 404
        } finally {
            if (-not $deleted) { & curl.exe -sS -X DELETE "$base/sneakers/$id" | Out-Null }
        }
    }
    'Cors' {
        $null = Test-Request OPTIONS '/sneakers/1' 204 -Extra @('-H','Access-Control-Request-Method: DELETE','-H','Access-Control-Request-Headers: content-type')
        $null = Test-Request POST '/feedback' 201 @{name='Nikita';email='test@example.com';size='42';message='PR17 local feedback test'}
    }
}
Write-Host "`n$Mode checks: PASS"
