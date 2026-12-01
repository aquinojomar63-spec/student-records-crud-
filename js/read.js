async function renderTable() {
  const searchInput = document.querySelector('input[placeholder^="Search"]');
  const search = searchInput.value.trim();
  const result = await apiRequest("read.php?search=" + encodeURIComponent(search));

  if (!result.success) {
    alert(result.message);
    return;
  }

  const table = document.querySelector("table");
  const body = table.tBodies[0] || table.createTBody();
  body.querySelectorAll("tr:not(:has(th))").forEach(row => row.remove());

  result.data.forEach(student => {
    const row = body.insertRow();
    [student.name, student.course, student.year_level, ""].forEach(value => {
      row.insertCell().textContent = value;
    });
  });
}

document.addEventListener("DOMContentLoaded", () => {
  document.querySelector('input[placeholder^="Search"]')
    .addEventListener("input", renderTable);
  renderTable();
});