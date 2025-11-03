<?= $this->extend('main') ?>

<?= $this->section('content') ?>

<div class="container">
    <h1> Categories List </h1> <br>

    <a class="btn btn-success"  href= "<?= base_url()?>categories/add"> Add Product </a>
    <br><br>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Category Id</th>
                <th scope="col">Category Name</th>
                <th scope="col">Category Description</th>
                <th scope="col">Options</th>
            </tr>
        </thead>
        <tbody>
            <?php  $q = 1; ?>
            <?php foreach ($categories as $c):?>
                <tr>
                    <th scope="row"><?php echo $q ?></th>
                    <td> <?php echo $c['category_id']?> </td>
                    <td> <?php echo $c['category_name']?></td>
                    <td> <?php echo $c['category_description']?></td>
                    <td>
                         <a href="<?= base_url('categories/edit/' . $c['category_id']) ?>" class="btn btn-primary">Edit</a>
                         <a href="<?= base_url('categories/delete/' . $c['category_id']) ?>" class="btn btn-danger">Delete</a>
                    </td>

                    <?php  $q = $q+1; ?>
                </tr>
            <?php endforeach ?>
        </tbody>
        </table>

</div>

<?= $this->endSection() ?>

