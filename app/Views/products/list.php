<?= $this->extend('main') ?>

<?= $this->section('content') ?>

<div class="container">
    <h1> Products List </h1>

    <div class="row">

        <div class="col-4">

            <div class="card">
                <img src="..." class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Card title</h5>
                    <p class="card-text">
                        Price: 
                        <br>
                        Quantity:
                    </p>
                    <a href="#" class="btn btn-primary">Edit</a>
                    <a href="#" class="btn btn-danger">Delete</a>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>

