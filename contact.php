
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Let’s Connect - Community of Practice</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex flex-col">

<!-- Header -->
<!-- Header -->
<header class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-6">
        <!-- Logo + Title -->
        <div class="flex items-center space-x-3">
            <img src="pictures/Logo.png"
     alt="Community of Practice Logo"
     class="h-14 sm:h-16 md:h-18 w-auto object-contain hover:scale-105 transition duration-300">

            <h1 class="text-2xl font-extrabold text-blue-700">Community of Practice</h1>
        </div>

        <!-- Navigation -->
        <nav class="space-x-4">
            <a href="index" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition shadow">Home</a>
            <a href="dashboards" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow">Dashboard</a>
        </nav>
    </div>
</header>

<main class="pt-28 flex-1 flex flex-col items-center px-6">
    <h1 class="text-4xl font-extrabold mb-6 text-blue-800 text-center">Let’s Connect</h1>
    <p class="text-center text-gray-700 mb-8 max-w-2xl">
        Have a question, suggestion, or want to collaborate? Fill out the form below and we’ll get back to you.
    </p>

    <!-- Contact Form -->
    <?php
    $assigned_email = "mmuinde@acts-net.org"; 
    $success = '';
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (!$name || !$email || !$message || !$phone) {
            $error = "Please fill in all fields.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } else {
            // Send email (optional) or store in database
            // mail("mmuinde@acts-net.org", "Contact Form", $message, "From: $email");
            $success = "Thank you for reaching out! We will get back to you soon.";
        }
    }
    ?>

    <?php if($error): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded shadow w-full max-w-xl"><?= $error ?></div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded shadow w-full max-w-xl"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-xl shadow-lg p-8 w-full max-w-xl">
        <label class="block mb-2 font-medium">Name *</label>
        <input type="text" name="name" required class="w-full p-2 border rounded mb-4">

        <label class="block mb-2 font-medium">Phone *</label>
        <input type="phone" name="phone" required class="w-full p-2 border rounded mb-4">

        <label class="block mb-2 font-medium">Email *</label>
        <input type="email" name="email" required class="w-full p-2 border rounded mb-4">

        <label class="block mb-2 font-medium">Message *</label>
        <textarea name="message" required class="w-full p-2 border rounded mb-4" rows="5"></textarea>

        <button type="submit" class="mt-2 w-full py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
            Send Message
        </button>
    </form>
</main>

<!-- Footer -->
<footer class="py-8 bg-blue-700 text-white text-center">
    <div class="max-w-7xl mx-auto space-y-4 px-6">

         <a href="https://acts-net.org/programme/acaii/" class="inline-block px-6 py-2 bg-white text-blue-700 font-semibold rounded-lg hover:bg-gray-100 transition shadow">Who We Are</a>
         
        <p class="text-sm md:text-base">
            We are a continental community of innovators, project builders, and change-makers collaborating to drive impact across Africa.
        </p>

        <h2 class="text-2xl font-bold">Let’s Connect</h2>
        <p class="text-sm md:text-base">
            Let’s collaborate, partner, or grow together.
        </p>
        <a href="contact" class="inline-block px-6 py-2 bg-white text-blue-700 font-semibold rounded-lg hover:bg-gray-100 transition shadow">
            Connect With Us
        </a>

        <p class="text-xs text-blue-200">&copy; <?= date('Y') ?> Community of Practice. All rights reserved.</p>
    </div>
</footer>

<style>
    .animate-fade-in {
        opacity: 0;
        animation: fadeIn 1.2s forwards;
    }
    .delay-200 { animation-delay: 0.2s; }
    .delay-400 { animation-delay: 0.4s; }

    @keyframes fadeIn {
        to { opacity: 1; }
    }
</style>

</body>
</html>
