<?php load_partial('head'); ?>
<?php load_partial('navbar'); ?>

<section>
    <div class="container mx-auto p-4 mt-4">
        <div class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3"><?= $status ?? 'Error' ?></div>
        <p class="text-center text-2xl mb-4">
            <?= $message ?? 'An unexpected error occurred.' ?>
        </p>
        <a href="/listings" class="block text-center">Go Back to Listings</a>
    </div>
</section>

<?php load_partial('footer'); ?>