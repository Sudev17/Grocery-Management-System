# 🛒 Grocery Management System (GMS)

A database-driven web application developed using **PHP**, **MySQL**, **HTML**, and **CSS** to manage and monitor the core operations of a grocery store. This project is part of the **Database Management Systems Laboratory at **SDMCET, Dharwad**, developed by Sudev Basti.

---

## 📌 Project Overview

The **Grocery Management System (GMS)** streamlines everyday store operations by providing:
- **Query-based insights** into sales, stock, and customer activity.
- A **responsive, interactive UI** using modern CSS and layout.
- **Dynamic results rendering** from MySQL using PHP.

---

## 🎯 Functional Features

🔎 The system allows users to execute 10 predefined SQL queries, such as:

| Query No. | Description |
|-----------|-------------|
| 1 | View sales between `2019-01-05` and `2019-01-07` |
| 2 | Sort all sales in descending order by total amount |
| 3 | Find the date of highest sale |
| 4 | Calculate average sales per category pair |
| 5 | Display total January 2013 sales |
| 6 | View payments from last 3 months |
| 7 | List all registered customers |
| 8 | Join stock and grocery details |
| 9 | Show all payments for `Cust_ID = 1` |
| 10 | Show all sales for `Cust_ID = 1` |

---

## 🧱 Technologies Used

| Layer          | Technology             |
|----------------|------------------------|
| 💻 Frontend     | HTML5, CSS3 (Poppins Font, CSS Grid) |
| ⚙️ Backend      | PHP 8.x |
| 🛢️ Database     | MySQL (with XAMPP/WAMP) |
| 🖥️ Server       | Apache (via XAMPP) |
| 📚 Tools        | VS Code, phpMyAdmin |

---

## 📂 Project Structure
Grocery-Management-System/
├── index.php # Main application file (frontend + backend)
├── grocery_db.sql # SQL script to create and populate database
├── README.md
└── docs/
└── Grocery_management.docx # Project documentation/report







---

## ⚙️ How to Run the Project Locally

### 📦 Requirements
- XAMPP or WAMP installed
- MySQL & Apache running
- PHP 8.x (comes with XAMPP)

### 🧪 Steps

1. 🔄 **Copy Project Folder**
   - Place the `Grocery-Management-System/` folder inside:
     ```
     C:\xampp\htdocs\
     ```

2. ⚙️ **Start XAMPP**
   - Open XAMPP control panel
   - Start **Apache** and **MySQL**

3. 🛢️ **Create the Database**
   - Open **phpMyAdmin** at:  
     `http://localhost/phpmyadmin`
   - Create a new database: `grocery_db`
   - Import the file `grocery_db.sql` into it

4. 🌐 **Launch the App**
   - In browser, go to:  
     `http://localhost/Grocery-Management-System/index.php`
   - Select a query and click **Run Selected Query**


## 👨‍💻 Developers

| Name          | USN          | Role            |
|---------------|--------------|-----------------|
| **Sudev Basti** | 2SD22AI060   | Developer & UI |


Department of Artificial Intelligence & Machine Learning  
**SDM College of Engineering and Technology, Dharwad**  
**Academic Year:** 2023–24

---

## 📈 Future Enhancements (optional ideas)
- Add login and authentication using the `Login` table
- Enable dynamic filtering by Customer ID instead of hardcoded `Cust_ID = 1`
- Export query results to CSV/PDF
- Add admin dashboard and analytics charts

---

## 🛡️ License

This is a student academic project. You are free to use and modify it for educational or non-commercial purposes.


