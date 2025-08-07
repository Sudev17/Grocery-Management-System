-- Create the Customer table
CREATE TABLE Customer (
  Cust_ID INT PRIMARY KEY,
  Cust_Name VARCHAR(50) NOT NULL,
  Mobile_No CHAR(10) NOT NULL,
  Email VARCHAR(50)
);

-- Create the Login table
CREATE TABLE Login (
  Login_ID INT PRIMARY KEY,
  Cust_ID INT NOT NULL,
  Login_Username VARCHAR(50) NOT NULL,
  Login_Password VARCHAR(50) NOT NULL,
  FOREIGN KEY (Cust_ID) REFERENCES Customer(Cust_ID)
);

-- Create the Stock table
CREATE TABLE Stock (
  Item_ID INT PRIMARY KEY,
  SDate DATE NOT NULL,
  Quantity INT NOT NULL
);

-- Create the Grocery table
CREATE TABLE Grocery (
  Item_ID INT PRIMARY KEY,
  Cost_Per_Item DECIMAL(10,2) NOT NULL,
  Plate VARCHAR(50) NOT NULL,
  Item_Type VARCHAR(50) NOT NULL,
  Quantity INT NOT NULL,
  FOREIGN KEY (Item_ID) REFERENCES Stock(Item_ID)
);

-- Create the Payment table
CREATE TABLE Payment (
  Payment_ID INT PRIMARY KEY,
  Cust_ID INT NOT NULL,
  Mode_of_Payment VARCHAR(50) NOT NULL,
  Pay_Date DATE NOT NULL,
  FOREIGN KEY (Cust_ID) REFERENCES Customer(Cust_ID)
);

-- Create the Sales table
CREATE TABLE Sales (
  Sale_ID INT PRIMARY KEY,
  Cust_ID INT NOT NULL,
  Sale_Date DATE NOT NULL,
  Total_Sales_Amount DECIMAL(10, 2) NOT NULL,
  Category1 VARCHAR(50),
  Category2 VARCHAR(50),
  FOREIGN KEY (Cust_ID) REFERENCES Customer(Cust_ID)
);

-- Insert data into Customer table
INSERT INTO Customer (Cust_ID, Cust_Name, Mobile_No, Email) VALUES 
(1, 'John Doe', '1234567890', 'john.doe@email.com'),
(2, 'Jane Doe', '9876543210', 'jane.doe@email.com'),
(3, 'Alice Smith', '0123456789', 'alice.smith@email.com'),
(4, 'Bob Smith', '9087654321', 'bob.smith@email.com'),
(5, 'David Lee', '1122334455', 'david.lee@email.com');

-- Insert data into Login table
INSERT INTO Login (Login_ID, Cust_ID, Login_Username, Login_Password) VALUES 
(1, 1, 'johndoe', 'password123'),
(2, 2, 'janedoe', 'password456'),
(3, 3, 'alicesmith', 'password789'),
(4, 4, 'bobsmith', 'password012'),
(5, 5, 'davidlee', 'password345');

-- Insert data into Stock table
INSERT INTO Stock (Item_ID, SDate, Quantity) VALUES 
(1, '2023-12-01', 10),
(2, '2024-01-01', 20),
(3, '2024-02-01', 30),
(4, '2024-03-01', 40),
(5, '2024-04-01', 50);

-- Insert data into Grocery table
INSERT INTO Grocery (Item_ID, Cost_Per_Item, Plate, Item_Type, Quantity) VALUES 
(1, 2.50, 'Produce', 'Apples', 3),  
(2, 3.99, 'Dairy', 'Milk', 2),  
(3, 1.50, 'Bakery', 'Bread', 1),  
(4, 5.99, 'Meat', 'Chicken Breast', 1),  
(5, 2.99, 'Pantry', 'Pasta', 2);

-- Insert data into Payment table
INSERT INTO Payment (Payment_ID, Cust_ID, Mode_of_Payment, Pay_Date) VALUES 
(1, 1, 'Credit Card', '2024-06-15'),
(2, 2, 'Cash', '2024-06-18'),
(3, 3, 'Debit Card', '2024-06-17'),
(4, 4, 'E-Wallet', '2024-06-16'),
(5, 5, 'Cash', '2024-06-14');

-- Insert data into Sales table
INSERT INTO Sales (Sale_ID, Cust_ID, Sale_Date, Total_Sales_Amount, Category1, Category2) VALUES 
(1, 1, '2019-01-05', 50.00, 'Produce', 'Dairy'),
(2, 2, '2019-01-06', 75.00, 'Bakery', 'Meat'),
(3, 3, '2019-01-07', 100.00, 'Pantry', 'Dairy'),
(4, 4, '2019-01-05', 150.00, 'Meat', 'Bakery'),
(5, 5, '2019-01-06', 200.00, 'Produce', 'Pantry');