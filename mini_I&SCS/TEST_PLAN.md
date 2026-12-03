# Test Plan

## Test Environment

- XAMPP Apache and MySQL
- Chrome or Edge
- Admin and staff demo accounts

## Test Cases

| ID | Test | Steps | Expected Result |
|---|---|---|---|
| 1 | Valid admin login | Enter admin email and password | Dashboard loads |
| 2 | Invalid password | Enter valid email and wrong password | Login denied with error |
| 3 | Invalid email | Enter malformed email | Validation stops login |
| 4 | Staff login | Enter staff credentials | Dashboard loads with staff access |
| 5 | Staff product restriction | Try product creation as staff | Access denied |
| 6 | Admin add product | Submit valid product fields | Product is added |
| 7 | Duplicate SKU | Submit existing SKU | Duplicate is rejected |
| 8 | Live search | Enter a product name or SKU | Matching rows update with AJAX |
| 9 | Add supplier | Submit valid supplier | Supplier card appears |
| 10 | Stock-in | Record quantity greater than zero | Current stock increases |
| 11 | Valid stock-out | Record quantity within available stock | Current stock decreases |
| 12 | Excess stock-out | Record quantity above available stock | Movement rejected |
| 13 | Low-stock alert | Reduce stock below reorder level | Alert appears |
| 14 | Missing CSRF token | Submit POST without valid token | Request rejected |
| 15 | Invalid quantity | Enter zero or negative quantity | Server rejects movement |
| 16 | Mobile layout | Open at 390px width | Navigation and tables remain usable |
| 17 | Staff registration | Register with a new username, email, and matching password | A staff account is created and can sign in |
| 18 | Invalid registration | Submit mismatched passwords or an existing username/email | Registration is rejected with a clear error |
| 19 | Contact page | Open Contact from public and signed-in navigation | The provided phone number is visible and callable |
| 20 | My account | Sign in and open My account | Current username, email, role, and account details are shown |
| 21 | Inventory report | Open Reports after signing in | Stock totals and per-product received, issued, available, and reorder quantities are shown |
| 22 | Stock movement history | Open Stock movements after signing in | Movement records clearly distinguish stock in from stock out |

## Recorded Evidence

Complete before submission:

- Login screenshot
- Dashboard screenshot
- Product search evidence
- Stock movement log
- 2–3 minute demo video
