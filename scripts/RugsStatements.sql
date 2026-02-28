-- Rahul Patel
-- IT202 Section 002
-- Phase 2 Assignment
-- 02/27/2026
-- rp2338@njit.edu

DROP TABLE IF EXISTS rugs;

CREATE TABLE rugs (
  rug_id INT NOT NULL,
  rug_code VARCHAR(10) NOT NULL UNIQUE,
  rug_name VARCHAR(255) NOT NULL,
  rug_description TEXT NOT NULL,
  rug_material VARCHAR(60) NOT NULL,
  rug_size VARCHAR(60) NOT NULL,
  rug_type_id INT DEFAULT NULL,
  rug_buy_price DECIMAL(10,2) NOT NULL,
  rug_sell_price DECIMAL(10,2) NOT NULL,
  date_time_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  date_time_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (rug_id),
  FOREIGN KEY (rug_type_id)
    REFERENCES rugs_types(rug_type_id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);