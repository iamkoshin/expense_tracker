// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTable').DataTable();
});

$("#btnNew").click(function () {
  $("#userModal").modal("show");
});
