<?php

return [
    // Wishlist
    'buku_sudah_di_wishlist' => 'Buku sudah ada di wishlist.',
    'buku_ditambahkan_ke_wishlist' => 'Buku ditambahkan ke wishlist!',
    'buku_dihapus_dari_wishlist' => 'Buku dihapus dari wishlist.',
    'unauthorized' => 'Unauthorized.',

    // Phone verification gate
    'harus_verifikasi_telepon' => 'Anda harus verifikasi nomor telepon terlebih dahulu untuk meminjam buku langka.',
    'harus_verifikasi_telepon_buku_langka' => 'Anda harus verifikasi nomor telepon terlebih dahulu untuk buku langka.',

    // Exception messages (ditangkap jadi flash error)
    'booking_kedaluwarsa' => 'Booking Anda telah kedaluwarsa, silakan booking ulang.',
    'buku_diprioritaskan_booking' => 'Buku ini sedang diprioritaskan untuk pengguna booking. Silakan lakukan booking atau tunggu hingga booking selesai.',
    'antrian_dipromosikan' => 'Antrian booking telah dipromosikan ke pengguna sebelumnya. Silakan booking ulang atau tunggu giliran Anda.',
    'antrian_dipromosikan_ke_pengguna_lain' => 'Antrian booking telah dipromosikan ke pengguna sebelumnya. Silakan booking ulang atau tunggu giliran Anda.',
    'stok_buku_habis_silakan_booking' => 'Stok buku habis. Silakan lakukan booking.',
    'sudah_mengajukan_peminjaman' => 'Anda sudah mengajukan peminjaman buku ini.',
    'buku_tersedia_silakan_ajukan' => 'Buku tersedia. Silakan langsung mengajukan peminjaman.',
    'sudah_memesan_buku' => 'Anda sudah memesan buku ini.',
    'stok_buku_habis' => 'Stok buku habis.',
    'batas_buku_risiko_tinggi' => 'Batas peminjaman buku risiko tinggi sudah tercapai (maks 1 buku).',
    'batas_buku_risiko_sedang' => 'Batas peminjaman buku risiko sedang sudah tercapai (maks 2 buku).',
    'batas_total_peminjaman' => 'Batas total peminjaman sudah tercapai (maks 10 buku).',

    // Flash success
    'antrian_dipromosikan' => 'Antrian berikutnya telah dipromosikan.',
    'tidak_ada_antrian' => 'Tidak ada antrian tersisa.',
    'deposit_telah_dikembalikan' => 'Deposit telah dikembalikan.',
    'peminjaman_berhasil_diajukan' => 'Permintaan peminjaman berhasil diajukan!',
    'masuk_antrian_booking' => 'Anda masuk dalam antrian booking. Anda akan di-notify.',
    'booking_berhasil_dibatalkan' => 'Booking berhasil dibatalkan.',
    'pengajuan_peminjaman_dibatalkan' => 'Pengajuan peminjaman dibatalkan.',
    'booking_dibatalkan' => 'Booking dibatalkan!',
    'peminjaman_berhasil_disetujui' => 'Peminjaman berhasil disetujui!',
    'buku_berhasil_dikembalikan' => 'Buku berhasil dikembalikan!',
    'deposit_tidak_dikembalikan_rusak' => 'Deposit tidak dikembalikan (buku rusak/hilang).',
    'permintaan_peminjaman_ditolak' => 'Permintaan peminjaman ditolak!',
    'denda_berhasil_ditandai_lunas' => 'Denda berhasil ditandai lunas!',
    'peminjaman_diperpanjang' => 'Peminjaman diperpanjang 3 hari!',
    'deposit_berhasil_dikonfirmasi' => 'Deposit berhasil dikonfirmasi! Peminjaman aktif.',

    // Flash error
    'sudah_punya_booking_aktif' => 'Anda sudah memiliki booking aktif untuk buku ini. Silakan lakukan peminjaman.',
    'sudah_memesan_buku_ini' => 'Anda sudah memesan buku ini.',
    'booking_belum_selesai' => 'Terdapat booking yang belum selesai. Silakan hubungi admin.',
    'hanya_booking_aktif_dibatalkan' => 'Hanya booking aktif yang dapat dibatalkan.',
    'pengajuan_tidak_ditemukan' => 'Pengajuan tidak ditemukan.',
    'booking_tidak_dapat_dibatalkan' => 'Booking tidak dapat dibatalkan.',
    'buku_sudah_dikembalikan' => 'Buku sudah dikembalikan.',
    'permintaan_sudah_diproses' => 'Permintaan sudah diproses.',
    'tidak_ada_denda' => 'Tidak ada denda yang perlu dilunasi.',
    'peminjaman_sudah_dikembalikan' => 'Peminjaman sudah dikembalikan.',
    'tidak_dapat_perpanjang' => 'Tidak dapat memperpanjang peminjaman. Cek ketentuan perpanjangan.',
    'tidak_perlu_deposit' => 'Peminjaman ini tidak memerlukan deposit.',
    'deposit_sudah_dibayarkan' => 'Deposit sudah dibayarkan.',
    'kode_deposit_salah' => 'Kode verifikasi deposit salah. Silakan periksa kembali.',

    // Flash warning
    'peminjaman_disetujui_deposit' => 'Peminjaman disetujui! User harus membayar deposit dengan kode: :code',

    // JSON notification title+message
    'booking_aktif_title' => 'Booking Aktif!',
    'booking_aktif_message' => 'Buku ":title" tersedia! Anda memiliki 1 jam untuk mengajukan peminjaman.',
    'berhasil_masuk_antrian_title' => 'Berhasil Masuk Antrian',
    'berhasil_masuk_antrian_message' => 'Anda masuk dalam antrian booking untuk buku ":title". Anda akan di-notify ketika giliran tiba.',
    'booking_tersedia_title' => 'Booking Aktif!',
    'booking_tersedia_message' => 'Buku tersedia! Anda memiliki 1 jam untuk mengajukan peminjaman.',
    'deposit_diperlukan_title' => 'Deposit Diperlukan',
    'deposit_diperlukan_message' => 'Peminjaman buku ":title" memerlukan deposit Rp :amount. Kode verifikasi: :code - Sampaikan kode ini ke admin setelah melakukan pembayaran.',
    'peminjaman_disetujui_title' => 'Peminjaman Disetujui',
    'peminjaman_disetujui_message' => 'Peminjaman buku ":title" telah disetujui. Harap dikembalikan sebelum :date.',
    'deposit_tidak_dikembalikan_title' => 'Deposit Tidak Dikembalikan',
    'deposit_tidak_dikembalikan_message' => 'Buku ":title" dikembalikan dalam kondisi rusak/hilang. Deposit Rp :amount tidak dikembalikan.',
    'deposit_dikembalikan_title' => 'Deposit Dikembalikan',
    'deposit_dikembalikan_message' => 'Buku ":title" dikembalikan dalam kondisi baik. Deposit Rp :amount telah dikembalikan.',
    'denda_keterlambatan_title' => 'Denda Keterlambatan',
    'denda_keterlambatan_message' => 'Buku ":title" telah dikembalikan dengan denda Rp :amount.',
    'peminjaman_ditolak_title' => 'Peminjaman Ditolak',
    'peminjaman_ditolak_message' => 'Maaf, permintaan peminjaman buku ":title" telah ditolak.',
    'deposit_dikonfirmasi_title' => 'Deposit Dikonfirmasi',
    'deposit_dikonfirmasi_message' => 'Deposit Rp :amount untuk buku ":title" telah dikonfirmasi. Peminjaman aktif.',

    // JSON simple message
    'bookmark_diperbarui' => 'Bookmark diperbarui',
    'total_halaman_tidak_ditemukan' => 'Total halaman buku tidak ditemukan, tidak bisa memperbarui progres.',
];
