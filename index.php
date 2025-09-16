<!-- محمد شكري شبلاق 120221637 -->
<?php
$categories = ['School','Kitchen','Universty','Tools','Toys'];

$products = [
    ['id'=>1,'name'=>'A4 book','description'=>'60 pages book','price'=>1.20,'category'=>'School'],
    ['id'=>2,'name'=>'plate','description'=>'Plastic plate','price'=>1.10,'category'=>'Kitchen'],
];
$next_id = 3;

$errors = [];
$submitted = ['name'=>'','description'=>'','price'=>'','category'=>''];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted['name']        = trim($_POST['name'] ?? '');
    $submitted['description'] = trim($_POST['description'] ?? '');
    $submitted['price']       = trim($_POST['price'] ?? '');
    $submitted['category']    = $_POST['category'] ?? '';

    if ($submitted['name'] === '' || mb_strlen($submitted['name']) < 2 || mb_strlen($submitted['name']) > 50) {
        $errors['name'] = 'name length must be between 2 and 50';
    }
    if ($submitted['description'] === '' || mb_strlen($submitted['description']) < 2 || mb_strlen($submitted['description']) > 50) {
        $errors['description'] = 'description length must be between 2 and 50';
    }
    if ($submitted['price'] === '') {
        $errors['price'] = 'price is required';
    } else {
        $p = str_replace(',', '.', $submitted['price']);
        if (!is_numeric($p) || (float)$p <= 0) {
            $errors['price'] = 'price must be > 0';
        } else {
            $submitted['price'] = number_format((float)$p, 2, '.', '');
        }
    }
    if (!in_array($submitted['category'], $categories, true)) {
        $errors['category'] = 'choose a valid category';
    }

    if (!$errors) {
        $new = [
            'id'          => $next_id++,
            'name'        => $submitted['name'],
            'description' => $submitted['description'],
            'price'       => (float)$submitted['price'],
            'category'    => $submitted['category'],
        ];
        $products[] = $new;
        $success = 'product added';
        $submitted = ['name'=>'','description'=>'','price'=>'','category'=>''];
    }
}
?>
<!doctype html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>products list</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h1 class="fs-3 mb-3">product items</h1>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= HTML_exacap($success) ?></div>
  <?php endif; ?>

  <?php if ($errors): ?>
    <div class="alert alert-danger">check the fields</div>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th class="text-nowrap">ID</th>
          <th>name</th>
          <th>description</th>
          <th class="text-nowrap">price ($)</th>
          <th>category</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= HTML_exacap($p['name']) ?></td>
          <td><?= HTML_exacap($p['description']) ?></td>
          <td><?= price_fmt($p['price']) ?></td>
          <td><?= HTML_exacap($p['category']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <h2 class="fs-4 mt-4 mb-3">add new product</h2>

  <form method="post" novalidate>
    <div class="mb-3">
      <label for="name" class="form-label">name</label>
      <input type="text" id="name" name="name"
             class="form-control<?= invalidClass('name', $errors) ?>"
             value="<?= HTML_exacap($submitted['name']) ?>">
      <div class="invalid-feedback"><?= HTML_exacap(errMsg('name', $errors)) ?></div>
    </div>

    <div class="mb-3">
      <label for="description" class="form-label">description</label>
      <textarea id="description" name="description" rows="3"
                class="form-control<?= invalidClass('description', $errors) ?>"><?= HTML_exacap($submitted['description']) ?></textarea>
      <div class="invalid-feedback"><?= HTML_exacap(errMsg('description', $errors)) ?></div>
    </div>

    <div class="mb-3">
      <label for="price" class="form-label">price (dollars)</label>
      <input type="text" id="price" name="price"
             class="form-control<?= invalidClass('price', $errors) ?>"
             value="<?= HTML_exacap($submitted['price']) ?>">
      <div class="invalid-feedback"><?= HTML_exacap(errMsg('price', $errors)) ?></div>
    </div>

    <div class="mb-3">
      <label for="category" class="form-label">category</label>
      <select id="category" name="category"
              class="form-select<?= invalidClass('category', $errors) ?>">
        <option value="">choose</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= HTML_exacap($c) ?>" <?= $submitted['category'] === $c ? 'selected' : '' ?>><?= HTML_exacap($c) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback"><?= HTML_exacap(errMsg('category', $errors)) ?></div>
    </div>

    <button type="submit" class="btn btn-primary">Add</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
function HTML_exacap(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
function invalidClass(string $key, array $errors): string {
    return isset($errors[$key]) ? ' is-invalid' : '';
}
function errMsg(string $key, array $errors): string {
    return $errors[$key] ?? '';
}
function price_fmt($n): string {
    return number_format((float)$n, 2, '.', '');
}
