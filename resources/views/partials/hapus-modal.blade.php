<!-- Konfirmasi hapus (dipakai halaman Kelola Materi dan Kelola Latihan Soal) -->
<div class="modal-overlay" id="hapusModal">
    <div class="modal-box">
        <h3>Hapus "<span id="hapusNama"></span>"?</h3>
        <p id="hapusInfo"></p>
        <form method="POST" id="hapusForm">
            @csrf
            <div class="modal-actions">
                <button type="button" class="modal-btn-cancel" onclick="tutupHapus()">Batal</button>
                <button type="submit" class="modal-btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    function konfirmasiHapus(btn) {
        document.getElementById('hapusForm').action = btn.dataset.url;
        document.getElementById('hapusNama').textContent = btn.dataset.nama;
        document.getElementById('hapusInfo').textContent = btn.dataset.info || '';
        document.getElementById('hapusModal').classList.add('open');
    }

    function tutupHapus() {
        document.getElementById('hapusModal').classList.remove('open');
    }
</script>