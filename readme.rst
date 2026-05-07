###################
What is CodeIgniter
###################

CodeIgniter is an Application Development Framework - a toolkit - for people
who build web sites using PHP. Its goal is to enable you to develop projects
much faster than you could if you were writing code from scratch, by providing
a rich set of libraries for commonly needed tasks, as well as a simple
interface and logical structure to access these libraries. CodeIgniter lets
you creatively focus on your project by minimizing the amount of code needed
for a given task.

*******************
Release Information
*******************

This repo contains in-development code for future releases. To download the
latest stable release please visit the `CodeIgniter Downloads
<https://codeigniter.com/download>`_ page.

**************************
Changelog and New Features
**************************

You can find a list of all changes for each release in the `user
guide change log <https://github.com/bcit-ci/CodeIgniter/blob/develop/user_guide_src/source/changelog.rst>`_.

*******************
Server Requirements
*******************

PHP version 5.6 or newer is recommended.

It should work on 5.3.7 as well, but we strongly advise you NOT to run
such old versions of PHP, because of potential security and performance
issues, as well as missing features.

************
Installation
************

Please see the `installation section <https://codeigniter.com/userguide3/installation/index.html>`_
of the CodeIgniter User Guide.

*******
License
*******

Please see the `license
agreement <https://github.com/bcit-ci/CodeIgniter/blob/develop/user_guide_src/source/license.rst>`_.

*********
Resources
*********

-  `User Guide <https://codeigniter.com/docs>`_
-  `Contributing Guide <https://github.com/bcit-ci/CodeIgniter/blob/develop/contributing.md>`_
-  `Language File Translations <https://github.com/bcit-ci/codeigniter3-translations>`_
-  `Community Forums <http://forum.codeigniter.com/>`_
-  `Community Wiki <https://github.com/bcit-ci/CodeIgniter/wiki>`_
-  `Community Slack Channel <https://codeigniterchat.slack.com>`_

Report security issues to our `Security Panel <mailto:security@codeigniter.com>`_
or via our `page on HackerOne <https://hackerone.com/codeigniter>`_, thank you.

***************
Acknowledgement
***************

SYNCHRONISASI PEMBAYARAN (LOCAL ADMIN)
-------------------------------------

- Terdapat endpoint admin untuk _sinkronisasi pembayaran_ yang memperbaiki
  status pesanan berdasarkan log pembayaran (`pembayaran_log`). Lokasi:
  `Laporan::sinkronisasi_pembayaran`.

- Cara menjalankan manual (web): buka halaman `Laporan` sebagai admin dan klik
  tombol **Sinkronisasi Pembayaran**. Konfirmasi akan menjalankan proses.

- Cara menjalankan lewat CLI (mis. cron): jalankan perintah berikut di server
  project root:

  php index.php Laporan sinkronisasi_pembayaran

  Metode CLI akan mengeksekusi sinkronisasi tanpa membutuhkan POST.

- Menjalankan migration (CI Migrations)

  Jika Anda ingin menjalankan migration yang telah ditambahkan (`001_add_pembayaran_log_and_tanggal_pesanan`), ada dua cara:

  1. Jalankan controller migration via CLI (aman):

     php index.php Dev_migration run

     (controller ini hanya menerima CLI atau permintaan dari admin login)

  2. Atau gunakan sistem migration CodeIgniter jika Anda punya runner.

  Migration memastikan tabel `pembayaran_log` dan kolom `pesanan.tanggal` dibuat.

- Cron (contoh): jalankan sinkronisasi setiap malam jam 02:00 (Linux):

  0 2 * * * cd /path/to/project && /usr/bin/php index.php Laporan sinkronisasi_pembayaran >> /var/log/final_resi_sync.log 2>&1

- Windows Scheduled Task (contoh):

  1) Gunakan skrip PowerShell yang disediakan di `scripts\sync_payments.ps1`.
     Jalankan manual untuk test:

       powershell -ExecutionPolicy Bypass -File "C:\path\to\project\scripts\sync_payments.ps1" -PhpPath "C:\xampp\php\php.exe"

  2) Untuk membuat scheduled task otomatis (setiap hari jam 02:00), jalankan skrip:

       powershell -ExecutionPolicy Bypass -File "C:\path\to\project\scripts\create_schtask.ps1" -ProjectPath "C:\path\to\project" -Time "02:00" -TaskName "FinalResi-SyncPayment"

  3) Skrip akan mencari `php.exe` pada PATH dan juga pada beberapa lokasi umum (mis. `C:\xampp\php\php.exe`). Log hasil sinkron disimpan di `scripts\logs\sync_YYYYMMDD.log`.

- Catatan: migration dan sinkronisasi dapat mengubah data, mohon backup database sebelum menjalankan di produksi.


The CodeIgniter team would like to thank EllisLab, all the
contributors to the CodeIgniter project and you, the CodeIgniter user.
