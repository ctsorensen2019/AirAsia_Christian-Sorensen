# HW3 and HW4 Test Report: AirAsia Gift Card Management

**Tester:** Christian Sorensen
**Date:** 11/15 and 11/27/2026
**Environment:** GitHub Codespaces, PHP built-in server (`php -S 0.0.0.0:8000`), SQLite database `database/rewards.db`

## Summary

| Test ID | Test | Status |
| ------- | ---- | ------ |
| T01 | Validation test harness | Pass |
| T02 | View Gift Card List | Pass |
| T03 | View Gift Card Details | Pass |
| T04 | Add Gift Card | Pass |
| T05 | Update Gift Card | Pass |
| T06 | Delete Gift Card | Pass |
| T07 | Invalid or altered input handling | Pass |
| T08 | Invalid Gift Card identifier handling | Pass |
| T09 | Admin login | Pass |
| T10 | Customer login | Pass |
| T11 | Invalid login | Pass |
| T12 | Unauthenticated page access | Pass |
| T13 | Customer attempts Admin page access | Pass |
| T14 | Add Customer | Pass |
| T15 | Successful redemption | Pass |
| T16 | Insufficient point redemption | Pass |
| T17 | Log out | Pass |
| T18 | Customer profile shows only own data | Pass |

---

## T01: Validation test harness
**Steps and input:**
1. Open `/tests/validation-tests.php`.
2. Review the PASS or FAIL result for each test (valid data, blank name, invalid type, zero or negative value, invalid points).
(can also do it by doing "php tests/validation-tests.php" in the Terminal.)

**Expected result:** Every test displays PASS. No database records are added, changed, or deleted.
**Actual result:** Every test displays PASS. No database records are added, changed, or deleted.
**Status:** Pass

## T02: View Gift Card List
**Steps and input:**
1. Open `/card-list.php`.

**Expected result:** Cards from the database are shown with image, card name, and points required. Each name or image links to its details page. A link to Add Gift Card is available.
**Actual result:** Cards from the database are shown with image, card name, and points required. Each name or image links to its details page. A link to Add Gift Card is available.
**Status:** Pass 

## T03: View Gift Card Details
**Steps and input:**
1. From the list, click a card (or open `/card-details.php?card_id=1`).

**Expected result:** The card's ID, name, type, value, and points are shown read-only, with links to Update, Delete, and Back to list.
**Actual result:** The card's ID, name, type, value, and points are shown read-only, with links to Update, Delete, and Back to list.
**Status:** Pass

## T04: Add Gift Card
**Steps and input:**
1. Open `/card-add.php`.
2. Enter: Card Name = ___, Card Type = ___, Card Value = ___, Points Required = ___.
3. Submit.

**Expected result:** The new card is saved and the user returns to the list, where the new card appears.
**Actual result:** The new card is saved and the user returns to the list, where the new card appears.
**Status:** Pass 

## T05: Update Gift Card
**Steps and input:**
1. Open `/card-update.php?card_id=___`.
2. Change: ___ from ___ to ___.
3. Submit.

**Expected result:** The form is prepopulated with the existing values. After submitting, the updated values are displayed.
**Actual result:** The form is prepopulated with the existing values. After submitting, the updated values are displayed.
**Status:** Pass

## T06: Delete Gift Card
**Steps and input:**
1. Open `/card-delete.php?card_id=___` (use a card you added for testing).
2. Confirm that the correct card is identified.
3. Click the confirm button (POST).

**Expected result:** The card is removed and the user returns to the list. Opening the delete page does not delete anything until confirmation.
**Actual result:** The card is removed and the user returns to the list. Opening the delete page does not delete anything until confirmation.
**Status:** Pass 

## T07: Invalid or altered input handling
**Steps and input:**
1. On the add form (or update form), submit invalid values. Examples: blank Card Name; altered Card Type (edit the dropdown value in browser dev tools); Card Value `0` or `-5`; Points Required `0`, `-1`, or `1.5`.
2. Record each input you tried.
See images/invalid-add-card.png for an example of what I tried.

