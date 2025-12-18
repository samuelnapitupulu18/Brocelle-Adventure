<?php
require_once __DIR__ . '/config/init.php';
include __DIR__ . '/includes/header.php';
?>

<main class="main-content">
    <div class="container" style="max-width: 900px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <a href="javascript:history.back()" style="color: var(--text-white); text-decoration: none;">
                <i class="fas fa-arrow-left" style="font-size: 20px;"></i>
            </a>
            <h1 style="font-size: 24px; font-weight: 600;">Syarat & Ketentuan Penyewaan</h1>
        </div>

        <div class="detail-section" style="padding: 32px;">
            <ol style="list-style: none; counter-reset: item; padding: 0;">
                <li style="counter-increment: item; margin-bottom: 32px; display: flex; gap: 16px;">
                    <span style="color: var(--primary); font-weight: bold; font-size: 24px; min-width: 32px;">1.</span>
                    <div>
                        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Identitas Penyewa</h3>
                        <p style="color: var(--text-gray); line-height: 1.8;">
                            Penyewa wajib menunjukkan identitas diri yang sah (KTP/SIM/Paspor) saat melakukan penyewaan. Identitas akan dicatat dan disimpan untuk keperluan administrasi.
                        </p>
                    </div>
                </li>

                <li style="counter-increment: item; margin-bottom: 32px; display: flex; gap: 16px;">
                    <span style="color: var(--primary); font-weight: bold; font-size: 24px; min-width: 32px;">2.</span>
                    <div>
                        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Uang Muka (Down Payment)</h3>
                        <p style="color: var(--text-gray); line-height: 1.8;">
                            Penyewa diwajibkan membayar uang muka minimal 50% dari total biaya sewa sebelum peralatan diserahkan. Pembayaran sisa biaya dilakukan saat pengambilan peralatan.
                        </p>
                    </div>
                </li>

                <li style="counter-increment: item; margin-bottom: 32px; display: flex; gap: 16px;">
                    <span style="color: var(--primary); font-weight: bold; font-size: 24px; min-width: 32px;">3.</span>
                    <div>
                        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Pemeriksaan Peralatan</h3>
                        <p style="color: var(--text-gray); line-height: 1.8;">
                            Sebelum peralatan diserahkan, penyewa wajib memeriksa kondisi peralatan bersama dengan petugas. Kerusakan yang ditemukan setelah penyerahan menjadi tanggung jawab penyewa.
                        </p>
                    </div>
                </li>

                <li style="counter-increment: item; margin-bottom: 32px; display: flex; gap: 16px;">
                    <span style="color: var(--primary); font-weight: bold; font-size: 24px; min-width: 32px;">4.</span>
                    <div>
                        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Tanggung Jawab Kerusakan</h3>
                        <p style="color: var(--text-gray); line-height: 1.8;">
                            Penyewa bertanggung jawab penuh atas kerusakan, kehilangan, atau pencurian peralatan selama masa sewa. Biaya perbaikan atau penggantian akan ditagihkan kepada penyewa sesuai dengan kondisi peralatan.
                        </p>
                    </div>
                </li>

                <li style="counter-increment: item; margin-bottom: 32px; display: flex; gap: 16px;">
                    <span style="color: var(--primary); font-weight: bold; font-size: 24px; min-width: 32px;">5.</span>
                    <div>
                        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Periode Sewa</h3>
                        <p style="color: var(--text-gray); line-height: 1.8;">
                            Periode sewa dihitung mulai dari tanggal dan waktu pengambilan hingga tanggal dan waktu pengembalian yang telah disepakati. Keterlambatan pengembalian akan dikenakan denda sesuai ketentuan.
                        </p>
                    </div>
                </li>

                <li style="counter-increment: item; margin-bottom: 32px; display: flex; gap: 16px;">
                    <span style="color: var(--primary); font-weight: bold; font-size: 24px; min-width: 32px;">6.</span>
                    <div>
                        <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 8px;">Pengembalian Peralatan</h3>
                        <p style="color: var(--text-gray); line-height: 1.8;">
                            Peralatan harus dikembalikan dalam kondisi bersih dan lengkap sesuai dengan daftar saat pengambilan. Pemeriksaan akhir akan dilakukan bersama penyewa sebelum penyewaan dinyatakan selesai.
                        </p>
                    </div>
                </li>
            </ol>

            <div style="display: flex; gap: 16px; margin-top: 32px; padding-top: 24px; border-top: 1px solid var(--dark-lighter);">
                <a href="javascript:history.back()" class="btn btn-secondary" style="flex: 1; padding: 16px; font-size: 18px; font-weight: 600;">
                    Tidak Setuju
                </a>
                <a href="/Brocelle/checkout.php" class="btn btn-primary" style="flex: 1; padding: 16px; font-size: 18px; font-weight: 600;">
                    Setuju
                </a>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

