// heart.js
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".heart").forEach(function (heartEl) {
    heartEl.addEventListener("click", function () {
      const recipeId = this.dataset.recipeId;
      const icon = this.querySelector("i");

      fetch("toggle_favorite.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "recipe_id=" + recipeId
      })
        .then(response => response.text())
        .then(data => {
          console.log(data);
          icon.classList.toggle("fa-regular");
          icon.classList.toggle("fa-solid");
        })
        .catch(error => {
          console.error("Error:", error);
        });
    });
  });
});
