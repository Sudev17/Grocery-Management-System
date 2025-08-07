<?php
// This PHP code will handle the form submission and database interaction.
// It must be placed at the top of the file to run before the HTML is sent.

$servername = "localhost";
$username = "root";
$password = "pin/18418a4";
$dbname = "grocery_db"; // Replace with your actual database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables for results display
$results_html = "";
$error_message = "";

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $query_type = $_POST['query'];
    $sql = "";

    // PHP switch statement to select the correct SQL query
    switch ($query_type) {
        case "1":
            $sql = "SELECT * FROM Sales WHERE Sale_Date BETWEEN '2019-01-05' AND '2019-01-07'";
            break;
        case "2":
            $sql = "SELECT * FROM Sales ORDER BY Total_Sales_Amount DESC";
            break;
        case "3":
            $sql = "SELECT Sale_Date, MAX(Total_Sales_Amount) AS MaxTotalAmount FROM Sales";
            break;
        case "4":
            $sql = "SELECT Category1, Category2, AVG(Total_Sales_Amount) AS AvgSales FROM Sales GROUP BY Category1, Category2";
            break;
        case "5":
            $sql = "SELECT SUM(Total_Sales_Amount) AS TotalAmount FROM Sales WHERE YEAR(Sale_Date) = 2013 AND MONTH(Sale_Date) = 1";
            break;
        case "6":
            $sql = "SELECT * FROM Payment WHERE Pay_Date >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)";
            break;
        case "7":
            $sql = "SELECT * FROM Customer";
            break;
        case "8":
            $sql = "SELECT s.Item_ID, s.Quantity, g.Item_Type, g.Plate FROM Stock s INNER JOIN Grocery g ON s.Item_ID = g.Item_ID ORDER BY s.Item_ID";
            break;
        case "9":
            $sql = "SELECT * FROM Payment WHERE Cust_ID = 1";
            break;
        case "10":
            $sql = "SELECT * FROM Sales WHERE Cust_ID = 1";
            break;
        default:
            $error_message = "Invalid query selected.";
            break;
    }

    if (!empty($sql)) {
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $results_html .= "<table class='results-table'>";
            // Get column headers
            $results_html .= "<thead><tr>";
            $row = $result->fetch_assoc();
            foreach ($row as $column => $value) {
                $results_html .= "<th>" . htmlspecialchars($column) . "</th>";
            }
            $results_html .= "</tr></thead>";
            
            // Go back to the beginning of the result set to display data
            $result->data_seek(0);
            
            $results_html .= "<tbody>";
            while($row = $result->fetch_assoc()) {
                $results_html .= "<tr>";
                foreach ($row as $column => $value) {
                    $results_html .= "<td>" . htmlspecialchars($value) . "</td>";
                }
                $results_html .= "</tr>";
            }
            $results_html .= "</tbody>";
            $results_html .= "</table>";
        } else {
            $results_html = "<div class='no-results'>No results found for your query.</div>";
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grocery Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* ---------------------------------- */
        /* GLOBAL & THEME STYLES */
        /* ---------------------------------- */
        :root {
            --primary-color: #007bff; /* Vibrant Blue */
            --primary-light: #e6f2ff; /* Light Blue for background */
            --secondary-color: #6c757d; /* Subtle gray */
            --bg-color: #f8f9fa;
            --card-bg: #ffffff;
            --text-color: #343a40;
            --subtle-text: #6c757d;
            --border-color: #e9ecef;
            --shadow-light: 0 4px 15px rgba(0,0,0,0.05);
            --shadow-hover: 0 8px 25px rgba(0,0,0,0.15);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            padding: 50px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--text-color);
            min-height: 100vh;
            box-sizing: border-box;
        }

        /* ---------------------------------- */
        /* HEADER SECTION */
        /* ---------------------------------- */
        .header-section {
            text-align: center;
            margin-bottom: 50px;
        }

        h1 {
            font-size: 3.5rem;
            margin-bottom: 10px;
            color: var(--primary-color);
            font-weight: 700;
            letter-spacing: -1px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
        }

        .subtitle {
            font-size: 1.25rem;
            color: var(--subtle-text);
            max-width: 800px;
            line-height: 1.6;
        }

        /* ---------------------------------- */
        /* FORM & GRID LAYOUT */
        /* ---------------------------------- */
        .query-form {
            max-width: 1200px;
            width: 100%;
            animation: fadeIn 1s ease-out;
        }
        
        .query-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        /* ---------------------------------- */
        /* QUERY MODULE CARDS */
        /* ---------------------------------- */
        .query-card {
            background-color: var(--card-bg);
            border: 2px solid transparent;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            padding: 30px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            display: flex;
            flex-direction: column;
        }
        
        .query-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        input[type="radio"] {
            display: none;
        }
        
        input[type="radio"]:checked + .query-card {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 5px var(--primary-light), var(--shadow-hover);
            transform: scale(1.02);
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-right: 20px;
            background-color: var(--primary-light);
            padding: 15px;
            border-radius: 12px;
            line-height: 1;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-color);
        }
        
        .card-description {
            font-size: 1rem;
            color: var(--subtle-text);
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .card-details {
            margin-top: auto; /* Push to the bottom */
            padding-top: 20px;
            border-top: 1px dashed var(--border-color);
            font-size: 0.9rem;
            color: var(--subtle-text);
        }

        /* ---------------------------------- */
        /* SUBMIT BUTTON */
        /* ---------------------------------- */
        .submit-button {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: #fff;
            padding: 18px 50px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: block;
            margin: 0 auto;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .submit-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .submit-button:active {
            transform: translateY(0);
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        
        /* ---------------------------------- */
        /* KEYFRAME ANIMATIONS */
        /* ---------------------------------- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ---------------------------------- */
        /* RESULTS STYLES */
        /* ---------------------------------- */
        .results-container {
            margin-top: 50px;
            width: 100%;
            max-width: 1200px;
            background-color: var(--card-bg);
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            padding: 30px;
            animation: fadeIn 0.8s ease-out;
        }

        .results-container h2 {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            text-align: center;
        }
        
        .results-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1rem;
        }

        .results-table thead th {
            background-color: var(--primary-light);
            color: var(--primary-color);
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid var(--primary-color);
            font-weight: 600;
        }

        .results-table tbody td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .results-table tbody tr:last-child td {
            border-bottom: none;
        }

        .results-table tbody tr:hover {
            background-color: #f1f7ff;
        }
        
        .no-results {
            text-align: center;
            font-size: 1.2rem;
            color: var(--secondary-color);
            padding: 20px;
            background-color: var(--primary-light);
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="header-section">
        <h1>Grocery Management System</h1>
        <p class="subtitle">Select a query below to gain valuable insights and manage your grocery data with ease and precision.</p>
    </div>
    
    <form action="" method="post" class="query-form">
        <div class="query-grid">
            <!-- Query 1 -->
            <label>
                <input type="radio" name="query" value="1">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">📅</div>
                        <div class="card-title">Historical Sales Snapshot</div>
                    </div>
                    <div class="card-description">Retrieve a complete list of all sales transactions that occurred within a specific, detailed three-day window.</div>
                    <div class="card-details">
                        **Action:** Get all sales data. <br>
                        **Period:** January 5th to January 7th, 2019.
                    </div>
                </div>
            </label>

            <!-- Query 2 -->
            <label>
                <input type="radio" name="query" value="2">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">📊</div>
                        <div class="card-title">Revenue Leaderboard</div>
                    </div>
                    <div class="card-description">View your top-performing sales by sorting all transactions from the highest total amount to the lowest.</div>
                    <div class="card-details">
                        **Action:** Sort all transactions. <br>
                        **Order:** Descending by total sales amount.
                    </div>
                </div>
            </label>

            <!-- Query 3 -->
            <label>
                <input type="radio" name="query" value="3">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">🏆</div>
                        <div class="card-title">Peak Performance Day</div>
                    </div>
                    <div class="card-description">Pinpoint the single date that generated the maximum total sales, identifying your most successful day.</div>
                    <div class="card-details">
                        **Action:** Find max sales day. <br>
                        **Metric:** Maximum total sales amount.
                    </div>
                </div>
            </label>

            <!-- Query 4 -->
            <label>
                <input type="radio" name="query" value="4">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">🧠</div>
                        <div class="card-title">Cross-Category Analysis</div>
                    </div>
                    <div class="card-description">Gain a deeper understanding of your inventory by calculating the average total sales for each combination of categories.</div>
                    <div class="card-details">
                        **Action:** Calculate average sales. <br>
                        **Grouping:** By cross category.
                    </div>
                </div>
            </label>

            <!-- Query 5 -->
            <label>
                <input type="radio" name="query" value="5">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">💰</div>
                        <div class="card-title">Monthly Revenue Summary</div>
                    </div>
                    <div class="card-description">Get a full financial overview of a specific month by displaying the aggregated total amount for all items purchased.</div>
                    <div class="card-details">
                        **Action:** Display total amount. <br>
                        **Period:** January 2013.
                    </div>
                </div>
            </label>

            <!-- Query 6 -->
            <label>
                <input type="radio" name="query" value="6">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">⏳</div>
                        <div class="card-title">Recent Payment History</div>
                    </div>
                    <div class="card-description">Access a concise history of purchase payments, providing a quick look at your cash flow over the last quarter.</div>
                    <div class="card-details">
                        **Action:** Display payment data. <br>
                        **Period:** Last 3 months.
                    </div>
                </div>
            </label>
            
            <!-- Query 7 (New) -->
            <label>
                <input type="radio" name="query" value="7">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">🧑‍🤝‍🧑</div>
                        <div class="card-title">Customer Directory</div>
                    </div>
                    <div class="card-description">Access the complete directory of all registered customers in your database.</div>
                    <div class="card-details">
                        **Action:** Get all customer data. <br>
                        **Details:** Customer ID, Name, Mobile, Email.
                    </div>
                </div>
            </label>
            
            <!-- Query 8 (New) -->
            <label>
                <input type="radio" name="query" value="8">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">📦</div>
                        <div class="card-title">Current Inventory Report</div>
                    </div>
                    <div class="card-description">View the current stock levels for all grocery items, linked with their type and plate information.</div>
                    <div class="card-details">
                        **Action:** Join Stock and Grocery tables. <br>
                        **Details:** Item ID, Quantity, Item Type, Plate.
                    </div>
                </div>
            </label>
            
            <!-- Query 9 (New) -->
            <label>
                <input type="radio" name="query" value="9">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">💳</div>
                        <div class="card-title">Payments by Customer</div>
                    </div>
                    <div class="card-description">Retrieve all payment records for a specific customer. This is currently hardcoded for Customer ID 1.</div>
                    <div class="card-details">
                        **Action:** Filter Payment table. <br>
                        **Constraint:** Cust_ID = 1.
                    </div>
                </div>
            </label>
            
            <!-- Query 10 (New) -->
            <label>
                <input type="radio" name="query" value="10">
                <div class="query-card">
                    <div class="card-header">
                        <div class="card-icon">🛒</div>
                        <div class="card-title">Sales by Customer</div>
                    </div>
                    <div class="card-description">Find all sales transactions associated with a particular customer. This is currently hardcoded for Customer ID 1.</div>
                    <div class="card-details">
                        **Action:** Filter Sales table. <br>
                        **Constraint:** Cust_ID = 1.
                    </div>
                </div>
            </label>

        </div>
        
        <button type="submit" class="submit-button">Run Selected Query</button>
    </form>
    
    <!-- This is where the results will be displayed -->
    <?php if (!empty($results_html)): ?>
    <div class="results-container">
        <h2>Query Results</h2>
        <?php echo $results_html; ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
    <div class="results-container">
        <div class="no-results"><?php echo $error_message; ?></div>
    </div>
    <?php endif; ?>
</body>
</html>
