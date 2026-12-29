<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Standings | Scoreline</title>
    <meta
      name="description"
      content="Final 2026 NECVL D3 East standings: matches, sets and points for all 10 teams."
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
          <li><a href="standings.php" aria-current="page">Standings</a></li>
          <li><a href="teams.php">Teams</a></li>
        </ul>
      </nav>
    </header>

    <main id="main">
      <h1>Standings</h1>
      <p>
        2026 season. Final, through
        <time datetime="2026-02-21">February 21, 2026</time>.
      </p>

      <!-- This wrapper is where you will handle small screens in CSS. -->
      <div
        class="table-wrapper"
        tabindex="0"
        role="region"
        aria-label="Standings table"
      >
        <table class="standings">
          <caption>
            NECVL D3 East, ranked by matches won
          </caption>
          <thead>
            <tr>
              <th scope="col">Rank</th>
              <th scope="col">Team</th>
              <th scope="col">Won</th>
              <th scope="col">Lost</th>
              <th scope="col">Sets won</th>
              <th scope="col">Sets lost</th>
              <th scope="col">Points for</th>
              <th scope="col">Points against</th>
              <th scope="col">Status</th>
            </tr>
          </thead>

          <!-- Top 5: Invited to Regionals -->
          <tbody class="qualified-group">
            <!-- Each id lets teams.php link straight to that row. -->
            <tr id="usm" data-status="qualified">
              <td>1</td>
              <th scope="row">University of Southern Maine</th>
              <td>9</td>
              <td>0</td>
              <td>18</td>
              <td>1</td>
              <td>469</td>
              <td>325</td>
              <td><span class="status-badge">Regionals</span></td>
            </tr>
            <tr id="snhu" data-status="qualified">
              <td>2</td>
              <th scope="row">Southern New Hampshire University</th>
              <td>8</td>
              <td>1</td>
              <td>16</td>
              <td>3</td>
              <td>453</td>
              <td>357</td>
              <td><span class="status-badge">Regionals</span></td>
            </tr>
            <tr id="colby" data-status="qualified">
              <td>3</td>
              <th scope="row">Colby College</th>
              <td>7</td>
              <td>2</td>
              <td>15</td>
              <td>6</td>
              <td>451</td>
              <td>349</td>
              <td><span class="status-badge">Regionals</span></td>
            </tr>
            <tr id="bridgewater" data-status="qualified">
              <td>4</td>
              <th scope="row">Bridgewater State University</th>
              <td>6</td>
              <td>3</td>
              <td>12</td>
              <td>9</td>
              <td>447</td>
              <td>393</td>
              <td><span class="status-badge">Regionals</span></td>
            </tr>
            <tr id="une" data-status="qualified">
              <td>5</td>
              <th scope="row">University of New England</th>
              <td>5</td>
              <td>4</td>
              <td>13</td>
              <td>9</td>
              <td>496</td>
              <td>422</td>
              <td><span class="status-badge">Regionals</span></td>
            </tr>
          </tbody>

          <!-- Teams 6–10: Outside Regional Cutoff -->
          <tbody class="non-qualified-group">
            <tr id="bates">
              <td>6</td>
              <th scope="row">Bates College</th>
              <td>4</td>
              <td>5</td>
              <td>9</td>
              <td>12</td>
              <td>430</td>
              <td>470</td>
              <td>
                <span aria-hidden="true">—</span>
                <span class="sr-only">Not invited</span>
              </td>
            </tr>
            <tr id="umaine-b">
              <td>7</td>
              <th scope="row">University of Maine - B</th>
              <td>3</td>
              <td>6</td>
              <td>9</td>
              <td>12</td>
              <td>434</td>
              <td>445</td>
              <td>
                <span aria-hidden="true">—</span>
                <span class="sr-only">Not invited</span>
              </td>
            </tr>
            <tr id="umass-dartmouth">
              <td>8</td>
              <th scope="row">UMass Dartmouth</th>
              <td>2</td>
              <td>7</td>
              <td>5</td>
              <td>15</td>
              <td>343</td>
              <td>420</td>
              <td>
                <span aria-hidden="true">—</span>
                <span class="sr-only">Not invited</span>
              </td>
            </tr>
            <tr id="champlain">
              <td>9</td>
              <th scope="row">Champlain College</th>
              <td>1</td>
              <td>8</td>
              <td>4</td>
              <td>16</td>
              <td>364</td>
              <td>428</td>
              <td>
                <span aria-hidden="true">—</span>
                <span class="sr-only">Not invited</span>
              </td>
            </tr>
            <tr id="bowdoin-b">
              <td>10</td>
              <th scope="row">Bowdoin College - B</th>
              <td>0</td>
              <td>9</td>
              <td>0</td>
              <td>18</td>
              <td>174</td>
              <td>452</td>
              <td>
                <span aria-hidden="true">—</span>
                <span class="sr-only">Not invited</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <p>The top 5 teams were invited to regionals.</p>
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
