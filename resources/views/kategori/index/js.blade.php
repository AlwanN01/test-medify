<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    var start_date = '';
    var end_date = '';
    var data_per_fetch = 500;
    var data_fetched = 0;
    var allKategoris = [];
    $(document).ready(function () {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
        });
        getData()
    });

    // $('.btn-get-data').click(function () {
    //     getData()
    // })

    function getData() {

        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val()
        var filter_nama = $('#filter-nama').val()
        var filter_kategori = $('#filter-kategori').val()
        var filter_harga_min = $('#filter-harga-min').val()
        var filter_harga_max = $('#filter-harga-max').val()
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("master-items/search")}}',
            dataType: 'json',
            tryCount: 0,
            retryLimit: 3,
            data: 'kode=' + filter_kode + '&nama=' + filter_nama + '&kategori=' + filter_kategori + '&hargamin=' + filter_harga_min + '&hargamax=' + filter_harga_max,
            success: function (results) {
                var data = results.data

                $.each(data, function (index, item) {
                    array_temp = [];
                    var harga_jual = item.harga_beli + item.harga_beli * item.laba / 100;
                    harga_jual = Math.round(harga_jual)
                    var kode = item.kode;
                    var id = item.id;

                    // Create picture thumbnail
                    var pictureHtml = '<span class="text-muted">No image</span>';
                    if (item.picture) {
                        var pictureUrl = '{{ asset("storage") }}/' + item.picture;
                        pictureHtml = '<img src="' + pictureUrl + '" alt="Picture" style="max-width: 50px; max-height: 50px; object-fit: cover;" class="img-thumbnail">';
                    }

                    // Create kategoris display
                    var kategorisHtml = '<span class="text-muted">-</span>';
                    if (item.kategoris_detail && item.kategoris_detail.length > 0) {
                        kategorisHtml = '';
                        item.kategoris_detail.forEach(function (kat, idx) {
                            if (idx > 0) kategorisHtml += ', ';
                            kategorisHtml += '<span class="badge bg-secondary">' + kat.kode + ' - ' + kat.nama + '</span>';
                        });
                    }

                    // Create action buttons with icons
                    var kategorisJson = item.kategoris ? JSON.stringify(item.kategoris) : '[]';
                    var html = `<div class="btn-group" role="group">`;
                    html += `<a href="{{url('master-items/view/')}}/` + kode + `" class="btn btn-sm btn-primary" title="View"><i class="bi bi-eye"></i></a>`;
                    html += `<button class="btn btn-sm btn-warning btn-update" data-id="` + id + `" data-kode="` + item.kode + `" data-nama="` + item.nama + `" data-harga-beli="` + item.harga_beli + `" data-laba="` + item.laba + `" data-supplier="` + item.supplier + `" data-jenis="` + item.jenis + `" data-picture="` + (item.picture || '') + `" data-kategoris='` + kategorisJson + `' title="Update"><i class="bi bi-pencil"></i></button>`;
                    html += `<button class="btn btn-sm btn-danger btn-delete" data-id="` + id + `" data-kode="` + item.kode + `" data-nama="` + item.nama + `" title="Delete"><i class="bi bi-trash"></i></button>`;
                    html += `</div>`;

                    // Push data in the correct column order: Picture, Kode, Nama, Jenis, Kategoris, Harga Beli, Harga Jual, Supplier, Actions
                    array_temp.push(pictureHtml);      // Picture
                    array_temp.push(item.kode);        // Kode
                    array_temp.push(item.nama);        // Nama
                    array_temp.push(item.jenis);       // Jenis
                    array_temp.push(kategorisHtml);    // Kategoris
                    array_temp.push(item.harga_beli);  // Harga Beli
                    array_temp.push(harga_jual);       // Harga Jual (calculated)
                    array_temp.push(item.supplier);    // Supplier
                    array_temp.push(html);             // Actions

                    dataTableObj.row.add(array_temp).draw(true);
                });
                $('#loading-filter').hide();
            },
            error: function (xhr, textStatus, errorThrown) {
                this.tryCount++;
                if (this.tryCount <= this.retryLimit) {
                    $.ajax(this);
                    return;
                }
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter').hide();

                return;
            }
        })
    }
</script>