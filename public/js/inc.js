function showWelcomeMessage(message) {
  alert(message);
}

function initHomePage() {
  console.log("Home page loaded.");
  const numberElement = document.getElementById("lucky-number");

  if (numberElement) {
    const numberValue = parseInt(numberElement.textContent.match(/\d+/)[0], 10);
    if (numberValue >= 50) {
      numberElement.style.color = "blue";
      numberElement.style.fontWeight = "bold";
    }
  }
}