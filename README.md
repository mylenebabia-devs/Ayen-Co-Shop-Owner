# Ayen & Co. — Shop Owner Admin System
Final Examination of IT 314 - Fund. of Database System
A blush boutique themed PHP/MySQL inventory manager based on the structure of the Clear Eye Optical reference, using Ayen & Co. bag products.

## Install
1. Extract `Ayen-Co-Shop-Owner` to `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. In phpMyAdmin, choose Import and select `database.sql`. It creates **ayen_co_shop**, with `categories` and `products` tables. **Do not import into the existing `ayen_co` database**.
4. Visit `http://localhost/Ayen-Co-Shop-Owner/`.
5. The database login defaults to `root` with an empty password; change `config.php` if needed.

## Included
- Home / original My Story & Inspiration, owner photo, shop slogan.
- ST1–ST5 six-column non-card product tables; Add New Collection is only at the bottom of a subtopic.
- Customize > Edit / Delete, Deleted Items > Restore.
- Custom provided Home, Edit, and Delete icons.
- Original product photos, descriptive seed data, and 2-table MySQL schema.

Note: `database.sql` is intended for initial import; it avoids overwriting existing products of the same names when reimported. Existing databases with a different schema will need a separate migration.


## Latest boutique design update
- Original dark plum sidebar; white Home icon; improved hover/active states.
- Responsive featured-bag carousel on Home with navigation arrows, auto-advance, and reduced-motion support.
- Larger 116×116 product photos and balanced six-column management tables.
- Add and Edit persist to MySQL (`INSERT` / `UPDATE` via prepared PDO statements), Delete and Restore also use the database.
- Edit photo preview is centered and matches Add form.
- Professional footer includes the brand tagline and creator credit.
- Product display row numbers restart from 1 in every category; database keys remain unique internally.

**Existing database:** Do not re-import database.sql if you already have products saved. Keep your existing `ayen_co_shop` database. The SQL file is for fresh installs only.


## October design updates
- Home preserves the Ayen & Co. pink owner banner, followed by the three metrics, the three story cards, and a featured-bags carousel with two products per category.
- Products and Deleted Items use centered six-column tables. On narrower displays tables scroll horizontally rather than squeeze text into unreadably small cells.
- The database primary key IDs are preserved for reliable editing and restoration; visible product row numbers restart per category.
- Add/Edit still save via PDO to MySQL. No database migration is required when updating an existing installation.
