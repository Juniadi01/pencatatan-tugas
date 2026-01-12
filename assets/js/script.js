document.querySelectorAll("form").forEach((form) => {
  if (form.action.includes("delete")) {
    form.addEventListener("submit", (e) => {
      if (!confirm("Hapus tugas ini?")) e.preventDefault();
    });
  }
});

document.querySelectorAll("form").forEach((form) => {
  if (form.action.includes("toggle")) {
    form.addEventListener("submit", (e) => {
      e.target.querySelector("button").innerText = "⏳";
    });
  }
});
