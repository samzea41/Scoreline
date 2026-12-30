INSERT INTO teams (id, slug, name, badge) VALUES
    (1, 'usm', 'University of Southern Maine', 'USM'),
    (2, 'snhu', 'Southern New Hampshire University', 'SNHU'),
    (3, 'colby', 'Colby College', 'COL'),
    (4, 'bridgewater', 'Bridgewater State University', 'BSU'),
    (5, 'une', 'University of New England', 'UNE'),
    (6, 'bates', 'Bates College', 'BAT'),
    (7, 'umaine-b', 'University of Maine - B', 'UMB'),
    (8, 'umass-dartmouth', 'UMass Dartmouth', 'UMD'),
    (9, 'champlain', 'Champlain College', 'CHA'),
    (10, 'bowdoin-b', 'Bowdoin College - B', 'BOW');

-- February 1, 2026, University of Southern Maine
INSERT INTO matches (id, played_on, venue, team_a_id, team_b_id, status, score_note) VALUES
    (1, '2026-02-01', 'University of Southern Maine', 6, 7, 'final', NULL),
    (2, '2026-02-01', 'University of Southern Maine', 2, 10, 'final', NULL),
    (3, '2026-02-01', 'University of Southern Maine', 2, 5, 'final', NULL),
    (4, '2026-02-01', 'University of Southern Maine', 1, 10, 'final', NULL),
    (5, '2026-02-01', 'University of Southern Maine', 1, 6, 'final', NULL),
    (6, '2026-02-01', 'University of Southern Maine', 5, 7, 'final', NULL),
    (7, '2026-02-01', 'University of Southern Maine', 6, 10, 'final', NULL),
    (8, '2026-02-01', 'University of Southern Maine', 2, 7, 'final', NULL),
    (9, '2026-02-01', 'University of Southern Maine', 1, 2, 'final', NULL),
    (10, '2026-02-01', 'University of Southern Maine', 5, 6, 'final', NULL),
    (11, '2026-02-01', 'University of Southern Maine', 5, 10, 'final', NULL),
    (12, '2026-02-01', 'University of Southern Maine', 1, 7, 'final', NULL),
    (13, '2026-02-01', 'University of Southern Maine', 7, 10, 'final', NULL),
    (14, '2026-02-01', 'University of Southern Maine', 2, 6, 'final', NULL);

INSERT INTO sets (match_id, set_number, points_a, points_b) VALUES
    (1, 1, 19, 25), (1, 2, 25, 20), (1, 3, 16, 14),
    (2, 1, 25, 22), (2, 2, 25, 19),
    (3, 1, 25, 20), (3, 2, 19, 25), (3, 3, 15, 12),
    (4, 1, 25, 18), (4, 2, 25, 11),
    (5, 1, 25, 18), (5, 2, 25, 23),
    (6, 1, 25, 20), (6, 2, 25, 18),
    (7, 1, 25, 14), (7, 2, 27, 25),
    (8, 1, 27, 25), (8, 2, 25, 23),
    (9, 1, 26, 24), (9, 2, 25, 18),
    (10, 1, 29, 27), (10, 2, 22, 25), (10, 3, 15, 12),
    (11, 1, 25, 15), (11, 2, 25, 19),
    (12, 1, 25, 19), (12, 2, 25, 15),
    (13, 1, 25, 15), (13, 2, 25, 16),
    (14, 1, 25, 17), (14, 2, 25, 19);

-- February 8, 2026, Southern New Hampshire University
INSERT INTO matches (id, played_on, venue, team_a_id, team_b_id, status, score_note) VALUES
    (15, '2026-02-08', 'Southern New Hampshire University', 8, 10, 'final', NULL),
    (16, '2026-02-08', 'Southern New Hampshire University', 4, 10, 'final', NULL),
    (17, '2026-02-08', 'Southern New Hampshire University', 3, 10, 'final', NULL),
    (18, '2026-02-08', 'Southern New Hampshire University', 9, 10, 'final', NULL),
    (19, '2026-02-08', 'Southern New Hampshire University', 4, 9, 'final', NULL),
    (20, '2026-02-08', 'Southern New Hampshire University', 2, 3, 'final', NULL),
    (21, '2026-02-08', 'Southern New Hampshire University', 4, 8, 'final', NULL),
    (22, '2026-02-08', 'Southern New Hampshire University', 2, 6, 'final', NULL),
    (23, '2026-02-08', 'Southern New Hampshire University', 3, 9, 'final', NULL),
    (24, '2026-02-08', 'Southern New Hampshire University', 6, 8, 'final', NULL),
    (25, '2026-02-08', 'Southern New Hampshire University', 3, 4, 'final', NULL),
    (26, '2026-02-08', 'Southern New Hampshire University', 2, 9, 'final', NULL),
    (27, '2026-02-08', 'Southern New Hampshire University', 6, 4, 'final', NULL),
    (28, '2026-02-08', 'Southern New Hampshire University', 2, 8, 'final', NULL),
    (29, '2026-02-08', 'Southern New Hampshire University', 3, 6, 'final', NULL);

