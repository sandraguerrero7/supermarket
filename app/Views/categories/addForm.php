<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<div class="container">
    <h2> Add Category</h2>

    <form method="POST" action="<?= base_url()?>categories/add">

        <div class="mb-3">
            <label for="category_id" class="form-label">Category Id</label>
            <input type="text" class="form-control" id="category_id" name="category_id" >
        </div>

        <div class="mb-3">
            <label for="category_name" class="form-label">Category Name</label>
            <input type="text" class="form-control" id="category_name" name="category_name">
        </div>

        <div class="mb-3">
            <label for="category_description" class="form-label">Category Description</label>
            <input type="text" class="form-control" id="category_description" name="category_description">
        </div>
        
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>


</div>


<?= $this->endSection() ?>
