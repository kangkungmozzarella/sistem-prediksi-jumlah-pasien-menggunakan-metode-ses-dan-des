<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
   <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
       <div class="mb-2 mb-md-0">
           ©
           <script>
               document.write(new Date().getFullYear()); 
           </script>
           PREDIKSI PASIEN
       </div>
   </div>
</footer>

<!-- Core JS -->
<script src="../../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../../assets/vendor/libs/popper/popper.js"></script>
<script src="../../assets/vendor/js/bootstrap.js"></script>
<script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../../assets/vendor/js/menu.js"></script>

<!-- Vendors JS -->
<script src="../../assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="../../assets/js/main.js"></script>

<!-- Page JS -->
<script src="../../assets/js/dashboards-analytics.js"></script>

<script>
$(document).ready(function() {
    $('#penelitianTable').DataTable();
});
</script>

<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>

<!-- Initialize Mermaid -->
<script src="https://cdn.jsdelivr.net/npm/mermaid/dist/mermaid.min.js"></script>
<script>
$(document).ready(function() {
   $('#dataTable').DataTable({
       "pageLength": 10,
       "processing": true,
       "language": {
           "processing": "Memproses...",
           "lengthMenu": "Tampilkan _MENU_ data per halaman",
           "zeroRecords": "Data tidak ditemukan",
           "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
           "infoEmpty": "Tidak ada data yang tersedia",
           "infoFiltered": "(difilter dari _MAX_ total data)",
           "search": "Cari:",
           "paginate": {
               "first": "Pertama",
               "last": "Terakhir",
               "next": "Selanjutnya",
               "previous": "Sebelumnya"
           }
       },
       "columnDefs": [{
           "targets": [0], // kolom nomor urut
           "orderable": false
       }],
       "order": [] // tidak ada pengurutan default
   });

   // Alert auto close
   $(".alert").delay(5000).fadeOut(500);
});
</script>

<!-- JavaScript for form interactions -->
<script>
document.getElementById('use_tuning').addEventListener('change', function() {
    const tuningOptions = document.getElementById('tuning_options');
    tuningOptions.style.display = this.checked ? 'block' : 'none';
});
</script>

</script>

<!-- DataTables JS -->
<script>
$(document).ready(function() {
   $('#trainingTable').DataTable({
       pageLength: 10,
       lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]]
   });
   
   $('#testingTable').DataTable({
       pageLength: 10,
       lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]]
   });
});
</script>

<script>
mermaid.initialize({ startOnLoad: true });
</script>

</body>
</html>