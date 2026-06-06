<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Register | Layanan Mandiri Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            margin: 0;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
        }

        /* Background slideshow */
        .bg-slideshow {
            position: fixed;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            animation: fadeBg 18s infinite;
            z-index: -2;
            filter: blur(6px) brightness(65%);
            transform: scale(1.1);
        }

        /* Gradient overlay */
        .bg-overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(30, 64, 175, 0.55),
                rgba(59, 130, 246, 0.35),
                rgba(14, 165, 233, 0.25)
            );
            z-index: -1;
        }

        @keyframes fadeBg {
            0% { opacity: 1; }
            33% { opacity: 0; }
            66% { opacity: 1; }
            100% { opacity: 1; }
        }

        /* Card animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .fade-card {
            animation: fadeIn .9s ease-out;
        }

        /* Particles */
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            filter: blur(6px);
            animation: floatUp 10s infinite ease-in-out;
        }

        @keyframes floatUp {
            0% { transform: translateY(0); opacity: .4; }
            50% { opacity: .8; }
            100% { transform: translateY(-100px); opacity: 0; }
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen relative">

    <!-- BACKGROUND -->
    <div id="bgImage" class="bg-slideshow"></div>
    <div class="bg-overlay"></div>

    <script>
        const bgImages = [
            "https://images.unsplash.com/photo-1581090700227-1e37b190418e",
            "https://images.unsplash.com/photo-1556761175-4b46a572b786",
            "https://images.unsplash.com/photo-1581091012184-5c7f3d7f6f3f",
            "https://images.unsplash.com/photo-1584433144859-1fc3ab64a957"
        ];

        let index = 0;
        const bgElement = document.getElementById("bgImage");

        function changeBackground() {
            bgElement.style.backgroundImage = `url('${bgImages[index]}')`;
            index = (index + 1) % bgImages.length;
        }

        changeBackground();
        setInterval(changeBackground, 6000);
    </script>

    <!-- Particles -->
    <span class="particle" style="width:40px;height:40px;left:12%;bottom:12%;"></span>
    <span class="particle" style="width:30px;height:30px;left:70%;bottom:18%;animation-duration:12s;"></span>
    <span class="particle" style="width:36px;height:36px;left:45%;bottom:10%;animation-duration:9s;"></span>

    <!-- REGISTER CARD -->
    <div
        class="fade-card w-full max-w-md p-8 rounded-2xl shadow-2xl
               bg-white/20 backdrop-blur-2xl border border-white/30">

        <!-- LOGO -->
        <div class="flex justify-center mb-5">
            <img src="{{ asset('assets/images/logo.jpeg') }}" class="w-36 drop-shadow-2xl">
        </div>

        <!-- TITLE -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-extrabold text-white tracking-wide">
                Daftar Akun Baru
            </h2>
            <p class="text-blue-100 text-sm mt-2 leading-relaxed">
                Buat akun untuk mengakses layanan mandiri dan pengajuan surat desa.
            </p>
        </div>

        <!-- FORM -->
        <form action="{{ route('register.process') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Nama -->
            <div>
                <label class="text-sm font-semibold text-blue-100">Nama Lengkap</label>
                <input type="text" name="name" required
                    class="w-full mt-1 px-4 py-2 rounded-lg
                           bg-white/30 text-white placeholder-blue-100
                           border border-white/30
                           focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Email -->
            <div>
                <label class="text-sm font-semibold text-blue-100">Email</label>
                <input type="email" name="email" required
                    class="w-full mt-1 px-4 py-2 rounded-lg
                           bg-white/30 text-white placeholder-blue-100
                           border border-white/30
                           focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Password -->
            <div>
                <label class="text-sm font-semibold text-blue-100">Password</label>
                <input type="password" name="password" required minlength="6"
                    class="w-full mt-1 px-4 py-2 rounded-lg
                           bg-white/30 text-white placeholder-blue-100
                           border border-white/30
                           focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Role -->
            <div>
                <label class="text-sm font-semibold text-blue-100">Role</label>
                <select name="role" required
                    class="w-full mt-1 px-4 py-2 rounded-lg
                           bg-white/30 text-white
                           border border-white/30
                           focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <option value="admin" class="text-black">Admin</option>
                    <option value="petugas" selected class="text-black">Petugas</option>
                </select>
            </div>

            <!-- Submit -->
            <button
                class="w-full py-2.5 rounded-lg font-semibold text-white text-lg
                       shadow-xl transition duration-300
                       bg-gradient-to-r from-blue-600 via-sky-500 to-cyan-500
                       hover:brightness-110">
                Daftar
            </button>
        </form>

        <!-- LOGIN LINK -->
        <p class="text-center mt-6 text-blue-100 text-sm">
            Sudah punya akun?
            <a href="{{ route('login.form') }}"
                class="font-semibold text-white hover:underline">
                Login
            </a>
        </p>
    </div>

</body>
</html>
