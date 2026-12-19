function formatRupiah(angka) {
    return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function hitungTagihan() {
    const hariEl = document.getElementById('waktu_pelaksanaan');
    const pesertaEl = document.getElementById('jumlah_peserta');
    if (!hariEl || !pesertaEl) return;

    const hari = parseInt(hariEl.value) || 0;
    const peserta = parseInt(pesertaEl.value) || 0;

    let hargaPaket = 0;
    if (document.getElementById('penginapan').checked) hargaPaket += 1000000;
    if (document.getElementById('transportasi').checked) hargaPaket += 1200000;
    if (document.getElementById('makanan').checked) hargaPaket += 500000;

    const totalTagihan = hari * peserta * hargaPaket;

    document.getElementById('harga_paket_display').value = formatRupiah(hargaPaket);
    document.getElementById('jumlah_tagihan_display').value = formatRupiah(totalTagihan);
}

function validasiForm() {
    const nama = document.getElementById('nama_pemesan').value.trim();
    const hp = document.getElementById('no_hp').value.trim();
    const tgl = document.getElementById('tanggal_pesan').value.trim();
    const hari = document.getElementById('waktu_pelaksanaan').value;
    const peserta = document.getElementById('jumlah_peserta').value;

    if (!nama || !hp || !tgl || hari < 1 || peserta < 1) {
        alert("Data form pemesanan harus terisi semua!");
        return false;
    }

    const layananDipilih =
        document.getElementById('penginapan').checked ||
        document.getElementById('transportasi').checked ||
        document.getElementById('makanan').checked;

    if (!layananDipilih) {
        alert("Pilih minimal 1 pelayanan paket perjalanan!");
        return false;
    }

    hitungTagihan();
    return true;
}