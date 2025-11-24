document.addEventListener("DOMContentLoaded", () => {
  const homeCard = document.getElementById("home-card");
  if (!homeCard) return;

  const pills = homeCard.querySelectorAll(".content-pill[data-tab-target]");

  // Map logical tab names to actual page URLs
  const routes = {
    abc: "abc.php",
    numbers: "numbers.php",
    shapes: "shapes.php",
    game: "game.php",
  };

  pills.forEach((pill) => {
    pill.addEventListener("click", () => {
      const target = pill.getAttribute("data-tab-target");
      const url = routes[target];

      if (url) {
        // Navigate to the corresponding activity page
        window.location.href = url;
      }
    });
  });
});
