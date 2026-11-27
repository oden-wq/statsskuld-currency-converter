"""Build a minimal installable development ZIP; no repo or test files included."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED
root = Path(__file__).resolve().parents[1]
files = ['statsskuld-currency.php', 'uninstall.php', 'readme.txt', 'LICENSE', 'assets/converter.css', 'assets/converter.js']
out = root / 'dist' / 'statsskuld-currency-0.1.0-preview.zip'
out.parent.mkdir(exist_ok=True)
with ZipFile(out, 'w', ZIP_DEFLATED) as archive:
    for name in files:
        archive.write(root / name, 'statsskuld-currency/' + name)
print(out)
