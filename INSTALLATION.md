# Installation Guide

## Prerequisites
- XAMPP or similar web server
- PHP 7.4 or higher
- MySQL database

## Setup Instructions

1. Clone this repository to your web server directory
2. Create a MySQL database named `e_salsan`
3. Import the database structure from `database/e_salsan.sql`
4. Configure database connection in `config.php`
5. Create the following directories and set proper permissions:
   - `uploads/` (for file uploads)
   - `reports/` (for generated reports)
6. Install TCPDF library for PDF generation:
   - Download TCPDF from https://tcpdf.org/
   - Extract to `tcpdf/` directory

## Note
Large files (uploads, reports, TCPDF library) are excluded from this repository.
Please set them up manually according to your environment.