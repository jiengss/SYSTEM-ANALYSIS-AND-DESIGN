function initAbcPage() {
  const letterButtons = document.querySelectorAll(".abc-box");
  const displayIcon   = document.getElementById("abc-display-icon");
  const displayText   = document.getElementById("abc-display-text");

  if (!letterButtons.length || !displayIcon || !displayText) return;

  const sampleWords = {
    A: "Apple 🍎",
    B: "Bee 🐝",
    C: "Cat 🐱",
    D: "Dog 🐶",
    E: "Elephant 🐘",
    F: "Fish 🐟",
    G: "Grapes 🍇",
    H: "Hat 🎩",
    I: "Ice Cream 🍦",
    J: "Juice 🧃",
    K: "Kite 🪁",
    L: "Lion 🦁",
    M: "Monkey 🐵",
    N: "Nest 🪺",
    O: "Orange 🍊",
    P: "Pencil ✏️",
    Q: "Queen 👑",
    R: "Rabbit 🐰",
    S: "Sun ☀️",
    T: "Tiger 🐯",
    U: "Umbrella ☂️",
    V: "Violin 🎻",
    W: "Whale 🐳",
    X: "Xylophone 🎶",
    Y: "Yarn 🧶",
    Z: "Zebra 🦓"
  };

  letterButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const letter = btn.dataset.letter;
      const icon   = btn.dataset.icon;
      const word   = sampleWords[letter] || "";

      // 1) Update big icon + text
      displayIcon.textContent = icon;
      displayText.textContent = `${letter} is for ${word}`;

      // 2) Highlight selected button
      letterButtons.forEach(b => b.classList.remove("active-letter"));
      btn.classList.add("active-letter");

      // 3) Speak slowly: "A is for Apple"
      const cleanWord = word.replace(/[^a-zA-Z ]/g, ""); // remove emojis for speech
      const speech = new SpeechSynthesisUtterance(`${letter} is for ${cleanWord}`);
      speech.lang  = "en-US";
      speech.rate  = 0.6;  // slow for kids
      speech.pitch = 1.0;

      window.speechSynthesis.cancel();
      window.speechSynthesis.speak(speech);
    });
  });
}

// If this file is used on a full page:
document.addEventListener("DOMContentLoaded", initAbcPage);
