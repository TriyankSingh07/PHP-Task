
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">API Documentation / Testing</h2>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <p>Base URL: <code>http://localhost/PHP_Task/</code></p>
            <p>Send JSON body for POST and PUT. Content-Type: application/json</p>
            <p>You can test these APIs in Postman.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h5>1. GET Product List</h5>
            <p><b>Method:</b> GET</p>
            <p><b>URL:</b> <code>api/products.php</code></p>
            <p>Also: <code>api/products</code></p>
            <p>Query: search, page, limit</p>
            <p>Example: <code>api/products.php?search=mouse&page=1&limit=5</code></p>
            <a href="api/products.php" target="_blank" class="btn btn-sm btn-primary">Test GET List</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h5>2. GET Product By ID</h5>
            <p><b>Method:</b> GET</p>
            <p><b>URL:</b> <code>api/product.php?id=1</code></p>
            <p>Also: <code>api/products/1</code></p>
            <a href="api/product.php?id=1" target="_blank" class="btn btn-sm btn-primary">Test GET By ID</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h5>3. POST Create Product</h5>
            <p><b>Method:</b> POST</p>
            <p><b>URL:</b> <code>api/products.php</code></p>
            <p><b>Sample Request:</b></p>
<pre>{
  "product_code": "P200",
  "product_name": "Webcam",
  "category": "Electronics",
  "price": 1500,
  "quantity": 8,
  "status": 1
}</pre>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h5>4. PUT Update Product</h5>
            <p><b>Method:</b> PUT</p>
            <p><b>URL:</b> <code>api/product.php?id=1</code></p>
            <p>Also: <code>api/products/1</code></p>
            <p><b>Sample Request:</b></p>
<pre>{
  "product_code": "P001",
  "product_name": "USB Mouse Updated",
  "category": "Electronics",
  "price": 499,
  "quantity": 18,
  "status": 1
}</pre>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <h5>5. DELETE Product</h5>
            <p><b>Method:</b> DELETE</p>
            <p><b>URL:</b> <code>api/product.php?id=1</code></p>
            <p>Also: <code>api/products/1</code></p>
        </div>
    </div>

</div>
</body>
</html>
