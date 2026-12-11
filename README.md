# PhosRoom
📌 About the Project

PhosRoom is a web-based room and space reservation management application developed for OCP Group, designed to support the activities of its Industrial Competence Center.

The application aims to centralize and simplify the management of the center's spaces by providing a digital platform for organizing room reservations and managing availability.

It helps streamline reservation operations, improve space utilization, and facilitate the overall management of the center's resources.

🎯 Main Objectives

Centralize room and space reservation management.

Facilitate the organization and tracking of reservations.

Manage room availability.

Simplify the management of the center's spaces.

Provide a centralized platform for reservation-related operations.

🛠️ Technologies

## 📌 Project Structure

```text
PhosRoom/
├── app/
│   ├── Helpers/
│   ├── Http/
│   ├── Models/
│   ├── Providers/
│   ├── Services/
│   └── ...
├── bootstrap/
├── config/
├── database/
├── databaseCode/
│   └── phosroom.sql
├── lang/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── artisan
├── composer.json
├── package.json
└── README.md
```

## 🛠️ Technologies

- **Backend:** PHP / Laravel
- **Database:** MySQL
- **Frontend:** JavaScript, CSS, HTML
- **Dependency Management:** Composer and npm

## ⚙️ Installation

### 1. Clone the repository

```bash
git clone https://github.com/widad310/PhosRoom.git
cd PhosRoom
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Configure environment variables

Create your `.env` file:

```bash
cp .env.example .env
```

Configure your database connection in `.env`.

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Set up the database

Create a MySQL database and configure its credentials in `.env`.

To use Laravel migrations:

```bash
php artisan migrate
```

Alternatively, you can import the SQL file located at:

```text
databaseCode/phosroom.sql
```

### 7. Build frontend assets

```bash
npm run build
```

### 8. Run the application

```bash
php artisan serve
```

Open your browser at:

```text
http://127.0.0.1:8000
```

## 🚀 Development

To run the frontend development server:

```bash
npm run dev
```

## 📁 Database

The repository includes a SQL database file in the `databaseCode/` directory.

## 👩‍💻 Author

**Widad Laassibi**

GitHub: [@widad310](https://github.com/widad310)

---

*This project is developed as part of a software development project.*
