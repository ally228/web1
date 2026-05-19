<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('top-banner'); ?>

<section class="container mx-auto px-4 py-4">
    <div class="rounded-lg shadow-md bg-white p-4" style="border: 1px solid #e5e7db !important;">
        <?php loadPartial('message') ?>
        <div class="flex justify-between items-center flex-wrap gap-2">
            <a class="block p-2" href="/listings" style="color: #041843 !important; text-decoration: none !important;">
                <i class="fa fa-arrow-alt-circle-left"></i> Back To Listings
            </a>
            <?php if (Framework\Authorization::isOwner($listing->user_id)) : ?>
                <div class="flex space-x-2 ml-2" style="gap: 8px !important;">
                    <a href="/listings/<?= $listing->id ?>/edit" class="px-3 py-1.5 rounded text-sm" style="background-color: #2563eb !important; color: white !important; text-decoration: none !important;">Edit</a>
                    <!-- Delete Form -->
                    <form method="POST" action="/listings/<?= $listing->id ?>">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="px-3 py-1.5 rounded text-sm" style="background-color: #dc2626 !important; color: white !important; text-decoration: none !important;">Delete</button>
                    </form>
                    <!-- End Delete Form -->
                </div>
            <?php endif; ?>
        </div>
        <div class="p-4">
            <h2 class="text-xl font-semibold" style="color: #09092d !important;">
                <?= $listing->title ?>
            </h2>
            <p class="text-lg mt-2" style="color: #374151 !important;">
                <?= $listing->description ?>
            </p>
            <ul class="my-4 p-4" style="background-color: #f3f4f6 !important; border-radius: 8px !important;">
                <li class="mb-2" style="color: #374151 !important;"><strong style="color: #09092d !important;">Salary:</strong> <?= formatSalary($listing->salary) ?></li>
                <li class="mb-2" style="color: #374151 !important;">
                    <strong style="color: #09092d !important;">Location:</strong> <?= $listing->city ?>, <?= $listing->state ?>
                    <span class="ml-2 px-2 py-0.5 rounded-full text-xs" style="background-color: #0b7480 !important; color: white !important;">Local</span>
                </li>
                <?php if (!empty($listing->tags)) : ?>
                    <li class="mb-2" style="color: #374151 !important;">
                        <strong style="color: #09092d !important;">Tags:</strong> <?= $listing->tags ?>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</section>

<section class="container mx-auto px-4 py-4">
    <h2 class="text-xl font-semibold mb-4" style="color: #09092d !important;">Job Details</h2>
    <div class="rounded-lg shadow-md bg-white p-4" style="border: 1px solid #e5e7db !important;">
        <h3 class="text-lg font-semibold mb-2" style="color: #05205a !important;">
            Job Requirements
        </h3>
        <p style="color: #374151 !important;">
            <?= $listing->requirements ?>
        </p>
        <h3 class="text-lg font-semibold mt-4 mb-2" style="color: #05205a !important;">Benefits</h3>
        <p style="color: #374151 !important;"><?= $listing->benefits ?></p>
    </div>
    <p class="my-4" style="color: #4b5563 !important;">
        Put "Job Application" as the subject of your email and attach your resume.
    </p>
    <a
        href="mailto:<?= $listing->email ?>"
        class="block w-full text-center px-4 py-2 rounded text-base font-medium"
        style="background-color: #1b1947 !important; color: white !important; text-decoration: none !important;">
        Apply Now
    </a>
</section>

<?php loadPartial('bottom-banner'); ?>
<?php loadPartial('footer'); ?>