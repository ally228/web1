<?php loadPartial('head') ?>
<?php loadPartial('navbar') ?>
<?php loadPartial('top-banner') ?>

<!-- Job Listings -->
<section>
    <div class="container mx-auto px-4 py-6">
        <!-- Header -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold" style="color: #09092d !important;">
                <?php if (isset($keywords)) : ?>
                    Search Results for: <?= htmlspecialchars($keywords) ?>
                <?php else : ?>
                    All Jobs
                <?php endif; ?>
            </h1>
            <p class="text-sm mt-2" style="color: #6b7280 !important;">
                <?= count($listings) ?> job(s) available
            </p>
        </div>

        <?php loadPartial('message') ?>

        <!-- Job Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($listings as $listing) : ?>
                <!-- Job Card -->
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300" style="border: 1px solid #e5e7db !important;">
                    <div class="p-5">
                        <!-- Title -->
                        <h2 class="text-lg font-bold" style="color: #09092d !important;">
                            <?= $listing->title ?>
                        </h2>

                        <!-- Description -->
                        <p class="text-sm mt-2" style="color: #6b7280 !important;">
                            <?= substr($listing->description, 0, 100) ?>...
                        </p>

                        <!-- Details -->
                        <div class="mt-4 space-y-2">
                            <div class="text-sm" style="color: #4b5563 !important;">
                                <span class="font-medium">Salary:</span>
                                <span class="ml-1"><?= formatSalary($listing->salary) ?></span>
                            </div>

                            <div class="text-sm" style="color: #4b5563 !important;">
                                <span class="font-medium">Location:</span>
                                <span class="ml-1"><?= $listing->city ?>, <?= $listing->state ?></span>
                                <span class="ml-2 bg-blue-500 text-white text-xs px-2 py-1 rounded-full">Local</span>
                            </div>

                            <?php if (!empty($listing->tags)) : ?>
                                <div class="text-sm" style="color: #4b5563 !important;">
                                    <span class="font-medium">Tags:</span>
                                    <span class="ml-1"><?= $listing->tags ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Button -->
                        <a href="/listings/<?= $listing->id ?>"
                            class="block w-full text-center mt-4 py-2 rounded-lg font-medium text-sm"
                            style="background-color: #09092d !important; color: white !important; text-decoration: none !important;">
                            View Details
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- No Jobs Found -->
        <?php if (empty($listings)) : ?>
            <div class="text-center py-12">
                <p class="text-lg" style="color: #6b7280 !important;">No jobs found.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php loadPartial('bottom-banner') ?>
<?php loadPartial('footer') ?>