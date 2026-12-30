<?php
const REGIONAL_SPOTS = 5;

function standings(): array
{
  return db()->query(
    // team_sets has every set twice, once from each team's side.
    'WITH team_sets AS (
       SELECT m.id AS match_id, m.team_a_id AS team_id,
              s.points_a AS scored, s.points_b AS allowed
       FROM matches m JOIN sets s ON s.match_id = m.id
       WHERE m.status = "final"
       UNION ALL
       SELECT m.id, m.team_b_id, s.points_b, s.points_a
       FROM matches m JOIN sets s ON s.match_id = m.id
       WHERE m.status = "final"
     ),
     team_matches AS (
       SELECT match_id, team_id,
              SUM(scored > allowed) AS won,
              SUM(scored < allowed) AS lost,
              SUM(scored) AS scored,
              SUM(allowed) AS allowed
       FROM team_sets
       GROUP BY match_id, team_id
     )
     -- LEFT JOIN keeps teams that have not played yet
     SELECT t.name, t.slug, t.badge,
            COALESCE(SUM(tm.won > tm.lost), 0) AS matches_won,
            COALESCE(SUM(tm.won < tm.lost), 0) AS matches_lost,
            COALESCE(SUM(tm.won), 0) AS sets_won,
            COALESCE(SUM(tm.lost), 0) AS sets_lost,
            COALESCE(SUM(tm.scored), 0) AS points_for,
            COALESCE(SUM(tm.allowed), 0) AS points_against,
            COALESCE(SUM(tm.won) - SUM(tm.lost), 0) AS set_difference
     FROM teams t
     LEFT JOIN team_matches tm ON tm.team_id = t.id
     GROUP BY t.id
     ORDER BY matches_won DESC, set_difference DESC, t.name'
  )->fetchAll();
}
