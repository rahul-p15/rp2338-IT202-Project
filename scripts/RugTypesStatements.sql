-- Rahul Patel
-- IT202 Section 002
-- Phase 2 Assignment
-- 02/27/2026
-- rp2338@njit.edu

DROP TABLE IF EXISTS rugs_types;

CREATE TABLE rugs_types (
  rug_type_id INT NOT NULL,
  rug_type_code VARCHAR(255) NOT NULL UNIQUE,
  rug_type_name VARCHAR(255) NOT NULL,
  rug_type_aisle_number INT NOT NULL,
  date_time_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  date_time_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (rug_type_id)
);

INSERT INTO rugs_types (rug_type_id, rug_type_code, rug_type_name, rug_type_aisle_number)
VALUES (1, 'AREA', 'Area', 1);

INSERT INTO rugs_types (rug_type_id, rug_type_code, rug_type_name, rug_type_aisle_number)
VALUES (2, 'RUN', 'Runner', 2);

INSERT INTO rugs_types (rug_type_id, rug_type_code, rug_type_name, rug_type_aisle_number)
VALUES (3, 'RND', 'Round', 3);