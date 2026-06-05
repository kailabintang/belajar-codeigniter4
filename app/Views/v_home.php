<?php 
// Memanggil helper form dan helper number secara bersamaan
helper(['form', 'number']); 
?>

<?= $this->extend('layout') ?>

<?= $this->section('content') ?>      

<?php if (session()->getFlashData('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashData('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row">
    <?php foreach ($products as $key => $item) : ?>         
        <div class="col-lg-6">
            <?= form_open('keranjang') ?>
                
                <?= form_hidden('id', $item['id']); ?>
                <?= form_hidden('nama', $item['nama']); ?>
                <?= form_hidden('harga', $item['harga']); ?>
                <?= form_hidden('foto', $item['foto']); ?>

                <div class="card mb-4">
                    <div class="card-body text-center pt-3">
                        <img src="<?= base_url("img/" . $item['foto']) ?>" alt="<?= $item['nama'] ?>" style="width: 50%; max-height: 200px; object-fit: contain;" class="mb-3">
                        
                        <h5 class="card-title m-0(no-margin)">
                            <?= $item['nama'] ?>
                        </h5>
                        <p class="text-muted fw-bold mt-2">
                            <?= number_to_currency($item['harga'], 'IDR') ?>
                        </p>
                        
                        <button type="submit" class="btn btn-info rounded-pill px-4">Beli</button>
                    </div>
                </div>

            <?= form_close() ?>
        </div> 
    <?php endforeach ?> 
</div>

<?= $this->endSection() ?>