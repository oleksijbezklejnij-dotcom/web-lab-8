"use strict";
$("#refresh").on("click", function () {
  const sort = $("#sort").val();
  const source = $("#source").val();
  const button = $(this).prop("disabled", true);
  const tbody = $("tbody").empty();
  $("#status").text("Завантаження…");
  $.getJSON("people.php", { sort, source }).done(data => {
    const rows = data.rows.map(row => ({
      name: row.name ?? row.Name ?? row.full_name ?? "—",
      affiliation: row.affiliation ?? row.Affiliation ?? row.group ?? "—"
    }));
    rows.sort((a, b) => String(a[sort]).localeCompare(String(b[sort]), "uk") ||
      String(a.name).localeCompare(String(b.name), "uk"));
    for (const row of rows) {
      const tr = $("<tr>").appendTo(tbody);
      $("<td>").text(row.name).appendTo(tr);
      $("<td>").text(row.affiliation).appendTo(tr);
    }
    $("#status").text(data.source + " · Записів: " + rows.length);
  }).fail(xhr => {
    $("#status").text(xhr.responseJSON?.message ?? "Помилка запиту.");
  }).always(() => button.prop("disabled", false));
});
