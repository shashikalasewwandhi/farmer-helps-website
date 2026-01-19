function filterCards() {
  const input = document.getElementById('searchInput').value.toLowerCase();
  const cards = document.getElementById('cropGrid').children;
  let found = false;

  for (let card of cards) {
    const title = card.querySelector("h3").textContent.toLowerCase();
    const match = title.includes(input);
    card.style.display = match ? "block" : "none";
    if (match) found = true;
  }

  document.getElementById('noResultMessage').style.display = found ? "none" : "block";
}
