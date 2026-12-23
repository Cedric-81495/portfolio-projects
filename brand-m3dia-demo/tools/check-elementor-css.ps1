# Lists Elementor 4 style classes used on a page that have no matching CSS.
# No output under "Elements without CSS" means every element is styled.
param([string]$Url = "http://localhost:8881")

$html = (Invoke-WebRequest $Url -UseBasicParsing).Content
$css  = ([regex]::Matches($html, '(?s)<style[^>]*>(.*?)</style>') | ForEach-Object { $_.Groups[1].Value }) -join "`n"
$links = [regex]::Matches($html, "href=['""](http://localhost:8881[^'""]+\.css[^'""]*)['""]") |
    ForEach-Object { $_.Groups[1].Value } | Select-Object -Unique
foreach ($u in $links) { try { $css += "`n" + (Invoke-WebRequest $u -UseBasicParsing).Content } catch {} }

"Checked: $Url"
"Elements without CSS:"
[regex]::Matches($html, 'e-[0-9a-f]{7}-[0-9a-f]{7}') | ForEach-Object Value | Select-Object -Unique |
    Where-Object { $css -notmatch [regex]::Escape(".$_") }
