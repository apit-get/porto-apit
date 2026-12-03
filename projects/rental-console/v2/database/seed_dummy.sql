-- Tarif contoh development untuk Rental Console V2.
-- Import setelah schema.sql. Harga: Rp5.000/jam dan Rp60.000/blok 24 jam.
USE rental_console;
INSERT INTO rate_cards (console_type_id,hourly_rate,daily_rate,late_hourly_rate,deposit_amount,effective_from,effective_until,is_active)
SELECT ct.id,5000.00,60000.00,5000.00,100000.00,CURDATE(),NULL,1
FROM console_types ct
WHERE ct.type_name IN ('PlayStation 4','PlayStation 5','Xbox Series X','Xbox Series S','Nintendo Switch','ROG Ally','Legion Go','PSP')
AND NOT EXISTS (
 SELECT 1 FROM rate_cards rc WHERE rc.console_type_id=ct.id AND rc.is_active=1
 AND rc.effective_from<=CURDATE() AND (rc.effective_until IS NULL OR rc.effective_until>=CURDATE())
);
