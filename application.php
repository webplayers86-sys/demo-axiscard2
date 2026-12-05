<?php
$pageTitle = 'Sample Enquiry | Aster Card Demo';
$types = require __DIR__ . '/includes/enquiry-topics.php';
$selected = $result['type'] ?? $_GET['type'] ?? '';
require __DIR__ . '/includes/header.php';
?>
<section class="portal-hero">
    <div class="container">
        <a href="index.php" class="portal-back">← Back to Home</a>
        <div class="portal-title">
            <div><span>ASTER CARD DEMO</span><h1>Sample Enquiry</h1></div>
        </div>
    </div>
</section>
<section class="application-area">
    <div class="container narrow-container">
        <div class="card p-4">
            <div id="formAlert" role="status" aria-live="polite"
                 class="alert <?= isset($result) ? ($result['ok'] ? 'alert-success' : 'alert-danger') : 'd-none' ?>">
                <?php if (isset($result)): ?>
                    <?= h($result['message']) ?>
                    <?php if ($result['ok']): ?>
                        <strong>Demo reference <?= h($result['reference']) ?></strong>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <form id="applicationForm" action="submit-enquiry.php" method="post">
                <label for="topic" class="form-label">Sample enquiry topic</label>
                <select class="form-select mb-3" id="topic" name="topic" required>
                    <option value="">Choose a topic</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= h($type) ?>" <?= $selected === $type ? 'selected' : '' ?>><?= h($type) ?></option>
                    <?php endforeach; ?>
                </select>
                <button id="submitBtn" type="submit" class="btn btn-primary">Run sample enquiry</button>
            </form>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
