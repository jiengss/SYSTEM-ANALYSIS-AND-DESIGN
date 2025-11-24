document.addEventListener("DOMContentLoaded", () => {
  const tabs = document.querySelectorAll(".tab");
  const tabContent = document.getElementById("tab-content");

  // Map tab name -> PHP file
  const tabFiles = {
    home: "home.php",
    abc: "abc.php",
    numbers: "numbers.php",
    shapes: "shapes.php",
    game: "game.php",
  };

  function setActiveTab(clickedTab) {
    tabs.forEach((t) => t.classList.remove("active"));
    clickedTab.classList.add("active");
  }

  function initGame() {
    const card = document.getElementById("game-card");
    if (!card) return;

    let target = parseInt(card.getAttribute("data-target"), 10) || 1;
    const resultEl = document.getElementById("game-result");
    const restartBtn = document.getElementById("game-restart");
    const choices = document.querySelectorAll(".game-choice");

    function attachChoiceHandlers() {
      choices.forEach((btn) => {
        btn.addEventListener("click", () => {
          const value = parseInt(btn.getAttribute("data-value"), 10);
          if (value === target) {
            resultEl.textContent = "Yay! 🎉 You found the right number!";
          } else {
            resultEl.textContent = "Almost! Try another number 😊";
          }
        });
      });
    }

    attachChoiceHandlers();

    if (restartBtn) {
      restartBtn.addEventListener("click", () => {
        // new random target client-side
        target = Math.floor(Math.random() * 5) + 1;
        const question = document.getElementById("game-question");
        if (question) {
          question.innerHTML = `Can you find the number <strong>${target}</strong>?`;
        }
        resultEl.textContent = "";
      });
    }
  }

  function loadTab(tabName, file) {
    fetch(file, { cache: "no-store" })
      .then((res) => res.text())
      .then((html) => {
        tabContent.innerHTML = html;
        if (tabName === "game") {
          initGame();
        }
      })
      .catch((err) => {
        console.error(err);
        tabContent.innerHTML = `
          <div class="content-card">
            <h2>Error</h2>
            <p class="content-text">Sorry, there was a problem loading this activity.</p>
          </div>
        `;
      });
  }

  tabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      const tabName = tab.getAttribute("data-tab");
      setActiveTab(tab);

      const file = tabFiles[tabName];
      if (file) {
        loadTab(tabName, file);
      }
    });
  });

  // Handle clicks on the home page content pills (event delegation)
  // These buttons live inside the fetched `home.php` markup and
  // instruct the app to load a specific activity (abc, numbers, shapes, game).
  document.addEventListener("click", (e) => {
    const pill = e.target.closest('.content-pill');
    if (!pill) return;
    const target = pill.getAttribute('data-tab-target');
    if (!target) return;
    const file = tabFiles[target];
    if (!file) return;

    // If there's a matching top tab, make it active visually
    const matchingTopTab = document.querySelector(`.tab[data-tab="${target}"]`);
    if (matchingTopTab) setActiveTab(matchingTopTab);

    loadTab(target, file);
  });

  // Initial load: show Home content
  const homeTab = document.querySelector('.tab[data-tab="home"]');
  if (homeTab) {
    setActiveTab(homeTab);
  }
  loadTab("home", tabFiles.home);
});
