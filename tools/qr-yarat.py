"""Mobil tətbiqlərin Google Play QR kodlarını yaradır (fixit-theme/assets/img/).

Yeni tətbiq əlavə edəndə APPS siyahısına yazın və işlədin:
    pip install segno
    python tools/qr-yarat.py
Saytda tətbiq yalnız functions.php-dəki *_PLAYSTORE ünvanı dolu olanda görünür.
"""
import pathlib
import segno

APPS = {
    "qr-fixit-ticket-android.svg": ("az.fixit.ticket", "FIXIT Ticket - Google Play"),
    "qr-fixit-remote-android.svg": ("az.fixit.remote.mobile", "Fixit Remote - Google Play"),
}

out = pathlib.Path(__file__).resolve().parent.parent / "fixit-theme" / "assets" / "img"
for name, (pkg, title) in APPS.items():
    url = f"https://play.google.com/store/apps/details?id={pkg}"
    qr = segno.make(url, error="m")
    path = out / name
    qr.save(str(path), scale=1, border=2, dark="#0b1b33", light="#ffffff", xmldecl=False, title=title)
    svg = path.read_text(encoding="utf-8")
    side = qr.symbol_size(scale=1, border=2)[0]
    svg = svg.replace(f'width="{side}" height="{side}" class="segno"', f'viewBox="0 0 {side} {side}" shape-rendering="crispEdges"')
    path.write_text(svg, encoding="utf-8", newline="\n")
    print(name, url)
