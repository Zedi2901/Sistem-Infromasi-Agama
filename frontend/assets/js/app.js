// frontend/assets/js/app.js
$(function () {
    if ($('#dataTable').length) {
        $('#dataTable').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampil _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_",
                paginate: { previous: "‹", next: "›" },
                emptyTable: "Tidak ada data"
            }
        });
    }
    $('#sidebarToggle').on('click', function(){ $('.sidebar').toggleClass('show'); });

    // Format Rupiah input
    $('.input-rupiah').on('input', function(){
        let v = this.value.replace(/[^0-9]/g,'');
        this.value = v ? new Intl.NumberFormat('id-ID').format(v) : '';
    });

    // Konfirmasi hapus
    $(document).on('click', '.btn-hapus', function(e){
        if (!confirm('Yakin ingin menghapus data ini?')) e.preventDefault();
    });
});
