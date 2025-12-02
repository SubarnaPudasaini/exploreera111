// Modal and AJAX for editing users and deleting users

// Elements
const editModal = document.getElementById("editModal");
const closeModalBtn = document.getElementById("closeModal");
const cancelEditBtn = document.getElementById("cancelEdit");
const editForm = document.getElementById("editForm");

// ----- EDIT USER -----
document.querySelectorAll(".btn-edit").forEach((btn) => {
  btn.addEventListener("click", function () {
    const tr = btn.closest("tr");
    const id = tr.dataset.id;
    const name = tr.querySelector(".u-name").innerText.trim();
    const email = tr.querySelector(".u-email").innerText.trim();

    document.getElementById("edit-id").value = id;
    document.getElementById("edit-name").value = name;
    document.getElementById("edit-email").value = email;

    editModal.setAttribute("aria-hidden", "false");
  });
});

// Close modal
function closeModal() {
  editModal.setAttribute("aria-hidden", "true");
}
closeModalBtn.addEventListener("click", closeModal);
cancelEditBtn.addEventListener("click", closeModal);

// Submit edit form via AJAX
editForm.addEventListener("submit", function (e) {
  e.preventDefault();

  const formData = new FormData(editForm);

  fetch("edit_user.php", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      if (data.success) {
        const id = formData.get("id");
        const row = document.querySelector(`tr[data-id='${id}']`);
        row.querySelector(".u-name").innerText = formData.get("name");
        row.querySelector(".u-email").innerText = formData.get("email");

        // Animate row
        row.animate([{ background: "#baf2c7" }, { background: "" }], {
          duration: 900,
        });

        alert("User updated successfully!");
        closeModal();
      } else {
        alert("Update failed: " + data.msg);
      }
    })
    .catch((err) => {
      console.error(err);
      alert("Request failed. Check console.");
    });
});

// ----- DELETE USER -----
document.querySelectorAll(".btn-delete").forEach((btn) => {
  btn.addEventListener("click", function () {
    const id = btn.dataset.id;
    if (!confirm("Are you sure you want to delete this user?")) return;

    const fd = new FormData();
    fd.append("id", id);

    fetch("delete_user.php", { method: "POST", body: fd })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          const row = document.querySelector(`tr[data-id='${id}']`);
          if (row) {
            // Animate removal
            row.animate(
              [
                { opacity: 1, transform: "translateX(0)" },
                { opacity: 0, transform: "translateX(40px)" },
              ],
              { duration: 400 }
            ).onfinish = () => row.remove();

            // Re-rank remaining rows
            Array.from(
              document.querySelectorAll("#usersTable tbody tr")
            ).forEach((r, i) => {
              const rankCell = r.querySelector(".rank");
              if (rankCell) rankCell.innerText = i + 1;
            });
          }
        } else {
          alert("Delete failed: " + (data.msg || "Unknown error"));
        }
      })
      .catch((err) => {
        console.error(err);
        alert("Delete request failed. Check console.");
      });
  });
});
