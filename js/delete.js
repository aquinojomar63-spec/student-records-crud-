
// Member 5: Delete feature

async function deleteStudent(id) {

    // Ask for confirmation
    const confirmation = confirm("Delete this student?");

    if (!confirmation) {
        return;
    }

    try {
        const result = await apiRequest(
            "delete.php",
            "DELETE",
            { id: id }
        );

        if (result.success) {
            alert("Student deleted successfully!");
            renderTable();
        } else {
            alert(result.message);
        }

    } catch (error) {
        console.error("Delete error:", error);
        alert("Something went wrong while deleting.");
    }
}
