<?php

use Framework\Session;
?>

<!-- Bottom Banner -->
<section class="container mx-auto my-6">
    <div class="text-center p-4">
        <h2 class="text-lg font-semibold" style="color: #09092d !important;">
            Looking to hire?
        </h2>
        <p class="text-sm mt-1" style="color: #6b7280 !important;">
            Post your job listing now and find the perfect candidate.
        </p>
        <?php if (Session::has('user')) : ?>
            <div class="mt-3">
                <a href="/listings/create"
                    style="color: #09092d !important; text-decoration: underline; font-size: 14px;">
                    <i class="fa fa-edit"></i> Post a Job
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>