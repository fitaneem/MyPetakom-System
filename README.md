# MyPetakom System: Event Module

MyPetakom is a web system for managing a student association's membership, events and merit. It was built by a team of four for the Web Engineering course at UMPSA in 2025.

This repository contains **my part, the event module**. My teammates' modules are not included.

![Event list](screenshots/events.png)
![QR code page](screenshots/qr-code.png)

## Features

- Create events, choosing the location on a map and uploading an approval letter
- View all events, and postpone, cancel or delete them without reloading the page
- Generate a QR code for each event
- Register committee members and view the list
- Submit merit applications and view their status
- Event Advisor dashboard with event totals and upcoming events

## Built with

PHP, MySQL, HTML, CSS, JavaScript, Leaflet (map), Chart.js (chart) and PHP QR Code (QR images)

## Run it locally

1. Install XAMPP and start Apache and MySQL.
2. Copy this folder into `htdocs` and name it `MyPetakom-System`.
3. Open `http://localhost/phpmyadmin`, choose **Import**, and select `database.sql`.
4. Open `http://localhost/MyPetakom-System/`.
5. If QR codes don't appear, enable `extension=gd` in `php.ini` and restart Apache.

The merit form is at `/merit_application.php`. Login was a teammate's module, so `index.php` starts a demo session instead. All sample data is made up.

## Known limitations

- The Update button opens a blank form; editing an event is not finished.
- QR codes point to an event details page that is not in this repository.
- The monthly chart on the dashboard uses sample numbers.
- The event chosen when registering a committee member is not saved yet.
- This is a course project for local use. It has no access control or upload checks, so it should not be put online.

## Credits

Event module by Nur Fitrah Tasnim Jamaluddin. The full system was built together with three teammates.

QR codes use the [PHP QR Code](http://phpqrcode.sourceforge.net/) library. Its licence is in `phpqrcode/LICENSE`.
