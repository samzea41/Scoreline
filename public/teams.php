<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Teams | Scoreline</title>
    <meta
      name="description"
      content="The 10 teams in the 2026 NECVL D3 East volleyball conference."
    />
    <meta name="color-scheme" content="light dark" />
    <link
      rel="preload"
      href="assets/fonts/inter-400-700.woff2"
      as="font"
      type="font/woff2"
      crossorigin
    />
    <link
      rel="preload"
      href="assets/fonts/rokkitt-800.woff2"
      as="font"
      type="font/woff2"
      crossorigin
    />
    <link
      rel="preload"
      href="assets/fonts/scoreline-logo.woff2"
      as="font"
      type="font/woff2"
      crossorigin
    />
    <link rel="stylesheet" href="assets/css/styles.css" />
  </head>
  <body>
    <a class="skip-link" href="#main">Skip to main content</a>

    <header class="site-header">
      <a class="logo" href="index.php">Scoreline</a>
      <nav aria-label="Main">
        <ul>
          <li><a href="index.php">Live Scores</a></li>
          <li><a href="schedule.php">Schedule</a></li>
          <li><a href="standings.php">Standings</a></li>
          <li><a href="teams.php" aria-current="page">Teams</a></li>
        </ul>
      </nav>
    </header>

    <main id="main">
      <h1>Teams</h1>

      <ul class="team-grid">
        <!-- Top 5: Regional qualifiers (synced with standings.php row IDs) -->
        <li class="team-card" data-status="qualified">
          <span class="team-badge" aria-hidden="true">USM</span>
          <h2>University of Southern Maine</h2>
          <p>9 wins, 0 losses</p>
          <span class="status-badge">Regionals</span>
          <a href="standings.php#usm"
            >See University of Southern Maine in the standings</a
          >
        </li>

        <li class="team-card" data-status="qualified">
          <span class="team-badge" aria-hidden="true">SNHU</span>
          <h2>Southern New Hampshire University</h2>
          <p>8 wins, 1 loss</p>
          <span class="status-badge">Regionals</span>
          <a href="standings.php#snhu"
            >See Southern New Hampshire University in the standings</a
          >
        </li>

        <li class="team-card" data-status="qualified">
          <span class="team-badge" aria-hidden="true">COL</span>
          <h2>Colby College</h2>
          <p>7 wins, 2 losses</p>
          <span class="status-badge">Regionals</span>
          <a href="standings.php#colby">See Colby College in the standings</a>
        </li>

        <li class="team-card" data-status="qualified">
          <span class="team-badge" aria-hidden="true">BSU</span>
          <h2>Bridgewater State University</h2>
          <p>6 wins, 3 losses</p>
          <span class="status-badge">Regionals</span>
          <a href="standings.php#bridgewater"
            >See Bridgewater State University in the standings</a
          >
        </li>

        <li class="team-card" data-status="qualified">
          <span class="team-badge" aria-hidden="true">UNE</span>
          <h2>University of New England</h2>
          <p>5 wins, 4 losses</p>
          <span class="status-badge">Regionals</span>
          <a href="standings.php#une"
            >See University of New England in the standings</a
          >
        </li>

        <!-- Teams 6–10 -->
        <li class="team-card">
          <span class="team-badge" aria-hidden="true">BAT</span>
          <h2>Bates College</h2>
          <p>4 wins, 5 losses</p>
          <a href="standings.php#bates">See Bates College in the standings</a>
        </li>

        <li class="team-card">
          <span class="team-badge" aria-hidden="true">UMB</span>
          <h2>University of Maine - B</h2>
          <p>3 wins, 6 losses</p>
          <a href="standings.php#umaine-b"
            >See University of Maine - B in the standings</a
          >
        </li>

        <li class="team-card">
          <span class="team-badge" aria-hidden="true">UMD</span>
          <h2>UMass Dartmouth</h2>
          <p>2 wins, 7 losses</p>
          <a href="standings.php#umass-dartmouth"
            >See UMass Dartmouth in the standings</a
          >
        </li>

        <li class="team-card">
          <span class="team-badge" aria-hidden="true">CHA</span>
          <h2>Champlain College</h2>
          <p>1 win, 8 losses</p>
          <a href="standings.php#champlain"
            >See Champlain College in the standings</a
          >
        </li>

        <li class="team-card">
          <span class="team-badge" aria-hidden="true">BOW</span>
          <h2>Bowdoin College - B</h2>
          <p>0 wins, 9 losses</p>
          <a href="standings.php#bowdoin-b"
            >See Bowdoin College - B in the standings</a
          >
        </li>
      </ul>
    </main>

    <footer class="site-footer">
      <p>Unofficial student project. Data: 2026 NECVL D3 East results sheet.</p>
      <p>
        <a href="https://github.com/samzea41/Scoreline"
          >Source code on GitHub</a
        >
      </p>
    </footer>
  </body>
</html>
