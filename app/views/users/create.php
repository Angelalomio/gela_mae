<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create User</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Special+Elite&family=EB+Garamond:wght@500&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-[#f5f1e6] to-[#e0d4c3] font-['EB_Garamond'] text-[#4a3728] relative overflow-hidden">
  <!-- Paper Texture -->
  <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/paper-fibers.png')] opacity-30"></div>

  <!-- Form Container -->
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
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <h2 class="text-3xl font-['Special_Elite'] text-[#4a3728] font-bold tracking-wide">Create User</h2>
          <p class="text-[#6b5a4a] italic text-sm mt-1">Fill out the form below</p>
        </div>

        <!-- Form -->
        <form action="<?= site_url('users/create') ?>" method="POST" class="space-y-6">
          <!-- First Name -->
          <div>
            <label class="block text-[#4a3728] font-bold mb-1 font-['EB_Garamond']" for="first_name">First Name</label>
            <input type="text" name="first_name" id="first_name" required
              class="w-full px-4 py-2 bg-[#fffaf3] border border-[#b0977b] rounded-md shadow-inner focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]">
          </div>

          <!-- Last Name -->
          <div>
            <label class="block text-[#4a3728] font-bold mb-1 font-['EB_Garamond']" for="last_name">Last Name</label>
            <input type="text" name="last_name" id="last_name" required
              class="w-full px-4 py-2 bg-[#fffaf3] border border-[#b0977b] rounded-md shadow-inner focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]">
          </div>

          <!-- Email -->
          <div>
            <label class="block text-[#4a3728] font-bold mb-1 font-['EB_Garamond']" for="email">Email</label>
            <input type="email" name="email" id="email" required
              class="w-full px-4 py-2 bg-[#fffaf3] border border-[#b0977b] rounded-md shadow-inner focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]">
          </div>

          <!-- Submit Button -->
          <button type="submit"
            class="w-full bg-[#8b6b4f] hover:bg-[#6e523d] text-[#fdfaf5] font-bold py-3 rounded-md shadow-lg transition duration-300 font-['Special_Elite'] tracking-wide">
            Submit
          </button>
        </form>

        <!-- Back to Index -->
        <p class="text-center mt-6 text-sm text-[#6b5a4a] italic">
          <a href="<?= site_url('users') ?>" class="text-[#8b6b4f] hover:text-[#6e523d] font-semibold underline decoration-[#8b6b4f]">Back to Users</a>
        </p>
      </div>
    </div>
  </div>

  <!-- Animation -->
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
