/**
 * Arena Maroon - interaksi panel admin
 * Membutuhkan jQuery (dimuat di layout admin).
 */
$(function () {
    'use strict';

    var $body = $('body');

    /* ---------- Sidebar (mobile) ---------- */
    $('#sidebarToggle, #sidebarBackdrop').on('click', function () {
        $body.toggleClass('sidebar-open');
    });

    /* ---------- Notifikasi hilang otomatis ---------- */
    $('[data-autohide]').each(function () {
        var $alert = $(this);

        setTimeout(function () {
            $alert.fadeOut(400, function () {
                $alert.remove();
            });
        }, 4500);
    });

    /* ---------- DataTables ---------- */
    var $tabel = $('#tabelLapangan');

    if ($tabel.length && $.fn.DataTable) {
        $tabel.DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: [1, 7] },
                { searchable: false, targets: [1, 7] }
            ],
            language: {
                search: 'Cari:',
                searchPlaceholder: 'Ketik untuk mencari...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(disaring dari _MAX_ data)',
                zeroRecords: 'Data yang dicari tidak ditemukan',
                emptyTable: 'Belum ada data lapangan',
                paginate: {
                    first: '«',
                    previous: '‹',
                    next: '›',
                    last: '»'
                }
            }
        });
    }

    /* ---------- Modal konfirmasi hapus ---------- */
    var modalEl = document.getElementById('modalHapus');

    if (modalEl) {
        var modalHapus = new bootstrap.Modal(modalEl);

        // delegasi event agar tombol pada halaman DataTables berikutnya tetap berfungsi
        $(document).on('click', '[data-hapus]', function () {
            $('#formHapus').attr('action', $(this).data('url'));
            $('#namaHapus').text($(this).data('nama'));
            modalHapus.show();
        });
    }

    /* ---------- Pratinjau gambar pada form ---------- */
    $('#gambar').on('change', function () {
        var file = this.files && this.files[0];

        if (!file) return;

        var reader = new FileReader();

        reader.onload = function (e) {
            $('#previewGambar').attr('src', e.target.result).removeClass('d-none');
            $('#previewKosong').addClass('d-none');
        };

        reader.readAsDataURL(file);
    });
});
