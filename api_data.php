<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['shopname'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

$shopname = $_SESSION['shopname'];
$action = isset($_GET['action']) ? $_GET['action'] : '';
$data = json_decode(file_get_contents("php://input"), true);

// --- FETCH DATA ---
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($action === 'get_products') {
        $result = $conn->query("SELECT * FROM products WHERE shopname='$shopname' ORDER BY id ASC");
        $products = [];
        while ($row = $result->fetch_assoc()) { $products[] = $row; }
        echo json_encode($products); exit;
    }
    
    if ($action === 'get_sales') {
        $result = $conn->query("SELECT * FROM sales WHERE shopname='$shopname' ORDER BY date DESC");
        $sales = [];
        while ($row = $result->fetch_assoc()) { $sales[] = $row; }
        echo json_encode($sales); exit;
    }

    if ($action === 'get_movements') {
        $result = $conn->query("SELECT * FROM movements WHERE shopname='$shopname' ORDER BY date DESC LIMIT 10");
        $movements = [];
        while ($row = $result->fetch_assoc()) { $movements[] = $row; }
        echo json_encode($movements); exit;
    }

    if ($action === 'reset_data') {
        $conn->query("DELETE FROM products WHERE shopname='$shopname'");
        $conn->query("DELETE FROM sales WHERE shopname='$shopname'");
        $conn->query("DELETE FROM movements WHERE shopname='$shopname'");
        echo json_encode(["success" => true]); exit;
    }
}

// --- SAVE DATA ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'save_product') {
        $id = $data['id'] ?? null;
        $name = $conn->real_escape_string($data['name']);
        $size = $conn->real_escape_string($data['size']);
        $gsm = $conn->real_escape_string($data['gsm']);
        $unit = $conn->real_escape_string($data['unit']);
        $cost = (float)$data['cost'];
        $price = (float)$data['price'];
        $stock = (int)$data['stock'];
        $reorder = (int)$data['reorder'];

        if ($id) {
            $conn->query("UPDATE products SET name='$name', size='$size', gsm='$gsm', unit='$unit', cost=$cost, price=$price, stock=$stock, reorder=$reorder WHERE id=$id AND shopname='$shopname'");
            echo json_encode(["success" => true, "message" => "PRODUCT UPDATED"]);
        } else {
            $conn->query("INSERT INTO products (shopname, name, size, gsm, unit, cost, price, stock, reorder) VALUES ('$shopname', '$name', '$size', '$gsm', '$unit', $cost, $price, $stock, $reorder)");
            echo json_encode(["success" => true, "message" => "PRODUCT ADDED"]);
        }
        exit;
    }

    if ($action === 'delete_product') {
        $id = (int)$data['id'];
        $conn->query("DELETE FROM products WHERE id=$id AND shopname='$shopname'");
        echo json_encode(["success" => true]); exit;
    }

    if ($action === 'save_sale') {
        $cart = $data['cart'];
        $customer = $conn->real_escape_string($data['customer']);
        $successCount = 0;

        foreach ($cart as $item) {
            $pid = (int)$item['productId'];
            $qty = (int)$item['qty'];
            
            // Get product details for the sale
            $res = $conn->query("SELECT * FROM products WHERE id=$pid AND shopname='$shopname'");
            if ($res->num_rows > 0) {
                $p = $res->fetch_assoc();
                $total = $qty * $p['price'];
                $costAtSale = $p['cost'];
                
                // Insert Sale
                $conn->query("INSERT INTO sales (shopname, product_id, productName, size, qty, price, total, customer, costAtSale) VALUES ('$shopname', $pid, '{$p['name']}', '{$p['size']}', $qty, {$p['price']}, $total, '$customer', $costAtSale)");
                
                // Deduct Stock
                $conn->query("UPDATE products SET stock = stock - $qty WHERE id=$pid AND shopname='$shopname'");
                $successCount++;
            }
        }
        echo json_encode(["success" => true, "count" => $successCount]); exit;
    }

    if ($action === 'save_movement') {
        $pid = (int)$data['productId'];
        $type = $conn->real_escape_string($data['type']);
        $qty = (int)$data['qty'];
        $reason = $conn->real_escape_string($data['reason']);

        $res = $conn->query("SELECT name, size FROM products WHERE id=$pid AND shopname='$shopname'");
        if ($res->num_rows > 0) {
            $p = $res->fetch_assoc();
            $operator = ($type === 'IN') ? '+' : '-';
            
            // Update Stock
            $conn->query("UPDATE products SET stock = stock $operator $qty WHERE id=$pid AND shopname='$shopname'");
            
            // Log Movement
            $conn->query("INSERT INTO movements (shopname, product_id, productName, size, type, qty, reason) VALUES ('$shopname', $pid, '{$p['name']}', '{$p['size']}', '$type', $qty, '$reason')");
            echo json_encode(["success" => true, "message" => "STOCK UPDATED"]); exit;
        }
        echo json_encode(["success" => false, "message" => "Product not found"]); exit;
    }
}
?>