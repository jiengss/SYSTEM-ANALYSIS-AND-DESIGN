function initNumbersPage() {
  const buttons = document.querySelectorAll(".number-box");
  if (!buttons.length) return;

  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const num = btn.getAttribute("data-number");

      // Remove highlight from all
      buttons.forEach(b => b.classList.remove("active-number"));

      // Highlight clicked one
      btn.classList.add("active-number");

      // Speak slowly: "Number 5"
      window.speechSynthesis.cancel();
      const speech = new SpeechSynthesisUtterance(`Number ${num}`);
      speech.lang  = "en-US";
      speech.rate  = 0.6;   // slow for kids
      speech.pitch = 1.0;
      window.speechSynthesis.speak(speech);
    });
  });
}

// If this is a normal full page:
document.addEventListener("DOMContentLoaded", initNumbersPage);
