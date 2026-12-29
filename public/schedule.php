<?php
require __DIR__ . '/../src/bootstrap.php';

$title = 'Schedule';
$description = 'Match days of the 2026 NECVL D3 East volleyball season';
$active = 'schedule';
require __DIR__ . '/../src/header.php';
?>

<main id="main">
  <h1>Schedule and Results</h1>

  <!-- Links jump to the section with the matching ID. -->
  <nav class="match-days" aria-label="Match days">
    <ul>
      <li><a href="#feb-1">Feb 1</a></li>
      <li><a href="#feb-8">Feb 8</a></li>
      <li><a href="#feb-21">Feb 21</a></li>
    </ul>
  </nav>

  <section id="feb-1" aria-labelledby="feb-1-heading">
    <h2 id="feb-1-heading">
      <time datetime="2026-02-01">February 1, 2026</time>
    </h2>

    <!-- Use <details open> for (collapsible card) -->
    <details class="event-group" open>
      <summary class="event-header">
        <span class="event-title">University of Southern Maine</span>
        <span class="match-count">14<span class="sr-only"> matches</span></span>
      </summary>

      <ul class="match-list">
        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">19</span>
              <span>25</span>
              <span>16</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span class="lost">20</span>
              <span class="lost">14</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">22</span>
              <span class="lost">19</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span class="lost">19</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">20</span>
              <span>25</span>
              <span class="lost">12</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">18</span>
              <span class="lost">11</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">18</span>
              <span class="lost">23</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">20</span>
              <span class="lost">18</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>27</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">14</span>
              <span class="lost">25</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>27</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">25</span>
              <span class="lost">23</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>26</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">24</span>
              <span class="lost">18</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>29</span>
              <span class="lost">22</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">27</span>
              <span>25</span>
              <span class="lost">12</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">15</span>
              <span class="lost">19</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">19</span>
              <span class="lost">15</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">15</span>
              <span class="lost">16</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">17</span>
              <span class="lost">19</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>
      </ul>
    </details>
  </section>

  <section id="feb-8" aria-labelledby="feb-8-heading">
    <h2 id="feb-8-heading">
      <time datetime="2026-02-08">February 8, 2026</time>
    </h2>

    <!-- Use <details open> for (collapsible card) -->
    <details class="event-group" open>
      <summary class="event-header">
        <span class="event-title">Southern New Hampshire University</span>
        <span class="match-count">15<span class="sr-only"> matches</span></span>
      </summary>

      <ul class="match-list">
        <li class="match" data-status="forfeit">
          <span class="match-status">Forfeit</span>
          <div class="competitor is-winner">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">0</span>
              <span class="lost">0</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match" data-status="forfeit">
          <span class="match-status">Forfeit</span>
          <div class="competitor is-winner">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">0</span>
              <span class="lost">0</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match" data-status="forfeit">
          <span class="match-status">Forfeit</span>
          <div class="competitor is-winner">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">0</span>
              <span class="lost">0</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match" data-status="forfeit">
          <span class="match-status">Forfeit</span>
          <div class="competitor is-winner">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bowdoin College - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">0</span>
              <span class="lost">0</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">26</span>
              <span>27</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>28</span>
              <span class="lost">25</span>
              <span class="lost">10</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">15</span>
              <span class="lost">18</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">19</span>
              <span class="lost">12</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">18</span>
              <span class="lost">14</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">18</span>
              <span class="lost">14</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">20</span>
              <span>25</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span class="lost">22</span>
              <span class="lost">12</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">12</span>
              <span class="lost">17</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">17</span>
              <span class="lost">11</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>26</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">24</span>
              <span class="lost">23</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Southern New Hampshire University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">14</span>
              <span class="lost">17</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bates College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">20</span>
              <span class="lost">14</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>
      </ul>
    </details>
  </section>

  <section id="feb-21" aria-labelledby="feb-21-heading">
    <h2 id="feb-21-heading">
      <time datetime="2026-02-21">February 21, 2026</time>
    </h2>

    <!-- Use <details open> for (collapsible card) -->
    <details class="event-group" open>
      <summary class="event-header">
        <span class="event-title">University of New England</span>
        <span class="match-count">16<span class="sr-only"> matches</span></span>
      </summary>

      <ul class="match-list">
        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">17</span>
              <span class="lost">22</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>26</span>
              <span class="lost">20</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">24</span>
              <span>25</span>
              <span class="lost">12</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">22</span>
              <span>25</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span class="lost">13</span>
              <span class="lost">10</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">17</span>
              <span>25</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span class="lost">23</span>
              <span class="lost">11</span>
            </div>
            <span class="sets">1</span>
          </div>
          <a class="score-note-link" href="#score-note">Score note</a>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span class="lost">23</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">23</span>
              <span>25</span>
              <span class="lost">9</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">15</span>
              <span class="lost">12</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">10</span>
              <span class="lost">12</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">9</span>
              <span class="lost">21</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span class="lost">21</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Colby College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">16</span>
              <span>25</span>
              <span class="lost">7</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Bridgewater State University</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">9</span>
              <span class="lost">21</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">12</span>
              <span class="lost">14</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>30</span>
              <span>27</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">University of New England</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">28</span>
              <span class="lost">25</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Southern Maine</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">12</span>
              <span class="lost">10</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">15</span>
              <span class="lost">18</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">University of Maine - B</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span>25</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">22</span>
              <span class="lost">22</span>
            </div>
            <span class="sets">0</span>
          </div>
        </li>

        <li class="match">
          <div class="competitor is-winner">
            <span class="team">UMass Dartmouth</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span>25</span>
              <span class="lost">20</span>
              <span>15</span>
            </div>
            <span class="sets">2</span>
          </div>
          <div class="competitor">
            <span class="team">Champlain College</span>
            <span class="sr-only">Set scores:</span>
            <div class="set-scores">
              <span class="lost">23</span>
              <span>25</span>
              <span class="lost">12</span>
            </div>
            <span class="sets">1</span>
          </div>
        </li>
      </ul>
      <p id="score-note" class="score-note">
        Score note: the results sheet lists set 2 of Colby College vs
        University of New England as 25–24, but a set must be won by 2. We
        show 25–23, the only score that matches the published standings.
      </p>
    </details>
  </section>
</main>

<?php require __DIR__ . '/../src/footer.php'; ?>