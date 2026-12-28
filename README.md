# Medical store website

Needs PHP 8.2+ and Composer. Internet is needed for the first run.

- Windows: double-click `setup.bat`
- Mac/Linux: `sh setup.sh`

Open http://127.0.0.1:8000

- Store details: `$store` block in `routes/web.php`
- Pharmacist photo: replace `public/pharmacist.jpg`
- On a live server, point the web root to `public/`, set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
