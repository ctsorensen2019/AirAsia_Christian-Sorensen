-- Part 1: Create tables
CREATE TABLE if not exists USER (
  userId INTEGER PRIMARY KEY AUTOINCREMENT,
  userName VARCHAR NOT NULL UNIQUE,
  password VARCHAR NOT NULL,
  firstName VARCHAR NOT NULL,
  lastName VARCHAR NOT NULL,
  role VARCHAR NOT NULL CHECK (role IN ('Admin','Customer'))
);

CREATE TABLE if not exists ACCOUNT (
  accountId INTEGER PRIMARY KEY AUTOINCREMENT,
  userId INTEGER NOT NULL,
  accountType VARCHAR NOT NULL,
  points INTEGER NOT NULL CHECK (points >= 0),
  FOREIGN KEY (userId) REFERENCES USER(userId)
);

CREATE TABLE if not exists GIFTCARD (
  cardId INTEGER PRIMARY KEY AUTOINCREMENT,
  cardName VARCHAR NOT NULL,
  cardType  VARCHAR NOT NULL CHECK (cardType IN ('Consumer','Business','All')),
  cardValue REAL    NOT NULL CHECK (cardValue > 0),
  points    INTEGER NOT NULL CHECK (points > 0)
);

CREATE TABLE if not exists REDEMPTION (
  redeemId INTEGER PRIMARY KEY AUTOINCREMENT,
  date VARCHAR NOT NULL,
  accountId  INTEGER NOT NULL,
  cardId INTEGER NOT NULL,
  pointsRedeemed INTEGER NOT NULL CHECK (pointsRedeemed > 0),
  FOREIGN KEY (accountId) REFERENCES ACCOUNT(accountId),
  FOREIGN KEY (cardId) REFERENCES GIFTCARD(cardId)
);