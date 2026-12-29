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

The database file is not in this repository, so you need to create the tables yourself.

1. Install XAMPP or something similar with Apache, PHP and MySQL. I recommend Windows, because some file names in the code don't match in upper and lower case.
2. Clone the project into your web folder as `CI_rental`:

   ```bash
   git clone https://github.com/arifbudisuryono/rental_mobil.git CI_rental
   ```

3. Create a MySQL database named `db_rental` with the tables below.
4. If your setup is different, change the login in `application/config/database.php` and `base_url` in `application/config/config.php`.
5. Open `http://localhost/CI_rental/customer/dashboard` for the customer side, or `http://localhost/CI_rental/admin` for the admin login.

<details>
<summary>Tables and columns</summary>

| Table | Columns |
| --- | --- |
| `mobil` (cars) | `id_mobil`, `nama_mobil`, `tahun_mobil`, `kapasitas_mobil`, `harga_mobil`, `warna_mobil`, `bbm_mobil`, `plat_no_mobil`, `ac_mobil`, `media_player_mobil`, `denda_mobil`, `foto_mobil`, `status_mobil`, `created_mobil` |
| `customer` | `id_customer`, `nama_customer`, `username`, `password`, `email`, `alamat`, `jns_kelamin`, `no_tlp`, `no_ktp`, `foto`, `role_id` |
| `admin` | `id_admin`, `nama_admin`, `email`, `password`, `foto` |
| `transaksi` (rentals) | `id_rental`, `id_customer`, `id_mobil`, `tgl_rental`, `tgl_kembali`, `tgl_pengembalian`, `harga_mobil`, `denda_mobil`, `status_rental`, `status_pengembalian`, `status_pembayaran`, `bukti_pembayaran` |

The first column of each table is its auto-increment primary key. `tgl_pengembalian` must be text, because it holds `-` until the car comes back.

</details>

## Status

This is a learning project and is not ready for real customers. Before that, it would need stronger password storage, access checks on the admin pages and safer database queries.
