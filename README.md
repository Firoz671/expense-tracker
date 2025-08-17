# মাসিক আয়-ব্যয়ের হিসাব (Monthly Income-Expense Tracker)

A simple, clean, and efficient web application for tracking personal monthly income and expenses. Built with PHP and MySQL, this tool helps users manage their finances by providing a clear overview of their cash flow, with features to add, view, delete transactions, and download monthly reports.

![alt text](image.png)

---

## ✨ Features

-   **Dashboard View:** Get a quick summary of total income, expenses, and savings for any selected month.
-   **Add Transactions:** Easily add new income and expense records with details like source/description, amount, and date.
-   **Transaction History:** View detailed, categorized lists of all incomes and expenses for the selected month.
-   **Delete Records:** Remove any specific transaction with a confirmation prompt to prevent accidental deletion.
-   **Monthly Navigation:** Quickly switch between different months to review past financial data.
-   **PDF Invoice Generation:** Download a professional PDF invoice for any month, summarizing all transactions.
-   **Modern UI:** A clean, professional, and responsive user interface built with Tailwind CSS.

---

## 🛠️ Tech Stack

-   **Frontend:** HTML, Tailwind CSS, JavaScript
-   **Backend:** PHP
-   **Database:** MySQL
-   **PDF Generation:** jsPDF, jsPDF-AutoTable

---

## 📦 Database Schema

The application uses a MySQL database with two main tables: `incomes` and `expenses`.

### `incomes` Table

Stores all records of income.

```sql
CREATE TABLE `incomes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `source` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `received_date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### `expenses` Table

Stores all records of expenses.

```sql
CREATE TABLE `expenses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `description` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## 🚀 Setup and Installation (using XAMPP)

Follow these steps to run the project on your local machine.

### Prerequisites

-   [XAMPP](https://www.apachefriends.org/index.html) installed on your computer.

### Step-by-Step Guide

1.  **Download or Clone the Repository**
    ```bash
    git clone [https://github.com/firoz671/expense-tracker.git](https://github.com/firoz671/expense-tracker.git)
    ```
    Or download the ZIP file and extract it.

2.  **Place Project in `htdocs`**
    Copy the entire project folder and paste it inside the `htdocs` directory in your XAMPP installation folder.
    -   Example path on Windows: `C:\xampp\htdocs\expense-tracker`

3.  **Start XAMPP**
    Open the XAMPP Control Panel and start the **Apache** and **MySQL** services.

4.  **Create the Database**
    -   Open your web browser and go to `http://localhost/phpmyadmin`.
    -   Click on the **Databases** tab.
    -   In the "Create database" field, enter `expense_tracker_db` and click **Create**.

5.  **Import the Tables**
    -   After creating the database, select it from the left sidebar.
    -   Click on the **SQL** tab.
    -   Copy the entire SQL code from the [Database Schema](#-database-schema) section above.
    -   Paste the code into the SQL query box and click the **Go** button. This will create the `incomes` and `expenses` tables.

6.  **Run the Application**
    You are all set! Open your browser and navigate to:
    ```
    http://localhost/expense-tracker/
    ```
  

---

## Usage

-   **Add Income/Expense:** Use the forms on the left to add your financial records.
-   **Select a Month:** Click on a month from the list to view its details.
-   **Delete a Record:** Click the trash icon next to any record to delete it.
-   **Download Report:** Once a month is selected, click the "Download Invoice" button to get a PDF report.

---

## 🤝 Contributing

Contributions are welcome! If you have suggestions for improvements or find any bugs, please feel free to open an issue or create a pull request.

1.  Fork the Project
2.  Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3.  Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4.  Push to the Branch (`git push origin feature/AmazingFeature`)
5.  Open a Pull Request

---
