# Car Rental

A car rental website with a customer side and an admin panel. I built it as a college project with CodeIgniter 3 and Bootstrap. The interface is in Indonesian.

![Home page with a list of cars and their daily prices](./docs/home.webp)

## What it does

**Customers** can:

- browse cars and see the details of each one
- create an account and log in
- book a car by choosing the rental and return dates
- upload proof of payment, or cancel a booking

**Admins** can:

- add, edit and delete cars, customers and admin accounts
- check proof of payment and confirm it
- record when a car is returned and close the rental

## Built with

PHP, CodeIgniter 3.1.13, MySQL and Bootstrap.

## Run it locally

1. Install XAMPP or something similar with Apache, PHP 8.1 or older, and MySQL. Newer PHP versions show warnings that break the pages. I recommend Windows, because some file names in the code don't match in upper and lower case.
2. Clone the project into your web folder as `CI_rental`:

   ```bash
   git clone https://github.com/arifbudisuryono/rental_mobil.git CI_rental
   ```

3. Create a MySQL database named `db_rental` and import `database/db_rental.sql`. It creates empty tables.
4. If your setup is different, change the login in `application/config/database.php` and `base_url` in `application/config/config.php`.
5. Create the first admin. Get a password hash with this command, using your own password:

   ```bash
   php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"
   ```

   Then run this in the database, with your own email and the hash:

   ```sql
   INSERT INTO admin (nama_admin, email, password) VALUES ('Admin', 'you@example.com', 'the-hash');
   ```

6. Open `http://localhost/CI_rental/customer/dashboard` for the customer side, or `http://localhost/CI_rental/admin` for the admin login.

### Updating an older copy

Passwords are now longer than before. If you already have a database, run this **before** using the new code, or logins can stop working:

```sql
ALTER TABLE customer MODIFY password VARCHAR(255) NOT NULL;
ALTER TABLE admin MODIFY password VARCHAR(255) NOT NULL;
```

Old accounts keep their passwords. Each one switches to the new format the next time its owner logs in.

## Status

This is a learning project and is not ready for real customers. It still needs protection against forged requests (CSRF) and escaping of text that users type in.
