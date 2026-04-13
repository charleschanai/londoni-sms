# LONDONI SMS — INSTALLATION GUIDE (Laravel 10)

## HATUA 1 — Vifaa Unavyohitaji
1. XAMPP: https://www.apachefriends.org
2. Composer: https://getcomposer.org/download/

## HATUA 2 — Sakinisha Laravel 10
Fungua CMD na andika:
    cd C:\xampp\htdocs
    composer create-project laravel/laravel:^10.0 londoni-sms

## HATUA 3 — Nakili Faili Zetu
Nakili YOTE kutoka ZIP hii kwenda C:\xampp\htdocs\londoni-sms\
Ukiulizwa "Replace?" → jibu YES kwa kila kitu.

## HATUA 4 — Tengeneza Database
1. Washa XAMPP (Apache + MySQL)
2. Fungua: http://localhost/phpmyadmin
3. Bonyeza "New" → jina: londoni_sms → Create

## HATUA 5 — Sanidi .env
    cd C:\xampp\htdocs\londoni-sms
    copy .env.example .env

Hakikisha .env ina:
    DB_DATABASE=londoni_sms
    DB_USERNAME=root
    DB_PASSWORD=

## HATUA 6 — Endesha Amri
    php artisan key:generate
    php artisan migrate
    php artisan db:seed
    php artisan storage:link

## HATUA 7 — Washa Server
    php artisan serve

Fungua browser: http://localhost:8000

## AKAUNTI ZA DEMO
| Role     | Email                              | Password     |
|----------|------------------------------------|--------------|
| Admin    | admin@londoni.ac.tz                | Admin@1234   |
| Teacher  | amina@londoni.ac.tz                | Teacher@1234 |
| Student  | zainab.juma@student.londoni.ac.tz  | Student@1234 |
| Parent   | parent@londoni.ac.tz               | Parent@1234  |
