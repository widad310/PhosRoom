# PhosRoom

📌 About the Project

PhosRoom is a coworking space reservation management platform developed in 2025 as part of an internship at OCP Group (Morocco) in the Systems and Development field.

The project aims to provide a digital solution for managing reservations within a coworking environment. It focuses on organizing the reservation process and supporting the management of shared workspaces through a centralized web application.

The application was developed using the Laravel framework, with a MySQL database for data management.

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
