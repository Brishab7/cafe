<?php
declare(strict_types=1);
$adminTitle = 'Table QR Code Studio';
require __DIR__ . '/includes/admin_header.php';
$menuUrl = url('menu.php');
?>
<style>
.qr-card {
    background: #FFFFFF;
    border: 1px solid #111111;
    max-width: 360px;
    padding: 36px 28px;
    text-align: center;
    margin: 20px auto;
}
.qr-card h3 { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; letter-spacing: 0.16em; margin-bottom: 6px; }
.qr-card p { font-size: 0.85rem; color: #6E6A63; margin-bottom: 22px; }
#qrcode { display: inline-block; padding: 14px; background: #FFFFFF; border: 1px solid #E8E8E8; }
@media print {
    .admin-sidebar, .admin-topbar, .no-print { display: none !important; }
    .admin-shell { display: block; }
    .panel { border: none; box-shadow: none; }
}
</style>

<div class="panel">
    <div class="no-print" style="margin-bottom:20px;">
        <h2>Digital Menu QR Code</h2>
        <p style="font-size:0.9rem; color:var(--muted);">Target URL: <strong><?= e($menuUrl) ?></strong></p>
        <div style="margin-top:16px; display:flex; gap:12px;">
            <button type="button" class="btn-sm" onclick="downloadQR()">Download QR PNG</button>
            <button type="button" class="btn-sm outline" onclick="window.print()">Print Table Tent Card</button>
        </div>
    </div>

    <div class="qr-card" id="printCard">
        <h3><?= e(setting('cafe_name', 'POKHARA CAFE')) ?></h3>
        <p>Scan to Explore Our Digital Menu</p>
        <div id="qrcode"></div>
        <p style="margin-top:18px; margin-bottom:0; font-size:0.75rem; letter-spacing:0.12em; text-transform:uppercase;">A Little Escape in Every Cup</p>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const qrContainer = document.getElementById('qrcode');
new QRCode(qrContainer, {
    text: <?= json_encode($menuUrl) ?>,
    width: 220,
    height: 220,
    colorDark: "#111111",
    colorLight: "#FFFFFF",
    correctLevel: QRCode.CorrectLevel.H
});

function downloadQR() {
    const canvas = qrContainer.querySelector('canvas');
    if (!canvas) return;
    const link = document.createElement('a');
    link.download = 'pokhara-cafe-menu-qr.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
}
</script>
<?php require __DIR__ . '/includes/admin_footer.php'; ?>