SMART TRANSPORT SYSTEM - UPDATED PROJECT

NEW FEATURES
1. All Transactions now shows Route Crossings and Total Payments.
2. A vehicle's route_crossings value increases only after a successful toll payment.
3. Toll and parking payments deduct money from the registered vehicle wallet.
4. If wallet balance is too low, toll/parking is blocked and the user is asked to recharge.
5. Fuel bills are created as Unpaid and can be paid from Vehicle Payment Details.
6. Wallet Recharge page/form adds demo balance to a registered vehicle.
7. Vehicle Payment Details shows an all-vehicle summary and an individual vehicle's full history.
8. Payment counts include successful Toll, Parking and Fuel payments. Wallet recharges and registration are not counted as service payments.

INSTALLATION - FRESH DATABASE
1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin.
3. Import database.sql.
4. Copy this project folder into htdocs.
5. Check db.php credentials (default XAMPP: root / blank password).
6. Open http://localhost/smart_transport_system_v3/index.html

UPGRADE AN EXISTING V2 DATABASE
1. BACK UP your current database first.
2. Open phpMyAdmin, select smart_transport_system_v2, then open the SQL tab.
3. Run upgrade_existing_database.sql ONCE.
4. Copy/replace the project PHP/HTML/CSS files with this updated project.
5. Open the dashboard and test with a registered vehicle.

DEMO FLOW
1. Register a vehicle. New vehicles start with a $0.00 wallet balance.
2. Use Recharge Vehicle Wallet to add demo funds.
3. Submit a toll payment. On success, the wallet is deducted and route crossings increases by one.
4. Try a toll payment with insufficient funds. It should be blocked.
5. Reserve parking; its amount is deducted from the wallet.
6. Generate a fuel bill for a registered vehicle. It appears as Unpaid.
7. Open Vehicle Payment Details and press Pay Now for the fuel bill. It will deduct the wallet balance if sufficient.
8. Open All Transactions to see the route crossing and successful payment counts.

IMPORTANT NOTES
- Wallet recharge is a local project/demo balance operation. It is NOT connected to a real bank, card, mobile wallet, or payment gateway.
- Existing v2 fuel records had no vehicle number, so those historical fuel records cannot be assigned to a vehicle automatically. New fuel bills require a vehicle number.
- Existing historical toll transactions are used to initialize route_crossings by the upgrade SQL.
- The current project uses the dollar sign as in the original UI. Change the display currency if your instructor requires BDT.
- Use a local PHP/MySQL environment (such as XAMPP) and do not deploy this classroom demo publicly without additional security, authentication, CSRF protection, and payment-provider integration.
