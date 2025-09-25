<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login E-Office</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f5f5dc] flex items-center justify-center min-h-screen">

  <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-lg border border-[#e0d5c3]">
    <h1 class="text-2xl font-bold mb-6 text-center text-[#6b4f4f]">Login E-Office</h1>

    <!-- Alert error -->
    @if($errors->any())
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
        <ul class="list-disc pl-5">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="/login" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="block text-[#6b4f4f] mb-1">Email</label>
        <input type="email" name="email" id="email" placeholder="Email" required
          class="w-full px-4 py-2 border border-[#d4c4b2] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#8d6e63]">
      </div>

      <div>
        <label for="password" class="block text-[#6b4f4f] mb-1">Password</label>
        <input type="password" name="password" id="password" placeholder="Password" required
          class="w-full px-4 py-2 border border-[#d4c4b2] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#8d6e63]">
      </div>

      <button type="submit"
        class="w-full bg-[#6b4f4f] text-white py-2 rounded-lg font-semibold hover:bg-[#8d6e63] transition-colors">
        Login
      </button>
    </form>

    <p class="mt-6 text-sm text-gray-600 text-center">
      Gunakan akun test:<br>
      admin@example.com / pembuat@example.com / pemeriksa@example.com / penandatangan@example.com<br>
      Password: <code>password</code>
    </p>
  </div>

</body>
</html>
