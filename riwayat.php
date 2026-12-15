<?php
/**
 * riwayat.php
 * Dinonaktifkan untuk menjaga privasi data pelanggan.
 * Mengalihkan pengunjung ke halaman pemesanan utama.
 */

declare(strict_types=1);

header('Location: index.php', true, 302);
exit;
