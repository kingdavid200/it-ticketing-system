-- Schema for the IT ticketing system. Import with: mysql -u root -p ticketing < schema.sql
CREATE TABLE tblaccounts (
  userName      VARCHAR(50)  NOT NULL PRIMARY KEY,
  passWord      VARCHAR(255) NOT NULL,
  accountType   VARCHAR(20)  NOT NULL,
  accountStatus VARCHAR(20)  NOT NULL DEFAULT 'ACTIVE',
  createdBy     VARCHAR(50)  NOT NULL,
  dateCreated   VARCHAR(20)  NOT NULL,
  timeCreated   VARCHAR(20)  NOT NULL
);
CREATE TABLE tblequipments (
  AssetNumber  VARCHAR(30)  NOT NULL PRIMARY KEY,
  SerialNumber VARCHAR(50)  NOT NULL,
  Type         VARCHAR(30)  NOT NULL,
  Manufacturer VARCHAR(50)  NOT NULL,
  YearModel    VARCHAR(4)   NOT NULL,
  Description  VARCHAR(255) NOT NULL,
  Department   VARCHAR(50)  NOT NULL,
  Status       VARCHAR(20)  NOT NULL,
  CreatedBy    VARCHAR(50)  NOT NULL,
  DateCreated  VARCHAR(20)  NOT NULL
);
CREATE TABLE tbltickets (
  ticketNumber  VARCHAR(30)  NOT NULL PRIMARY KEY,
  problem       VARCHAR(50)  NOT NULL,
  details       TEXT         NOT NULL,
  status        VARCHAR(20)  NOT NULL,
  createdBy     VARCHAR(50)  NOT NULL,
  dateCreated   VARCHAR(20)  NOT NULL,
  timeCreated   VARCHAR(20)  NOT NULL,
  asignedTo     VARCHAR(50)  NULL,
  dateAssigned  VARCHAR(20)  NULL,
  dateCompleted VARCHAR(20)  NULL,
  approvedBy    VARCHAR(50)  NULL,
  dateApproved  VARCHAR(20)  NULL
);
CREATE TABLE tbllogs (
  logID       INT AUTO_INCREMENT PRIMARY KEY,
  dateLog     VARCHAR(20)  NOT NULL,
  timeLog     VARCHAR(20)  NOT NULL,
  ID          VARCHAR(50)  NOT NULL,
  performedBy VARCHAR(50)  NOT NULL,
  action      VARCHAR(50)  NOT NULL,
  module      VARCHAR(30)  NOT NULL
);

-- Demo accounts for local testing only. Passwords: admin123 / tech123 / user123.
-- Change or delete these before running the app anywhere other than your own machine.
INSERT INTO tblaccounts (userName, passWord, accountType, accountStatus, createdBy, dateCreated, timeCreated) VALUES
  ('admin', '$2y$10$Wx91VtJNi.LYHoWdpoKOnOvTdlxl0Igt60aAXpXZAjsvhkCTzSrbC', 'ADMINISTRATOR', 'ACTIVE', 'seed', '01/01/2023', '12:00:00am'),
  ('tech1', '$2y$10$/qdMgO6.FcYA8Bw.b1yqNeSr4mMOLxxVz3jby6qsXBoHvDOiG20Ly', 'TECHNICAL',     'ACTIVE', 'seed', '01/01/2023', '12:00:00am'),
  ('user1', '$2y$10$Ki/hqIz57RL/cPb/YQuhJusfu8Zas1RTHLOXbUDFLc3IS/d0/TH9G', 'USER',          'ACTIVE', 'seed', '01/01/2023', '12:00:00am');
