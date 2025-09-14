<script>
    // Auto close alert setelah 5 detik
    document.addEventListener("DOMContentLoaded", function(){
        setTimeout(() => {
            let alertNode = document.querySelectorAll('.alert');
            alertNode.forEach((el) => {
                let bsAlert = new bootstrap.Alert(el);
                bsAlert.close();
            });
        }, 5000); // 5000 ms = 5 detik
    });
</script>

<!-- Bootstrap core JavaScript-->
<script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Core plugin JavaScript-->
<script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<!-- Custom scripts for all pages-->
<script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>

<!-- Page level plugins -->
<script src="{{ asset('sb-admin-2/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

<!-- Page level custom scripts -->
<script src="{{ asset('sb-admin-2/js/demo/datatables-demo.js') }}"></script>

{{-- <script src="{{ asset('sb-admin-2/vendor/chart.js/Chart.min.js') }}"></script> --}}
<!-- Page level custom scripts -->
{{-- <script src="{{ asset('/sb-admin-2/js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('/sb-admin-2/js/demo/chart-pie-demo.js') }}"></script> --}}

<script>
    document.addEventListener('DOMContentLoaded', async function ()  {
        await new Promise(resolve => setTimeout(resolve, 250));

        tablefilter = document.getElementById('dataTable_filter')
        if (tablefilter) {
            tablefilter.classList.add('row', 'justify-content-end', 'pr-3')
        }

        tablePaginate = document.getElementById('dataTable_paginate')
        if (tablePaginate) {
            tablePaginate.classList.add('row', 'justify-content-end', 'pr-3')
        }
    })

    function showImage(url) {
        var image = document.getElementById('showImage');
        image.src = url
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin hapus data?',
            text: "Data yang sudah dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('del-' + id).submit();
            }
        })
    }

    function confirmEdit(e, id) {
        form = document.getElementById(id)
        e.preventDefault(); // cegah submit langsung

        Swal.fire({
            title: 'Konfirmasi Edit',
            text: 'Apakah kamu yakin ingin mengubah datanya?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Ubah!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    function logout(e, id) {
        form = document.getElementById(id)
        e.preventDefault(); // cegah submit langsung

        Swal.fire({
            title: 'Logout?',
            text: 'Apakah kamu yakin ingin logout?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Logout!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
