<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<div class="container">
    <h2>Update Category</h2>

    <form method="POST" action="<?= base_url('categories/edit/' . $category['category_id']) ?>">

        <div class="mb-3">
            <label for="category_id" class="form-label">Category ID</label>
            <input type="text" class="form-control" id="category_id" name="category_id" value="<?= $category['category_id'] ?>" readonly>
        </div>

        <div class="mb-3">
            <label for="category_name" class="form-label">Category Name</label>
            <input type="text" class="form-control" id="category_name" name="category_name" value="<?= $category['category_name'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="category_description" class="form-label">Category Description</label>
            <input type="text" class="form-control" id="category_description" name="category_description" value="<?= $category['category_description'] ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('categories') ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?= $this->endSection() ?>
