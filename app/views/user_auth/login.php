<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Special+Elite&family=EB+Garamond:wght@500&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-[#f5f1e6] to-[#e0d4c3] font-['EB_Garamond'] text-[#4a3728] relative overflow-hidden">
  <!-- Paper Texture -->
  <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/paper-fibers.png')] opacity-30"></div>

  <!-- Login Container -->
  <div class="relative w-full max-w-md z-10 animate-fadeIn">
    <div class="bg-[#fdfaf5] border-4 border-[#4a3728] rounded-2xl shadow-2xl relative overflow-hidden">
      <!-- Inner Border -->
      <div class="absolute inset-2 border-2 border-[#8b6b4f] rounded-xl pointer-events-none"></div>

      <div class="px-8 py-10 relative z-10">
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="bg-[#8b6b4f] rounded-full inline-block p-4 shadow-md mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#fdfaf5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 4.797.755 6.879 2.046M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <h2 class="text-3xl font-['Special_Elite'] text-[#4a3728] font-bold tracking-wide">Sign In</h2>
          <p class="text-[#6b5a4a] italic text-sm mt-1">Welcome back, please log in</p>
        </div>

        <!-- Error Message -->
        <?php if (isset($error)): ?>
          <p class="text-center mb-4 text-sm italic bg-[#fceaea] border border-[#e4b1ab] text-[#8b3a3a] py-2 rounded-md shadow-inner">
            <?= htmlspecialchars($error) ?>
          </p>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="post" action="<?= site_url('login') ?>" class="space-y-6">
          <!-- Username -->
          <div>
            <label for="username" class="block text-[#4a3728] font-bold mb-1 font-['EB_Garamond']">Username</label>
            <input type="text" id="username" name="username" required
              class="w-full px-4 py-2 bg-[#fffaf3] border border-[#b0977b] rounded-md shadow-inner focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]">
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="block text-[#4a3728] font-bold mb-1 font-['EB_Garamond']">Password</label>
            <input type="password" id="password" name="password" required
              class="w-full px-4 py-2 bg-[#fffaf3] border border-[#b0977b] rounded-md shadow-inner focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]">
          </div>

          <!-- Login Button -->
          <button type="submit"
            class="w-full bg-[#8b6b4f] hover:bg-[#6e523d] text-[#fdfaf5] font-bold py-3 rounded-md shadow-lg transition duration-300 font-['Special_Elite'] tracking-wide">
            Login
          </button>
        </form>

        <!-- Register Link -->
        <p class="text-center mt-6 text-sm text-[#6b5a4a] italic">
          Don’t have an account?
          <a href="<?= site_url('register') ?>" class="text-[#8b6b4f] hover:text-[#6e523d] font-semibold underline decoration-[#8b6b4f]">Register here</a>
        </p>
      </div>
    </div>
  </div>

  <!-- Fade-in Animation -->
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
      animation: fadeIn 1.2s ease-out;
    }
  </style>
</body>
</html>
