<?php
// api.php - Handles all backend logic for expenses and incomes

require 'db.php';
header('Content-Type: application/json');
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'get_months':
        $sql = "SELECT DISTINCT month FROM (
                    SELECT DATE_FORMAT(expense_date, '%Y-%m') as month FROM expenses
                    UNION
                    SELECT DATE_FORMAT(received_date, '%Y-%m') as month FROM incomes
                ) as months ORDER BY month DESC";
        $result = $conn->query($sql);
        $months = [];
        while ($row = $result->fetch_assoc()) {
            $months[] = $row;
        }
        echo json_encode($months);
        break;

    case 'get_expenses':
        $month = isset($_GET['month']) ? $_GET['month'] : die();
        // Select 'id' along with other fields
        $stmt = $conn->prepare("SELECT id, description, amount, expense_date FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = ? ORDER BY expense_date ASC");
        $stmt->bind_param("s", $month);
        $stmt->execute();
        $result = $stmt->get_result();
        $expenses = [];
        while ($row = $result->fetch_assoc()) {
            $expenses[] = $row;
        }
        echo json_encode($expenses);
        $stmt->close();
        break;

    case 'get_incomes':
        $month = isset($_GET['month']) ? $_GET['month'] : die();
        // Select 'id' along with other fields
        $stmt = $conn->prepare("SELECT id, source, amount, received_date FROM incomes WHERE DATE_FORMAT(received_date, '%Y-%m') = ? ORDER BY received_date ASC");
        $stmt->bind_param("s", $month);
        $stmt->execute();
        $result = $stmt->get_result();
        $incomes = [];
        while ($row = $result->fetch_assoc()) {
            $incomes[] = $row;
        }
        echo json_encode($incomes);
        $stmt->close();
        break;

    case 'add_expense':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $description = $_POST['description'];
            $amount = $_POST['amount'];
            $expense_date = $_POST['expense_date'];
            $stmt = $conn->prepare("INSERT INTO expenses (description, amount, expense_date) VALUES (?, ?, ?)");
            $stmt->bind_param("sds", $description, $amount, $expense_date);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Expense added successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add expense.']);
            }
            $stmt->close();
        }
        break;

    case 'add_income':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $source = $_POST['source'];
            $amount = $_POST['amount'];
            $received_date = $_POST['received_date'];
            $stmt = $conn->prepare("INSERT INTO incomes (source, amount, received_date) VALUES (?, ?, ?)");
            $stmt->bind_param("sds", $source, $amount, $received_date);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Income added successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add income.']);
            }
            $stmt->close();
        }
        break;
    
    // --- New Case: Delete an expense ---
    case 'delete_expense':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM expenses WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Expense deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete expense.']);
            }
            $stmt->close();
        }
        break;
    
    // --- New Case: Delete an income ---
    case 'delete_income':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $stmt = $conn->prepare("DELETE FROM incomes WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Income deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete income.']);
            }
            $stmt->close();
        }
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

$conn->close();
?>
