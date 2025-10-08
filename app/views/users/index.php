<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students Table</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Special+Elite&family=EB+Garamond:wght@500&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-gradient-to-b from-[#f5f1e6] to-[#e0d4c3] font-['EB_Garamond'] text-[#4a3728] relative overflow-hidden">
  <!-- Paper Texture Background -->
  <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/paper-fibers.png')] opacity-30"></div>

  <div class="relative flex min-h-screen z-10">
    <!-- Sidebar -->
    <aside class="w-64 bg-[#8b6b4f] text-[#fdfaf5] flex flex-col py-8 px-6 border-r-4 border-[#4a3728] shadow-xl">
      <div class="mb-10 text-center">
        <h2 class="text-3xl font-['Special_Elite'] tracking-wide mb-1">Students</h2>
        <div class="h-[2px] w-16 bg-[#fdfaf5] mx-auto"></div>
      </div>
      <nav class="flex flex-col gap-3 text-lg">
        <a href="<?=site_url('users/index')?>" class="px-3 py-2 rounded-md hover:bg-[#6e523d] transition">📜 Student List</a>
        <a href="<?=site_url('users/create')?>" class="px-3 py-2 rounded-md hover:bg-[#6e523d] transition">✏️ Create New User</a>
        <a href="<?=site_url('login')?>" class="px-3 py-2 rounded-md hover:bg-[#6e523d] transition">🚪 Logout</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">
      <div class="max-w-6xl mx-auto bg-[#fdfaf5] border-4 border-[#4a3728] rounded-2xl p-8 shadow-2xl relative">
        <div class="absolute inset-3 border-2 border-[#8b6b4f] rounded-xl pointer-events-none"></div>

        <h1 class="text-4xl font-['Special_Elite'] text-center mb-10 tracking-wide">📚 Students List</h1>

        <!-- Search Bar -->
        <form method="get" action="<?=site_url('users/index')?>" class="flex gap-2 mb-8 max-w-md mx-auto">
          <input 
            type="text" 
            name="q" 
            value="<?=html_escape($_GET['q'] ?? '')?>" 
            placeholder="Search student..." 
            class="px-4 py-2 w-full border-2 border-[#b0977b] rounded-md bg-[#fffaf3] focus:outline-none focus:ring-2 focus:ring-[#8b6b4f]"
          >
          <button 
            type="submit" 
            class="bg-[#8b6b4f] hover:bg-[#6e523d] text-[#fdfaf5] px-5 py-2 rounded-md font-bold font-['Special_Elite'] transition"
          >
            Search
          </button>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto rounded-lg shadow-lg border border-[#4a3728] mt-6">
          <table class="w-full border-collapse">
            <thead class="bg-[#d8c3a5] text-[#3a2b20] font-['Special_Elite'] text-lg">
              <tr>
                <th class="py-3 px-4 border border-[#4a3728]">ID</th>
                <th class="py-3 px-4 border border-[#4a3728]">Lastname</th>
                <th class="py-3 px-4 border border-[#4a3728]">Firstname</th>
                <th class="py-3 px-4 border border-[#4a3728]">Email</th>
                <?php if ($current_role === 'admin'): ?>
                <th class="py-3 px-4 border border-[#4a3728]">Action</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach(html_escape($users) as $user): ?>
              <tr class="hover:bg-[#f3e8d7] transition duration-300 border-t border-[#4a3728] text-center">
                <td class="py-3 px-4 text-[#4a3728] font-semibold border border-[#4a3728]"><?=($user['id']);?></td>
                <td class="py-3 px-4 border border-[#4a3728]"><?=($user['last_name']);?></td>
                <td class="py-3 px-4 border border-[#4a3728]"><?=($user['first_name']);?></td>
                <td class="py-3 px-4 border border-[#4a3728]">
                  <span class="bg-[#fff2e0] text-[#6b4e3d] text-sm font-medium px-3 py-1 rounded-full shadow-inner">
                    <?=($user['email']);?>
                  </span>
                </td>
                <?php if ($current_role === 'admin'): ?>
                <td class="py-3 px-4 border border-[#4a3728]">
                  <a href="<?=site_url('users/update/'.$user['id']);?>" class="text-[#8b6b4f] hover:text-[#6e523d] font-bold">Update</a>
                  |
                  <a href="<?=site_url('users/delete/'.$user['id']);?>" onclick="return confirm('Are you sure you want to delete this record?');" class="text-red-700 hover:text-red-900 font-bold">Delete</a>
                </td>
                <?php endif; ?>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
          <?php if (isset($page)): ?>
            <div class="inline-flex gap-1 font-['Special_Elite']">
              <?= str_replace(
                [
                  '<a ',
                  '<strong class="z-10 bg-indigo-50 border-indigo-500 text-indigo-600 ">',
                  '</strong>'
                ],
                [
                  '<a class="px-3 py-1 rounded-md border border-[#8b6b4f] bg-[#fffaf3] hover:bg-[#e5d4bc] text-[#4a3728] transition" ',
                  '<span class="px-3 py-1 rounded-md bg-[#8b6b4f] text-[#fdfaf5] font-bold">',
                  '</span>'
                ],
                $page
              ); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </main>
  </div>

  <!-- Animation -->
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 1.2s ease-out; }
  </style>
</body>
</html>
