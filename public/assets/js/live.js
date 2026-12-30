const list = document.querySelector("#live-matches");
const warning = document.querySelector("#update-failed");

async function updateScores() {
  try {
    const response = await fetch("/api/scores.php");
    if (!response.ok) throw new Error(`Status ${response.status}`);
    const data = await response.json();

    // A match started or ended.
    if (data.ids !== list.dataset.ids) {
      location.reload();
      return;
    }

    for (const [name, points] of Object.entries(data.scores)) {
      const cell = document.querySelector(`[data-score="${name}"]`);
      // New set, the table has no column for it yet.
      if (!cell) {
        location.reload();
        return;
      }
      cell.textContent = points;
    }
    warning.hidden = true;
  } catch (error) {
    console.error(error);
    warning.hidden = false;
  }
}

setInterval(updateScores, 15000);
