<?php

use Framework\Session;

?>

<header style="background-color: #09092d !important;" class="text-white py-6">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-3xl font-semibold">
            <a href="/" style="color: white !important; text-decoration: none;">Jobseek</a>
        </h1>
        <nav class="space-x-4">
            <?php if (Session::has('user')) : ?>
                <div class="flex justify-between items-center gap-4">
                    <span style="color: white !important;">Welcome, <?= Session::get('user')['name'] ?></span>
                    <form method="POST" action="/auth/logout">
                        <button type="submit" style="color: white !important; background: none; border: none; cursor: pointer; text-decoration: underline;">Logout</button>
                    </form>
                    <a href="/listings/create" style="background-color: #eab308 !important; color: black !important; padding: 8px 16px; border-radius: 4px; text-decoration: none;">Post a Job</a>
                </div>
            <?php else: ?>
                <a href="/auth/login" style="color: white !important; text-decoration: none;">Login</a>
                <a href="/auth/register" style="color: white !important; text-decoration: none;">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>