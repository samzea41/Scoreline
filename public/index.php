<?php
require __DIR__ . '/../src/bootstrap.php';

$title = 'Live Score';
$description = 'Latest results for the 2026 NECVL D3 East volleyball season';
$active = 'index';
require __DIR__ . '/../src/header.php';
?>

<main id="main">
  <h1>Live Scores</h1>
  <p class="live-status">No matches are live right now.</p>
  <section aria-labelledby="latest-heading">
    <h2 id="latest-heading">Latest Results</h2>
    <p>
      <time datetime="2026-02-21">February 21, 2026</time> at University of
      New England
    </p>

    <ul class="match-list">
      <li class="match">
        <p class="match-status">Final</p>
        <table class="score-table">
          <caption>
            University of Southern Maine vs Bridgewater State University
          </caption>
          <thead>
            <tr>
              <th scope="col">Teams</th>
              <th scope="col">Sets Won</th>
              <th scope="col">Set 1</th>
              <th scope="col">Set 2</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">University of Southern Maine</th>
              <td>2</td>
              <td>25</td>
              <td>25</td>
            </tr>

            <tr>
              <th scope="row">Bridgewater State University</th>
              <td>0</td>
              <td class="lost">9</td>
              <td class="lost">21</td>
            </tr>
          </tbody>
        </table>
      </li>

      <li class="match">
        <p class="match-status">Final</p>
        <table class="score-table">
          <caption>
            University of Southern Maine vs University of New England
          </caption>
          <thead>
            <tr>
              <th scope="col">Teams</th>
              <th scope="col">Sets Won</th>
              <th scope="col">Set 1</th>
              <th scope="col">Set 2</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">University of Southern Maine</th>
              <td>2</td>
              <td>30</td>
              <td>27</td>
            </tr>

            <tr>
              <th scope="row">University of New England</th>
              <td>0</td>
              <td class="lost">28</td>
              <td class="lost">25</td>
            </tr>
          </tbody>
        </table>
      </li>

      <li class="match">
        <p class="match-status">Final</p>
        <table class="score-table">
          <caption>
            University of Maine - B vs Champlain College
          </caption>
          <thead>
            <tr>
              <th scope="col">Teams</th>
              <th scope="col">Sets Won</th>
              <th scope="col">Set 1</th>
              <th scope="col">Set 2</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">University of Maine - B</th>
              <td>2</td>
              <td>25</td>
              <td>25</td>
            </tr>

            <tr>
              <th scope="row">Champlain College</th>
              <td>0</td>
              <td class="lost">22</td>
              <td class="lost">22</td>
            </tr>
          </tbody>
        </table>
      </li>

      <li class="match">
        <p class="match-status">Final</p>
        <table class="score-table">
          <caption>
            UMass Dartmouth vs Champlain College
          </caption>
          <thead>
            <tr>
              <th scope="col">Teams</th>
              <th scope="col">Sets Won</th>
              <th scope="col">Set 1</th>
              <th scope="col">Set 2</th>
              <th scope="col">Set 3</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">UMass Dartmouth</th>
              <td>2</td>
              <td>25</td>
              <td class="lost">20</td>
              <td>15</td>
            </tr>

            <tr>
              <th scope="row">Champlain College</th>
              <td>1</td>
              <td class="lost">23</td>
              <td>25</td>
              <td class="lost">12</td>
            </tr>
          </tbody>
        </table>
      </li>

      <li class="match">
        <p class="match-status">Final</p>
        <table class="score-table">
          <caption>
            Colby College vs University of New England
          </caption>
          <thead>
            <tr>
              <th scope="col">Teams</th>
              <th scope="col">Sets Won</th>
              <th scope="col">Set 1</th>
              <th scope="col">Set 2</th>
              <th scope="col">Set 3</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">Colby College</th>
              <td>2</td>
              <td class="lost">17</td>
              <td>25</td>
              <td>15</td>
            </tr>
            <tr>
              <th scope="row">University of New England</th>
              <td>1</td>
              <td>25</td>
              <td class="lost">23</td>
              <td class="lost">11</td>
            </tr>
          </tbody>
        </table>
        <a class="score-note-link" href="#score-note">Score note</a>
      </li>

      <li class="match">
        <p class="match-status">Final</p>
        <table class="score-table">
          <caption>
            University of Southern Maine vs Colby College
          </caption>
          <thead>
            <tr>
              <th scope="col">Teams</th>
              <th scope="col">Sets Won</th>
              <th scope="col">Set 1</th>
              <th scope="col">Set 2</th>
              <th scope="col">Set 3</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">University of Southern Maine</th>
              <td>2</td>
              <td>25</td>
              <td class="lost">21</td>
              <td>15</td>
            </tr>

            <tr>
              <th scope="row">Colby College</th>
              <td>1</td>
              <td class="lost">16</td>
              <td>25</td>
              <td class="lost">7</td>
            </tr>
          </tbody>
        </table>
      </li>
    </ul>

    <p id="score-note" class="score-note">
      Score note: the results sheet lists set 2 of Colby College vs
      University of New England as 25–24, but a set must be won by 2. We
      show 25–23, the only score that matches the published standings.
    </p>

    <p>
      Showing 6 of 16 matches.
      <a href="schedule.php#feb-21">See all February 21 results</a>
    </p>
  </section>
</main>

<?php require __DIR__ . '/../src/footer.php'; ?>