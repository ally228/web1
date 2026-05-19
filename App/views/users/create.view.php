<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>

<!-- Registration Form Box -->
<div class="flex justify-center items-center mt-20" style="margin-top: 50px !important;">
    <div class="bg-white p-8 rounded-lg shadow-md w-full mx-6" style="max-width: 500px !important; padding: 32px !important; border-radius: 12px !important; box-shadow: 0 4px 6px rgba(0,0,0,0.1) !important;">
        <h2 class="text-4xl text-center font-bold mb-4" style="font-size: 28px !important; color: #09092d !important; text-align: center !important; margin-bottom: 16px !important;">
            Register
        </h2>

        <?php loadPartial('errors', [
            'errors' => $errors ?? []
        ]) ?>

        <form method="POST" action="/auth/register">
            <!-- Full Name -->
            <div class="mb-4" style="margin-bottom: 16px !important;">
                <input
                    type="text"
                    name="name"
                    placeholder="Full Name"
                    style="width: 100% !important; padding: 10px 16px !important; border: 1px solid #d1d5db !important; border-radius: 6px !important; outline: none !important;"
                    class="w-full px-4 py-2 border rounded focus:outline-none"
                    value="<?= $user['name'] ?? '' ?>" />
            </div>

            <!-- Email -->
            <div class="mb-4" style="margin-bottom: 16px !important;">
                <input
                    type="email"
                    name="email"
                    placeholder="Email Address"
                    style="width: 100% !important; padding: 10px 16px !important; border: 1px solid #d1d5db !important; border-radius: 6px !important; outline: none !important;"
                    class="w-full px-4 py-2 border rounded focus:outline-none"
                    value="<?= $user['email'] ?? '' ?>" />
            </div>

            <!-- City -->
            <div class="mb-4" style="margin-bottom: 16px !important;">
                <input
                    type="text"
                    name="city"
                    placeholder="City"
                    style="width: 100% !important; padding: 10px 16px !important; border: 1px solid #d1d5db !important; border-radius: 6px !important; outline: none !important;"
                    class="w-full px-4 py-2 border rounded focus:outline-none"
                    value="<?= $user['city'] ?? '' ?>" />
            </div>

            <!-- State -->
            <div class="mb-4" style="margin-bottom: 16px !important;">
                <input
                    type="text"
                    name="state"
                    placeholder="State"
                    style="width: 100% !important; padding: 10px 16px !important; border: 1px solid #d1d5db !important; border-radius: 6px !important; outline: none !important;"
                    class="w-full px-4 py-2 border rounded focus:outline-none"
                    value="<?= $user['state'] ?? '' ?>" />
            </div>

            <!-- Password -->
            <div class="mb-4" style="margin-bottom: 16px !important;">
                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    style="width: 100% !important; padding: 10px 16px !important; border: 1px solid #d1d5db !important; border-radius: 6px !important; outline: none !important;"
                    class="w-full px-4 py-2 border rounded focus:outline-none" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-4" style="margin-bottom: 16px !important;">
                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Confirm Password"
                    style="width: 100% !important; padding: 10px 16px !important; border: 1px solid #d1d5db !important; border-radius: 6px !important; outline: none !important;"
                    class="w-full px-4 py-2 border rounded focus:outline-none" />
            </div>

            <!-- Register Button -->
            <button
                type="submit"
                style="width: 100% !important; padding: 10px 16px !important; background-color: #09092d !important; color: white !important; border-radius: 6px !important; border: none !important; cursor: pointer !important;"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded focus:outline-none">
                Register
            </button>

            <!-- Login Link -->
            <p class="mt-4" style="margin-top: 16px !important; color: #6b7280 !important;">
                Already have an account?
                <a style="color: #09092d !important; text-decoration: underline !important;" href="/auth/login">Login</a>
            </p>
        </form>
    </div>
</div>

<?php loadPartial('footer'); ?>