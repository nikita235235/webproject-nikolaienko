param([ValidateSet('Auth','Rights','Audit','DbError')][string]$Mode='Auth')
$ErrorActionPreference='Stop'
[Console]::OutputEncoding=[Text.Encoding]::UTF8
$base='http://localhost:8000/api'
$php='C:\xampp\php\php.exe'
$accounts=[System.Collections.Generic.List[string]]::new()
$jars=[System.Collections.Generic.List[string]]::new()
$keep=$false
function New-Jar {
    $jar=[IO.Path]::GetTempFileName()
    $jars.Add($jar)
    return $jar
}
function Request-Api {
    param([string]$Method,[string]$Path,[int]$Expected,[string]$Jar='', [object]$Body=$null,[string]$Csrf='')
    $argsList=@('-sS','-i','-X',$Method,'-H','Origin: http://localhost:5173')
    if($Jar){$argsList+=@('-b',$Jar,'-c',$Jar)}
    if($Csrf){$argsList+=@('-H',"X-CSRF-Token: $Csrf")}
    $temp=$null
    try {
        if($null -ne $Body){
            $temp=[IO.Path]::GetTempFileName()
            [IO.File]::WriteAllText($temp,($Body|ConvertTo-Json -Compress),([Text.UTF8Encoding]::new($false)))
            $argsList+=@('-H','Content-Type: application/json','--data-binary',"@$temp")
        }
        $argsList+="$base$Path"
        $lines=@(& curl.exe @argsList)
        if($LASTEXITCODE -ne 0){throw 'curl failed. Check the PHP server.'}
        $line=$lines|Where-Object{$_ -match '^HTTP/'}|Select-Object -Last 1
        Write-Host "$Method $Path -> $line"
        if($line -notmatch "^HTTP/[^ ]+ $Expected( |$)"){throw "Expected HTTP $Expected"}
        $cookie=$lines|Where-Object{$_ -match '^Set-Cookie:'}|Select-Object -Last 1
        if($cookie -and $Mode -eq 'Auth'){
            $flags=($cookie -split ';'|Select-Object -Skip 1) -join ';'
            Write-Host "  Cookie: [session ID hidden];$flags"
        }
        $bodyLine=$lines|Where-Object{$_ -match '^\s*\{'}|Select-Object -Last 1
        if($bodyLine){return ($bodyLine|ConvertFrom-Json)}
        return $null
    } finally {if($temp){Remove-Item $temp -ErrorAction SilentlyContinue}}
}
function New-AuditAccount {
    $email='pr18-audit-'+([Guid]::NewGuid().ToString('N').Substring(0,12))+'@example.test'
    $password='Pr18!'+[Guid]::NewGuid().ToString('N')
    $jar=New-Jar
    $result=Request-Api POST '/auth/register' 201 $jar @{name='PR18 Audit';email=$email;password=$password;confirm=$password}
    $accounts.Add($email)
    return @{email=$email;password=$password;jar=$jar;id=$result.data.id}
}
function Login-Audit($account) {
    $result=Request-Api POST '/auth/login' 200 $account.jar @{email=$account.email;password=$account.password}
    $account.csrf=$result.csrf
    Write-Host "  User ID: $($result.data.id) | role: $($result.data.role)"
}
function Create-Test($account,[string]$Name='PR18 rights test'){
    return Request-Api POST '/sneakers' 201 $account.jar @{name=$Name;brand_id=1;price=1234} $account.csrf
}
try {
    switch($Mode){
        'Auth' {
            $a=New-AuditAccount
            $dup=Request-Api POST '/auth/register' 422 $a.jar @{name='PR18 Audit';email=$a.email;password=$a.password;confirm=$a.password}
            Write-Host "  Duplicate email field: $([bool]$dup.error.fields.email)"
            $wrong=Request-Api POST '/auth/login' 401 $a.jar @{email=$a.email;password='incorrect'}
            $missing=Request-Api POST '/auth/login' 401 $a.jar @{email='nonexistent-pr18@example.test';password='incorrect'}
            Write-Host "  Same login error: $($wrong.error.message -eq $missing.error.message)"
            Login-Audit $a
            $me=Request-Api GET '/auth/me' 200 $a.jar
            Write-Host "  Session user ID: $($me.data.id); no password field: $(-not ($me.data.PSObject.Properties.Name -contains 'password_hash'))"
            & $php server/tools/audit-user.php status $a.email
            $null=Request-Api POST '/auth/logout' 204 $a.jar $null $a.csrf
            $null=Request-Api GET '/auth/me' 401 $a.jar
        }
        'Rights' {
            $a=New-AuditAccount;Login-Audit $a
            $b=New-AuditAccount;Login-Audit $b
            $item=Create-Test $a;$id=$item.data.id
            Write-Host "Test product ID: $id | owner: $($a.id)"
            $null=Request-Api DELETE "/sneakers/$id" 401
            $null=Request-Api DELETE "/sneakers/$id" 403 $b.jar $null $b.csrf
            $null=Request-Api DELETE "/sneakers/$id" 403 $a.jar
            Write-Host '  Missing CSRF token rejected'
            $null=Request-Api GET "/sneakers/$id" 200
            $null=Request-Api DELETE "/sneakers/$id" 204 $a.jar $null $a.csrf
            $item=Create-Test $a;$id=$item.data.id
            & $php server/tools/audit-user.php promote $b.email
            Login-Audit $b
            $null=Request-Api DELETE "/sneakers/$id" 204 $b.jar $null $b.csrf
            $null=Request-Api GET "/sneakers/$id" 404
        }
        'Audit' {
            $a=New-AuditAccount;Login-Audit $a
            $q=[Uri]::EscapeDataString("' OR '1'='1")
            $rows=Request-Api GET "/sneakers?q=$q" 200
            Write-Host "SQL injection test: $($rows.meta.total) rows"
            if($rows.meta.total -ne 0){throw 'Unexpected search result'}
            $payload='<script>alert(1)</script>'
            $item=Create-Test $a $payload
            Write-Host "XSS sample created: ID $($item.data.id) | $($item.data.name)"
            Write-Host "Open in React: http://localhost:5173/sneakers/$($item.data.id)"
            Write-Host "Audit email for cleanup: $($a.email)"
            & $php server/tools/audit-user.php status $a.email
            $keep=$true
        }
        'DbError' {
            $result=Request-Api GET '/sneakers' 500
            Write-Host "Response: $($result|ConvertTo-Json -Compress -Depth 5)"
        }
    }
    Write-Host "$Mode checks: PASS"
} finally {
    if(-not $keep){foreach($email in $accounts){& $php server/tools/audit-user.php cleanup $email}}
    foreach($jar in $jars){Remove-Item $jar -ErrorAction SilentlyContinue}
}
