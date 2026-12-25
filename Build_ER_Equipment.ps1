# Windows PowerShell 5.1 + Microsoft Visio Desktop
$ErrorActionPreference = 'Stop'

function Set-VisioCell {
    param($Shape, [string]$Name, [string]$Formula)
    $cell = $Shape.CellsU($Name)
    $cell.FormulaForceU = $Formula
}

function Add-TableShape {
    param([double]$X, [double]$Y, [double]$Width, [double]$Height,
          [string]$Title, [string[]]$Fields)

    $shape = $page.DrawRectangle($X, $Y, ($X + $Width), ($Y + $Height))
    $shape.Text = (@($Title, '') + $Fields) -join "`r`n"
    Set-VisioCell $shape 'LinePattern' '1'
    Set-VisioCell $shape 'LineColor' 'RGB(40,40,40)'
    Set-VisioCell $shape 'LineWeight' '2.25 pt'
    Set-VisioCell $shape 'LineColorTrans' '0%'
    Set-VisioCell $shape 'FillPattern' '1'
    Set-VisioCell $shape 'FillForegnd' 'RGB(255,255,255)'
    Set-VisioCell $shape 'FillForegndTrans' '0%'
    Set-VisioCell $shape 'Char.Size' '12 pt'
    Set-VisioCell $shape 'Para.HorzAlign' '0'
    Set-VisioCell $shape 'VerticalAlign' '0'
    Set-VisioCell $shape 'TopMargin' '0.14 in'
    Set-VisioCell $shape 'LeftMargin' '0.16 in'
    return ,$shape
}

function Add-Label {
    param([double]$X, [double]$Y, [double]$Width, [double]$Height,
          [string]$Text, [string]$Size, [switch]$Bold)

    $shape = $page.DrawRectangle($X, $Y, ($X + $Width), ($Y + $Height))
    $shape.Text = $Text
    Set-VisioCell $shape 'LinePattern' '0'
    Set-VisioCell $shape 'FillPattern' '0'
    Set-VisioCell $shape 'Para.HorzAlign' '1'
    Set-VisioCell $shape 'VerticalAlign' '1'
    Set-VisioCell $shape 'Char.Size' $Size
    if ($Bold) {
        Set-VisioCell $shape 'Char.Style' '1'
    }
}

function Add-Relationship {
    param($ParentShape, $ChildShape, [double[]]$Endpoints,
          [double[]]$ParentPort, [double[]]$ChildPort)

    $connector = $page.DrawLine($Endpoints[0], $Endpoints[1], $Endpoints[2], $Endpoints[3])
    $begin = $connector.CellsU('BeginX')
    $end = $connector.CellsU('EndX')
    [void]$begin.GlueToPos($ParentShape, $ParentPort[0], $ParentPort[1])
    [void]$end.GlueToPos($ChildShape, $ChildPort[0], $ChildPort[1])
    Set-VisioCell $connector 'LineColor' 'RGB(40,40,40)'
    Set-VisioCell $connector 'LineWeight' '1 pt'
}

$visio = New-Object -ComObject Visio.Application
$visio.Visible = $true
$document = $visio.Documents.Add('')
$page = $visio.ActivePage
$page.Name = 'ER-диаграмма'
Set-VisioCell $page.PageSheet 'PageWidth' '11 in'
Set-VisioCell $page.PageSheet 'PageHeight' '8.5 in'

$users = Add-TableShape 0.6 5.45 2.6 1.94 'Пользователи' @(
    'Код пользователя (ПК)', 'Логин', 'Хеш пароля', 'Роль'
)
$types = Add-TableShape 3.75 5.45 2.6 1.94 'Типы оргтехники' @(
    'Код типа (ПК)', 'Название типа'
)
$departments = Add-TableShape 7.35 5.45 2.6 1.94 'Подразделения' @(
    'Код подразделения (ПК)', 'Название подразделения'
)
$equipment = Add-TableShape 2.75 1.15 2.9 2.79 'Оргтехника' @(
    'Код оргтехники (ПК)', 'Инвентарный номер', 'Название', 'Описание', 'Стоимость',
    'Код автора (ВК)', 'Код типа (ВК)', 'Код подразделения (ВК)'
)
$movements = Add-TableShape 7.35 1.76 2.6 1.96 'Движение оргтехники' @(
    'Код движения (ПК)', 'Код оргтехники (ВК)', 'Дата', 'Вид операции'
)

Add-Relationship $users $equipment @(1.9, 5.45, 3.475, 3.94) @(0.5, 0) @(0.25, 1)
Add-Relationship $types $equipment @(5.05, 5.45, 4.65, 3.94) @(0.5, 0) @((1.9 / 2.9), 1)
Add-Relationship $departments $equipment @(8.65, 5.45, 5.35, 3.94) @(0.5, 0) @((2.6 / 2.9), 1)
Add-Relationship $equipment $movements @(5.65, 2.74, 7.35, 2.74) @(1, (1.59 / 2.79)) @(0, 0.5)

Add-Label 1.51 5.06 0.3 0.27 '1' '13 pt'
Add-Label 3.02 4.02 0.3 0.27 '*' '13 pt'
Add-Label 4.69 5.06 0.3 0.27 '1' '13 pt'
Add-Label 4.25 4.02 0.3 0.27 '*' '13 pt'
Add-Label 8.29 5.06 0.3 0.27 '1' '13 pt'
Add-Label 5.6 4.12 0.3 0.27 '*' '13 pt'
Add-Label 5.75 2.84 0.3 0.27 '1' '13 pt'
Add-Label 6.95 2.84 0.3 0.27 '*' '13 pt'
Add-Label 0.3 7.73 10.4 0.47 'Материальный учёт оргтехники' '20 pt' -Bold
Add-Label 0.6 0.45 9.35 0.4 'ПК — первичный ключ     ВК — внешний ключ     1 — один     * — много' '11 pt'

$desktop = [Environment]::GetFolderPath('DesktopDirectory')
if (-not (Test-Path -LiteralPath $desktop -PathType Container)) {
    $desktop = $PSScriptRoot
}
$output = Join-Path $desktop 'ER_Equipment.vsdx'
if (Test-Path -LiteralPath $output) {
    $timestamp = Get-Date -Format 'yyyyMMdd_HHmmss_fff'
    $output = Join-Path $desktop "ER_Equipment_$timestamp.vsdx"
}
[void]$document.SaveAs($output)
if (-not (Test-Path -LiteralPath $output -PathType Leaf)) {
    throw 'Visio не сохранил файл диаграммы.'
}
Write-Host "Готово: $output"
