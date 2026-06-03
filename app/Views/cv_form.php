<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

    <h2>Create Your CV</h2>
    <form action="<?= base_url('cv/generate') ?>" method="post">
        <label>Name:</label>
        <input type="text" name="name" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Experience:</label>
        <textarea name="experience"></textarea><br>

        <label>Template:</label>
        <select name="template">
            <option value="template1">Template 1</option>
            <option value="template2">Template 2</option>
        </select><br>

        <button type="submit">Generate CV</button>
    </form>
<?= $this->endSection() ?>
