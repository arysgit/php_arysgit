<?php
// the step is for form submission step control
$step = isset($_POST['step']) ? (int)$_POST['step'] : 1;

// use hidden fields
$name = $_POST['name'] ?? '';
$age = $_POST['age'] ?? '';
$hobby = $_POST['hobby'] ?? '';

function s($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Soal 2</title>
    <style>
    .card {
        border: 1px solid #333;
        padding: 1rem;
        margin: 1rem;
        width: fit-content;
    }

    label {
        display: inline-block;
        width: 120px;
        font-weight: bold
    }

    input[type=text],
    input[type=number] {
        width: 180px;
        padding: 6px;
        border: 1px solid #333
    }

    .btn {
        margin-top: 20px;
        padding: 10px 18px;
        border: 1px solid #333;
        background: #f7f7f7;
        font-weight: bold
    }

    .summary {
        border: 1px solid #333;
        padding: 12px;
        width: 420px;
        margin: 24px
    }
    </style>
</head>
<body>

    <?php if ($step === 1): ?>
    <!-- Step 1: Form Name -->
    <form class="card" method="post">
        <label>Nama Anda:</label>
        <input type="text" name="name" value="<?= s($name) ?>" required>
        <input type="hidden" name="step" value="2">
        <br>
        <button class="btn" type="submit">SUBMIT</button>
    </form>

    <?php elseif ($step === 2): ?>
    <!-- Step 2: Form Age -->
    <form class="card" method="post">
        <label>Umur Anda:</label>
        <input type="number" name="age" value="<?= s($age) ?>" min="0" required>
        <input type="hidden" name="name" value="<?= s($name) ?>">
        <input type="hidden" name="step" value="3">
        <br>
        <button class="btn" type="submit">SUBMIT</button>
    </form>

    <?php elseif ($step === 3): ?>
    <!-- Step 3: Form Hobby -->
    <form class="card" method="post">
        <label>Hobi Anda:</label>
        <input type="text" name="hobby" value="<?= s($hobby) ?>" required>
        <input type="hidden" name="name" value="<?= s($name) ?>">
        <input type="hidden" name="age" value="<?= s($age) ?>">
        <input type="hidden" name="step" value="4">
        <br>
        <button class="btn" type="submit">SUBMIT</button>
    </form>

    <?php else: ?>
    <!-- Step 4: Summary -->
    <div class="summary">
        <div><strong>Nama:</strong> <?= s($name) ?></div>
        <div><strong>Umur:</strong> <?= s($age) ?></div>
        <div><strong>Hobi:</strong> <?= s($hobby) ?></div>
    </div>
    <?php endif; ?>

</body>
</html>