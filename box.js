document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".box");
    cards.forEach(card => {
      const header = card.querySelector(".box-header");
      header.addEventListener("click", () => {
        card.classList.toggle("active");
      });
    });
});
