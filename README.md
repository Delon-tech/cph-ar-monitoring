# CPH AR Monitoring System

Internal Accounts Receivable monitoring tool for **PT Catur Putraharmonis (CPH)**.  
Built for the finance and sales team to track invoices, payments, aging, and risk.

## Tech Stack

| Component       | Technology                        |
|-----------------|-----------------------------------|
| Framework       | Laravel 12 (PHP 8.2+)            |
| Database        | MySQL 8                           |
| Frontend        | Blade + Tailwind CSS via CDN      |
| Excel Import    | maatwebsite/excel + PhpSpreadsheet|
| Build Tool      | None (no npm/Vite required)       |

## Setup & Installation (Windows + XAMPP)

1. **Clone / extract** the project into `D:\Xampp\htdocs\cph-ar-system`

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Edit `.env` and set your MySQL credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cph_ar_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Create MySQL database**
   ```sql
   CREATE DATABASE cph_ar_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Start the server**
   ```bash
   php artisan serve
   ```

7. Open `http://localhost:8000` → Go to **Import Data** → Upload the Excel file.

## Features

- **Dashboard** — Summary cards, aging breakdown, risk distribution, top outstanding customers
- **Customer Management** — Search/filter by name, code, area, status, type
- **Invoice Tracking** — Multi-filter (aging, risk, status, branch, salesperson)
- **Payment Records** — Search by payment code, reference, invoice number
- **Excel Import** — Reads 3-sheet Excel files with full data validation
- **Data Exceptions** — Logs all import errors with categorized severity

## Business Logic

### Outstanding Formula
```
outstanding = amount - sum(valid payments)
```
If outstanding < 0, it is capped at 0.

### Aging Logic
Based on `due_date` relative to today:
| Condition          | Category    |
|--------------------|-------------|
| Future or today    | Current     |
| 1-30 days overdue  | 1-30 Days   |
| 31-60 days overdue | 31-60 Days  |
| 60+ days overdue   | 60+ Days    |
| No due date        | Unknown     |

### Risk Level
| Aging Category      | Risk   |
|---------------------|--------|
| Current             | Low    |
| 1-30 Days           | Medium |
| 31-60 Days / 60+    | High   |

### Status Calculation
Status is **always recalculated** from payment data (ignoring Excel status column):
- `outstanding <= 0` → **Paid**
- `totalPaid > 0 AND outstanding > 0` → **Partially Paid**
- `totalPaid == 0` → **Open**

## Assumptions Made

1. All monetary values are stored as integers (Rupiah, no decimals)
2. Import truncates all existing data before re-importing
3. Excel dates may be numeric serial numbers or string formats
4. Invoice status from Excel is ignored — always recalculated
5. Payment methods outside the valid list are set to null (not logged)
6. Only AMOUNT_NEGATIVE causes invoice row skip; other errors still import the row
7. For payments, ALL validation errors cause the row to be skipped

## Data Issues Found

The import system detects and logs the following data quality issues:

| Error Type              | Severity | Action         |
|-------------------------|----------|----------------|
| CUSTOMER_NOT_FOUND      | High     | Import w/o FK  |
| CUSTOMER_NULL           | High     | Import w/o FK  |
| DUPLICATE_INV_NO        | Medium   | Skip duplicate |
| DUPLICATE_PAY_ID        | Medium   | Skip duplicate |
| DUPLICATE_CUSTOMER_CODE | Medium   | Skip duplicate |
| AMOUNT_NEGATIVE         | High     | Skip row       |
| AMOUNT_ZERO             | Low      | Import (warn)  |
| AMOUNT_NULL             | High     | Skip (payment) |
| INVALID_DATE            | Medium   | Set null / Skip|
| DUE_DATE_NULL           | Low      | Import (warn)  |
| DUE_BEFORE_INV          | Medium   | Import (warn)  |
| ORPHAN_PAYMENT          | High     | Skip row       |
| INV_NULL                | High     | Skip row       |
| STATUS_NONSTANDARD      | Low      | Normalize      |

## Author

**Muh Agil Zakaria** — Senior Technical Test — PT CPH — March 2026