**Expected result:** Each invalid submission is rejected with a helpful error message, and no record is added or changed.
**Actual result:** Each invalid submission is rejected with a helpful error message, and no record is added or changed.
**Status:** Pass 

## T08: Invalid Gift Card identifier handling
**Steps and input:**
1. Open `/card-details.php?card_id=abc`, `?card_id=-1`, `?card_id=99999`, and with no `card_id`.
2. Repeat for `card-update.php` and `card-delete.php`.
See invalid-card-id.png for what I did for card-details (https://fictional-journey-ggr569vqx4j3p9q9-8000.app.github.dev/card-details.php?card_id=abc). I used the same for card-update and card-delete and got the same.

**Expected result:** Each request shows a safe "not found or invalid" message. There are no PHP errors and no records are changed.
**Actual result:** Each request shows a safe "not found or invalid" message. There are no PHP errors and no records are changed.
**Status:** Pass

---

# HW4 Tests

## T09: Admin login
**Steps and input:**
1. Open `/login.php` while logged out.
2. Enter username `bsmith` and password `mysecret`. Click Login.
3. Check which links appear in the navigation.

**Expected result:** The Admin is logged in and sent to `card-list.php`. The navigation shows the Admin links (Add Gift Card, Add Customer) and a Logout link.
**Actual result:** The Admin is logged in and sent to `card-list.php`. The navigation shows the Admin links (Add Gift Card, Add Customer) and a Logout link. bsmith login works and shows as admin.
**Status:** Pass

## T10: Customer login
**Steps and input:**
1. Log out, then open `/login.php`.
2. Enter username `pjones` and password `acrobat`. Click Login.
3. Check which links appear in the navigation.

**Expected result:** The Customer is logged in and sent to `card-list.php`. The navigation shows Customer links (My Profile, Redeem) and a Logout link. It does not show Add Gift Card or Add Customer.
**Actual result:** The Customer is logged in and sent to `card-list.php`. The navigation shows Customer links (My Profile, Redeem) and a Logout link. It does not show Add Gift Card or Add Customer. pjones login works and shows as customer.
**Status:** Pass

## T11: Invalid login
**Steps and input:**
1. Open `/login.php`.
2. Try username `bsmith` with password `wrongpassword`.
3. Try username `nobody` with any password.
4. Compare the two error messages.

**Expected result:** Both attempts fail and return to the login page with the same general message ("Invalid username or password."). The message does not say which part was wrong. No session is created.
**Actual result:** bsmith attempt fails and returns to the login page with the same general message ("Invalid username or password."). The message does not say which part was wrong, but the second attempt does. No session is created. The second session asks the user to fill out the field for the login. Even though this is not the exact expected behavior, that is an acceptable result.
**Status:** Pass

## T12: Unauthenticated page access
**Steps and input:**
1. Log out (or use a private browser window).
2. Open each protected URL directly: `/card-list.php`, `/card-details.php?card_id=1`, `/card-add.php`, `/cust-add.php`, `/customer-profile.php`, `/redeem.php`.

**Expected result:** Every request redirects to `login.php`, and no protected page content is shown.
**Actual result:** Every request redirects to `login.php`, and no protected page content is shown.
**Status:** Pass

## T13: Customer attempts Admin page access
**Steps and input:**
1. Log in as `pjones` / `acrobat`.
2. Type each Admin-only URL directly: `/card-add.php`, `/card-update.php?card_id=1`, `/card-delete.php?card_id=1`, `/cust-add.php`.
3. Open `/card-details.php?card_id=1` and check for Update and Delete buttons.

**Expected result:** Each Admin-only page shows an Access Denied message (HTTP 403) and no form or data. The details page shows no Update or Delete buttons for a Customer.
**Actual result:** Each Admin-only page shows an Access Denied message (HTTP 403) and no form or data. The details page shows no Update or Delete buttons for a Customer.
**Status:** Pass

## T14: Add Customer
**Steps and input:**
1. Log in as `bsmith` / `mysecret` and open `/cust-add.php`.
2. Enter: Username = Billy, Password = Bob123123, First name = Billy, Last name = Bob, Account type = USER. Submit.
3. Try the same username again.
4. Check the database: `php -r '$p=new PDO("sqlite:database/rewards.db"); print_r($p->query("SELECT userId, userName, password, role FROM USER ORDER BY userId DESC LIMIT 1")->fetchAll(PDO::FETCH_ASSOC));'`

**Expected result:** The customer is created with role Customer, and a matching ACCOUNT row is created. The confirmation page does not show the password. The stored password starts with `$2y$` (a hash, not the typed password). A repeated username is rejected with an error and no new row is added.
**Actual result:** The customer is created with role Customer, and a matching ACCOUNT row is created. The confirmation page does not show the password. The stored password starts with `$2y$` (a hash, not the typed password). A repeated username is rejected with an error and no new row is added. @ctsorensen2019 ➜ /workspaces/AirAsia_Christian-Sorensen (main) $ php -r '$p=new PDO("sqlite:database/rewards.db"); print_r($p->query("SELECT userId, userName, password, role FROM USER ORDER BY userId DESC LIMIT 1")->fetchAll(PDO::FETCH_ASSOC));
> 
> '
Array
(
    [0] => Array
        (
            [userId] => 6
            [userName] => Billy
            [password] => $2y$10$PI4c5UAqx4y9L7vYcz/hK.gfalc3yCEfP/dewWr2P8TEC8mfvenk2
            [role] => Customer
        )

)
**Status:** Pass

## T15: Successful redemption
**Steps and input:**
1. Log in as `pjones` / `acrobat`. Open My Profile and note the starting points: 12,500.
2. Open `/redeem.php`, choose a card that costs fewer points than the balance (card = Bronze, points required = 2,000), and click Confirm Redemption.
3. Open My Profile again.
4. Check the database: `php -r '$p=new PDO("sqlite:database/rewards.db"); print_r($p->query("SELECT * FROM REDEMPTION ORDER BY redeemId DESC LIMIT 1")->fetchAll(PDO::FETCH_ASSOC));'`

**Expected result:** A success page shows the card and the new balance. One new REDEMPTION row exists (correct accountId, cardId, and pointsRedeemed). The account balance decreased by exactly the card's required points.
**Actual result:** A success page shows the card and the new balance. One new REDEMPTION row exists (correct accountId, cardId, and pointsRedeemed). The account balance decreased by exactly the card's required points.
**Status:** Pass 

## T16: Insufficient point redemption
**Steps and input:**
1. Log in as `pjones` / `acrobat`. Note the current points: 10,500 and the REDEMPTION row count: 7, last row only has two cards, the rest of the rows have 3.
2. Open `/redeem.php` and choose a card that costs more points than the balance (card = 	Platinum 2, points required = 20,250). Click Confirm Redemption.
3. Check My Profile and count REDEMPTION rows again.

**Expected result:** An unsuccessful page explains that there are not enough points. No REDEMPTION row is created and the points balance does not change.
**Actual result:** An unsuccessful page explains that there are not enough points. No REDEMPTION row is created and the points balance does not change.
**Status:** Pass

---

## T17: Log out
**Steps and input:**
1. Log in as `pjones` / `acrobat`.
2. Click Log Out in the navigation.
3. Press the browser Back button, then open `/card-list.php` directly.

**Expected result:** The user is returned to `login.php` with a logged-out message. Back and direct access redirect to `login.php`, and no protected content is shown.
**Actual result:** The user is returned to `login.php` with a logged-out message. Back and direct access redirect to `login.php`, and no protected content is shown.
**Status:** Pass

## T18: Customer profile shows only own data
**Steps and input:**
1. Log in as `pjones` / `acrobat` and open `/customer-profile.php`.
2. Open `/customer-profile.php?userId=1` and `?user_id=1`.
3. Log out, log in as `bsmith` / `mysecret`, and open `/customer-profile.php`.

**Expected result:** The profile always shows only the logged-in Customer's name, account type and points, and ignores any ID in the URL. The Admin sees an Access Denied message (HTTP 403).
**Actual result:** The profile always shows only the logged-in Customer's name, account type and points, and ignores any ID in the URL. The Admin sees an Access Denied message (HTTP 403). pjones has an ID of 3, so it is confirmed to ignore IDs in the URL.
**Status:** Pass 