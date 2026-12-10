import $ from 'jquery';
import DataTable from 'datatables.net-dt';
import 'datatables.net-dt/css/dataTables.dataTables.min.css';

// Pasang DataTables secara resmi ke instance jQuery ini
DataTable.use($);

// Ekspos ke global window agar bisa dipanggil di Blade
window.$ = window.jQuery = $;
window.DataTable = DataTable;
