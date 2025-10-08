<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update User</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Georgia', serif;
    }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-[#f5efe7] to-[#eaddcf] flex items-center justify-center">

  <div class="w-full max-w-md bg-[#fffaf3] border border-[#d9c7a3] rounded-2xl shadow-lg p-8">
    <h2 class="text-3xl font-bold text-center text-[#5c3d2e] mb-8 uppercase tracking-wide">
      Update User
    </h2>

    <form action="<?=site_url('users/update/'.$user['id'])?>" method="POST" class="space-y-6">
      
      <!-- First Name -->
      <div>
        <label class="block text-sm font-semibold text-[#4b3b28] mb-2" for="first_name">
          First Name
        </label>
        <input type="text" name="first_name" id="first_name" value="<?= html_escape($user['first_name'])?>" required
               class="w-full px-4 py-2 border border-[#d8cbb3] rounded-md bg-[#fdf8f1] text-[#3e2c1b] placeholder-[#b9a27d] focus:outline-none focus:ring-2 focus:ring-[#c19a6b] focus:border-[#c19a6b] transition" />
      </div>

      <!-- Last Name -->
      <div>
        <label class="block text-sm font-semibold text-[#4b3b28] mb-2" for="last_name">
          Last Name
        </label>
        <input type="text" name="last_name" id="last_name" value="<?= html_escape($user['last_name'])?>" required
               class="w-full px-4 py-2 border border-[#d8cbb3] rounded-md bg-[#fdf8f1] text-[#3e2c1b] placeholder-[#b9a27d] focus:outline-none focus:ring-2 focus:ring-[#c19a6b] focus:border-[#c19a6b] transition" />
      </div>

      <!-- Email -->
      <div>
        <label class="block text-sm font-semibold text-[#4b3b28] mb-2" for="email">
          Email
        </label>
        <input type="email" name="email" id="email" value="<?= html_escape($user['email'])?>" required
               class="w-full px-4 py-2 border border-[#d8cbb3] rounded-md bg-[#fdf8f1] text-[#3e2c1b] placeholder-[#b9a27d] focus:outline-none focus:ring-2 focus:ring-[#c19a6b] focus:border-[#c19a6b] transition" />
      </div>

      <!-- Submit Button -->
      <button type="submit"
              class="w-full bg-[#8b5e3c] hover:bg-[#70462a] text-[#fff8ef] font-semibold py-2.5 rounded-md shadow-md transition-all duration-300 hover:shadow-lg">
        Update User
      </button>
    </form>

    <p class="text-center text-xs text-[#7a5a3a] mt-6 italic">
    </p>
  </div>

</body>
</html>
