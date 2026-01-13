// Custom JavaScript untuk aplikasi Sewa Motor

// Format input harga dengan separator ribuan
function formatRupiah(angka) {
    if (!angka) return '';
    var number_string = angka.toString().replace(/[^,\d]/g, '');
    var split = number_string.split(',');
    var sisa = split[0].length % 3;
    var rupiah = split[0].substr(0, sisa);
    var ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
    if (ribuan) {
        var separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    
    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return 'Rp ' + rupiah;
}

// Auto format harga saat input
document.addEventListener('DOMContentLoaded', function() {
    const hargaInput = document.getElementById('harga_sewa');
    if (hargaInput) {
        hargaInput.addEventListener('keyup', function(e) {
            this.value = formatRupiah(this.value);
        });
    }
    
    // Confirm sebelum hapus
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
});