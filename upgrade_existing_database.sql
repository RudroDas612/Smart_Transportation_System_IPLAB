-- Run this ONCE in phpMyAdmin for an existing v2 database.
USE smart_transport_system_v2;

ALTER TABLE vehicles
    ADD COLUMN balance DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    ADD COLUMN route_crossings INT NOT NULL DEFAULT 0;

ALTER TABLE transactions
    ADD COLUMN payment_status VARCHAR(20) NOT NULL DEFAULT 'Paid';

ALTER TABLE fuel_transactions
    ADD COLUMN vehicle_number VARCHAR(50) NULL AFTER id;

ALTER TABLE transactions
    ADD INDEX idx_vehicle_type_status (vehicle_number, transaction_type, payment_status);

-- Existing fuel records did not store a vehicle number, so they cannot be
-- assigned to a vehicle automatically. New fuel bills will require one.

-- Rebuild crossing totals from previously recorded toll transactions.
UPDATE vehicles v SET route_crossings = (SELECT COUNT(*) FROM toll_transactions t WHERE t.vehicle_number = v.vehicle_number);
-- In the original v2 workflow, fuel.php generated a bill but did not collect
-- payment, so mark those old fuel transaction rows as unpaid.
UPDATE transactions SET payment_status = 'Unpaid' WHERE transaction_type = 'Fuel';
