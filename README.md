# MeterProof
## Install (XAMPP, PHP 8+)
1. Copy the `meterproof` folder to `C:\xampp\htdocs\`.
2. Start Apache and MySQL.
3. In phpMyAdmin, Import `database/meterproof_db.sql`.
4. In a terminal inside the folder: `C:\xampp\php\php.exe database\seed.php`
5. Open http://localhost/meterproof/

MySQL settings are in `config/db.php`. Bootstrap loads from a CDN, so styling needs internet.

## Demo accounts (demonstration data only)
- manager1@meterproof.test, manager2@meterproof.test: `Manager@123`
- resident1@meterproof.test to resident10@meterproof.test: `Resident@123`

## Features
Login with roles; apartment, resident and meter management; photo readings with approve/reject; bill generation and mark paid; disputes with responses; consumption charts; CSRF, prepared statements, protected photos.

## Known gaps
- Site photographs are not included (see `assets/images/SOURCES.md`).
- Seeded readings have no evidence photos; new readings require one.
- No editing/deleting of residents or meters (only meter price). No `admin/` folder: the manager is the administrator.
- Reassigning an apartment shows the new resident its earlier bills.
