"""Build a minimal installable release ZIP; no repo or test files included."""
from pathlib import Path
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED
root = Path(__file__).resolve().parents[1]
files = ['statsskuld-currency.php', 'uninstall.php', 'readme.txt', 'LICENSE', 'assets/converter.css', 'assets/converter.js']
out = root / 'dist' / 'statsskuld-currency-1.0.0.zip'
out.parent.mkdir(exist_ok=True)
with ZipFile(out, 'w', ZIP_DEFLATED) as archive:
    for name in files:
        info = ZipInfo('statsskuld-currency/' + name)
        info.external_attr = 0o100644 << 16
        info.compress_type = ZIP_DEFLATED
        archive.writestr(info, (root / name).read_bytes())
print(out)