INSERT INTO sets (match_id, set_number, points_a, points_b) VALUES
    (15, 1, 25, 0), (15, 2, 25, 0),
    (16, 1, 25, 0), (16, 2, 25, 0),
    (17, 1, 25, 0), (17, 2, 25, 0),
    (18, 1, 25, 0), (18, 2, 25, 0),
    (19, 1, 26, 28), (19, 2, 27, 25), (19, 3, 15, 10),
    (20, 1, 25, 15), (20, 2, 25, 18),
    (21, 1, 25, 19), (21, 2, 25, 12),
    (22, 1, 25, 18), (22, 2, 25, 14),
    (23, 1, 25, 18), (23, 2, 25, 14),
    (24, 1, 20, 25), (24, 2, 25, 22), (24, 3, 15, 12),
    (25, 1, 25, 12), (25, 2, 25, 17),
    (26, 1, 25, 17), (26, 2, 25, 11),
    (27, 1, 26, 24), (27, 2, 25, 23),
    (28, 1, 25, 14), (28, 2, 25, 17),
    (29, 1, 25, 20), (29, 2, 25, 14);

-- February 21, 2026, University of New England
INSERT INTO matches (id, played_on, venue, team_a_id, team_b_id, status, score_note) VALUES
    (30, '2026-02-21', 'University of New England', 4, 9, 'final', NULL),
    (31, '2026-02-21', 'University of New England', 4, 5, 'final', NULL),
    (32, '2026-02-21', 'University of New England', 4, 7, 'final', NULL),
    (33, '2026-02-21', 'University of New England', 3, 5, 'final', 'Set 2 is listed as 25-24 in the results sheet. Shown as 25-23, the only score that matches the published standings.'),
    (34, '2026-02-21', 'University of New England', 3, 7, 'final', NULL),
    (35, '2026-02-21', 'University of New England', 3, 8, 'final', NULL),
    (36, '2026-02-21', 'University of New England', 5, 9, 'final', NULL),
    (37, '2026-02-21', 'University of New England', 5, 8, 'final', NULL),
    (38, '2026-02-21', 'University of New England', 1, 3, 'final', NULL),
    (39, '2026-02-21', 'University of New England', 1, 4, 'final', NULL),
    (40, '2026-02-21', 'University of New England', 1, 9, 'final', NULL),
    (41, '2026-02-21', 'University of New England', 1, 5, 'final', NULL),
    (42, '2026-02-21', 'University of New England', 1, 8, 'final', NULL),
    (43, '2026-02-21', 'University of New England', 7, 8, 'final', NULL),
    (44, '2026-02-21', 'University of New England', 7, 9, 'final', NULL),
    (45, '2026-02-21', 'University of New England', 8, 9, 'final', NULL);

INSERT INTO sets (match_id, set_number, points_a, points_b) VALUES
    (30, 1, 25, 17), (30, 2, 25, 22),
    (31, 1, 26, 24), (31, 2, 20, 25), (31, 3, 15, 12),
    (32, 1, 22, 25), (32, 2, 25, 13), (32, 3, 15, 10),
    (33, 1, 17, 25), (33, 2, 25, 23), (33, 3, 15, 11),
    (34, 1, 25, 23), (34, 2, 23, 25), (34, 3, 15, 9),
    (35, 1, 25, 15), (35, 2, 25, 12),
    (36, 1, 25, 10), (36, 2, 25, 12),
    (37, 1, 25, 9), (37, 2, 25, 21),
    (38, 1, 25, 16), (38, 2, 21, 25), (38, 3, 15, 7),
    (39, 1, 25, 9), (39, 2, 25, 21),
    (40, 1, 25, 12), (40, 2, 25, 14),
    (41, 1, 30, 28), (41, 2, 27, 25),
    (42, 1, 25, 12), (42, 2, 25, 10),
    (43, 1, 25, 15), (43, 2, 25, 18),
    (44, 1, 25, 22), (44, 2, 25, 22),
    (45, 1, 25, 23), (45, 2, 20, 25), (45, 3, 15, 12);

UPDATE matches SET is_forfeit = TRUE WHERE id IN (15, 16, 17, 18);
