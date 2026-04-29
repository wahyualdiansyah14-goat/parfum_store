
<?php
// api/products.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

// GET semua produk atau satu produk
if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        if ($product) {
            echo json_encode(['success' => true, 'data' => $product]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
        $stmt->close();
    } else {
        $search = isset($_GET['search']) ? '%' . $conn->real_escape_string($_GET['search']) . '%' : '%';
        $category = isset($_GET['category']) ? $_GET['category'] : '';
        
        if ($category && in_array($category, ['Pria', 'Wanita', 'Unisex'])) {
            $stmt = $conn->prepare("SELECT * FROM products WHERE (name LIKE ? OR brand LIKE ?) AND category = ? ORDER BY created_at DESC");
            $stmt->bind_param("sss", $search, $search, $category);
        } else {
            $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR brand LIKE ? ORDER BY created_at DESC");
            $stmt->bind_param("ss", $search, $search);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        echo json_encode(['success' => true, 'data' => $products, 'total' => count($products)]);
        $stmt->close();
    }
}

// POST - tambah produk baru
    elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) $input = $_POST;
    
    // DEBUG - hapus setelah fix
    if (empty($input)) {
        echo json_encode(['success' => false, 'message' => 'Input kosong, tidak ada data diterima']);
        exit;
    }
    
    $required = ['name', 'brand', 'category', 'price', 'stock', 'volume'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Field '$field' wajib diisi"]);
            exit;
        }
    }
    
    $name = $conn->real_escape_string($input['name']);
    $brand = $conn->real_escape_string($input['brand']);
    $category = in_array($input['category'], ['Pria', 'Wanita', 'Unisex']) ? $input['category'] : 'Unisex';
    $price = floatval($input['price']);
    $stock = intval($input['stock']);
    $volume = $conn->real_escape_string($input['volume']);
    $description = $conn->real_escape_string($input['description'] ?? '');
    $image_url = $conn->real_escape_string($input['image_url'] ?? '');
    $top_notes = $conn->real_escape_string($input['top_notes'] ?? '');
    $middle_notes = $conn->real_escape_string($input['middle_notes'] ?? '');
    $base_notes = $conn->real_escape_string($input['base_notes'] ?? '');
    
    $stmt = $conn->prepare("INSERT INTO products (name, brand, category, price, stock, volume, description, image_url, top_notes, middle_notes, base_notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare gagal: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param("sssdissssss", $name, $brand, $category, $price, $stock, $volume, $description, $image_url, $top_notes, $middle_notes, $base_notes);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal execute: ' . $stmt->error]);
    }
    $stmt->close();
}

// PUT - update produk
elseif ($method === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (empty($input['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID produk diperlukan']);
        exit;
    }
    
    $id = intval($input['id']);
    $name = $conn->real_escape_string($input['name'] ?? '');
    $brand = $conn->real_escape_string($input['brand'] ?? '');
    $category = in_array($input['category'] ?? '', ['Pria', 'Wanita', 'Unisex']) ? $input['category'] : 'Unisex';
    $price = floatval($input['price'] ?? 0);
    $stock = intval($input['stock'] ?? 0);
    $volume = $conn->real_escape_string($input['volume'] ?? '');
    $description = $conn->real_escape_string($input['description'] ?? '');
    $image_url = $conn->real_escape_string($input['image_url'] ?? '');
    $top_notes = $conn->real_escape_string($input['top_notes'] ?? '');
    $middle_notes = $conn->real_escape_string($input['middle_notes'] ?? '');
    $base_notes = $conn->real_escape_string($input['base_notes'] ?? '');
    
    $stmt = $conn->prepare("UPDATE products SET name=?, brand=?, category=?, price=?, stock=?, volume=?, description=?, image_url=?, top_notes=?, middle_notes=?, base_notes=? WHERE id=?");
    $stmt->bind_param("sssdissssssi", $name, $brand, $category, $price, $stock, $volume, $description, $image_url, $top_notes, $middle_notes, $base_notes, $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Produk berhasil diperbarui']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan atau tidak ada perubahan']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui produk: ' . $stmt->error]);
    }
    $stmt->close();
}

// DELETE - hapus produk
elseif ($method === 'DELETE') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID produk diperlukan']);
        exit;
    }
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus']);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus produk']);
    }
    $stmt->close();
}

$conn->close();
?>
