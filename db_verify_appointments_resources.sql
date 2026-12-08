/* SafeDeal - Verification Queries
   Run these manually in MySQL CLI after deployment.
*/

-- 1) Appointments structural check
DESCRIBE appointments;

-- 2) Categories structure check
SHOW CREATE TABLE appointment_categories;

-- 3) Resources structure + indexes / keys
SHOW CREATE TABLE resources;

-- (Optional) Confirm indexes on appointments
SHOW INDEX FROM appointments;

-- (Optional) Confirm foreign key constraints presence for appointments
SELECT
  rc.constraint_name,
  kcu.table_name,
  kcu.column_name,
  rc.referenced_table_name,
  kcu2.column_name AS referenced_column_name
FROM information_schema.referential_constraints rc
JOIN information_schema.key_column_usage kcu
  ON rc.constraint_schema = kcu.table_schema
 AND rc.constraint_name = kcu.constraint_name
JOIN information_schema.key_column_usage kcu2
  ON rc.constraint_schema = kcu2.table_schema
 AND rc.unique_constraint_name = kcu2.constraint_name
WHERE rc.constraint_schema = DATABASE()
  AND rc.table_name = 'appointments';

