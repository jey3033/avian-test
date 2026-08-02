# Manufacturing Dashboard

A Laravel 12 application for monitoring manufacturing production. This project provides REST API endpoints and a dashboard displaying production KPIs, machine performance, work order status, and production trends.

## Tech Stack

* Laravel 12
* PHP 8.3
* Nginx
* MariaDB
* Tailwind CSS
* jQuery
* Chart.js
* Docker & Docker Compose

---

# Requirements

* Docker Desktop
* Docker Compose

---

# Running the Application

1. Clone the repository.

2. Copy the environment file.

```bash
cp .env.example .env
```

3. Start the containers.

```bash
docker compose up -d --build
```

4. Generate the Laravel application key.

```bash
docker compose exec app php artisan key:generate
```

5. Run database migrations.

```bash
docker compose exec app php artisan migrate
docker compose exec -T mariadb mysql -u production -p production manufacturing_test < database/dataset.sql
```

6. Access the application.

```
http://localhost:8000
```

---

# Environment Configuration

The application uses the following database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=mariadb
DB_PORT=3306
DB_DATABASE=manufacturing_test
DB_USERNAME=production
DB_PASSWORD=production
```

---

# Frontend Assets

Frontend assets have already been built and are included in the project.

If modifications are made to the frontend:

```bash
npm install
npm run build
```

For development:

```bash
npm run dev
```

---

# Application URL

Dashboard

```
http://localhost:8000
```

---

# API Endpoints

## Dashboard

### Get Dashboard Summary

Returns summary KPI, production trends, work order status breakdown, and top 10 machine performance.

| Method | Endpoint         |
| ------ | ---------------- |
| GET    | `/api/dashboard` |

---

## Machine

### Get Machine Detail

Returns production statistics for a specific machine.

| Method | Endpoint                      |
| ------ | ----------------------------- |
| GET    | `/api/dashboard/machine/{id}` |

**Path Parameter**

| Name | Type    | Description                                    |
| ---- | ------- | ---------------------------------------------- |
| id   | Machine | Machine model identifier (Route Model Binding) |

**Response**

* Machine Name
* Total Work Orders
* Total Good Qty
* Total Reject Qty
* Total Downtime (minutes)
* Average Achievement

---

## Production Orders

### Get Production Orders

Returns paginated production orders with filtering and sorting support.

| Method | Endpoint                 |
| ------ | ------------------------ |
| GET    | `/api/production-orders` |

### Query Parameters

| Parameter | Description                                       | Default   |
| --------- | ------------------------------------------------- | --------- |
| page      | Current page                                      | 1         |
| per_page  | Number of records per page                        | 10        |
| filter    | Search by Work Order, Status, Product, or Machine | -         |
| order     | Sort column                                       | wo_number |
| sort      | asc / desc                                        | asc       |

**Response**

* Work Order Number
* Product Name
* Machine Name
* Status
* Planned Start
* Planned Finish
* Pagination Metadata

---

## Production Result

### End Production Order

Marks a running work order as finished and creates a production result.

| Method | Endpoint                  |
| ------ | ------------------------- |
| POST   | `/api/production-results` |

### Request Body

| Field         | Type     | Required |
| ------------- | -------- | -------- |
| wo_number     | string   | ✓        |
| good_qty      | integer  | ✓        |
| reject_qty    | integer  | ✓        |
| actual_start  | datetime | ✓        |
| actual_finish | datetime | ✓        |

### Validation Rules

* Work Order must exist.
* Work Order status must be **running**.
* Good Qty must be greater than or equal to 0.
* Reject Qty must be greater than or equal to 0.
* Actual Start cannot exceed today's date.
* Actual Finish cannot exceed today's date.
* Actual Finish must be after or equal to Actual Start.

### Success Response

```json
{
    "message": "Production order ended successfully."
}
```

---

# Docker Services

| Service | Port |
| ------- | ---- |
| Nginx   | 8000 |
| MariaDB | 3306 |

---

# Project Structure

```
app/
resources/
routes/
database/
sql/
docker/
docker-compose.yml
Dockerfile
README.md
```

# SQL Solutions

The SQL queries developed for the assessment are included in:

```text
/sql/avian_test_answer.sql
```

The file contains the solutions for:

* Soal 1 – Product Work Order Summary
* Soal 2 – Product Achievement Report
* Soal 3 – Machine Performance Ranking
* Soal 4 – Daily Production Summary (Recursive CTE)

