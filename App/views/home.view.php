<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('showcase-search'); ?>
<?php loadPartial('top-banner'); ?>

<!-- Job Listings -->
<section>
    <div class="container mx-auto px-4 py-4 mt-4">
        <!-- Header -->
        <div class="text-center mb-4 p-4" style="border: 1px solid #d1d5db !important; border-radius: 8px !important;">
            <h2 class="text-3xl font-bold" style="color: #09092d !important;">
                Recent Jobs
            </h2>
        </div>

        <!-- Job Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6" style="gap: 16px !important;">
            <?php foreach ($listings as $listing) : ?>
                <!-- Job Card -->
                <div class="rounded-lg shadow-md bg-white" style="border: 1px solid #e5e7db !important; border-radius: 8px !important;">
                    <div class="p-4">
                        <!-- Title -->
                        <h2 class="text-xl font-semibold" style="color: #0f0f80 !important;">
                            <?= $listing->title ?>
                        </h2>

                        <!-- Description -->
                        <p class="text-lg mt-2" style="color: #79859a !important;">
                            <?= substr($listing->description, 0, 80) ?>...
                        </p>

                        <!-- Details -->
                        <ul class="my-4 p-4 rounded" style="background-color: #f3f4f6 !important; border-radius: 8px !important;">
                            <li class="mb-2" style="color: #374151 !important;">
                                <strong style="color: #0f0f80 !important;">Salary:</strong> <?= formatSalary($listing->salary) ?>
                            </li>
                            <li class="mb-2" style="color: #374151 !important;">
                                <strong style="color: #0f0f80 !important;">Location:</strong> <?= $listing->city ?>, <?= $listing->state ?>
                                <span class="ml-2 px-2 py-1 rounded-full text-xs" style="background-color: #2563eb !important; color: white !important;">Local</span>
                            </li>
                            <?php if (!empty($listing->tags)) : ?>
                                <li class="mb-2" style="color: #374151 !important;">
                                    <strong style="color: #0f0f80 !important;">Tags:</strong> <?= $listing->tags ?>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <!-- Details Button -->
                        <a href="/listings/<?= $listing->id ?>"
                            class="block w-full text-center px-5 py-2.5 rounded text-base font-medium"
                            style="background-color: #111e44 !important; color: #f1f1f1 !important; text-decoration: none !important; border: 1px solid #c7d2fe !important;">
                            Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Show All Jobs Link -->
        <a href="/listings" class="block text-xl text-center" style="color: #2563eb !important; text-decoration: none !important;">
            <i class="fa fa-arrow-alt-circle-right"></i>
            Show All Jobs
        </a>
    </div>
</section>

<?php loadPartial('bottom-banner'); ?>
<?php loadPartial('footer'); ?>