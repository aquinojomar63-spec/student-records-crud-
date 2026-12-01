const studentForm = () => document.querySelector("form");
const field = (text) => studentForm().querySelector(`input[placeholder^="${text}"]`);

function resetForm() {
  studentForm().reset();
  const idInput = document.querySelector("#student-id");
  if (idInput) idInput.value = "";
}

async function addStudent(student) {
  const result = await apiRequest("create.php", "POST", student);

  if (!result.success) {
    alert(result.message);
    return;
  }

  resetForm();
  if (typeof renderTable === "function") await renderTable();
}

document.addEventListener("DOMContentLoaded", () => {
  studentForm().addEventListener("submit", async (event) => {
    event.preventDefault();

    const data = {
      name: field("Full").value.trim(),
      course: field("Course").value.trim(),
      year_level: Number(field("Year").value),
    };

    if (!data.name || !data.course || !Number.isInteger(data.year_level) ||
        data.year_level < 1 || data.year_level > 5) {
      alert("Name and course are required, and year level must be 1-5.");
      return;
    }

    const id = document.querySelector("#student-id")?.value;

    try {
      if (id) {
        await updateStudent(id, data);
      } else {
        await addStudent(data);
      }
    } catch (error) {
      console.error(error);
      alert("Something went wrong. Check the Console.");
    }
  });
});