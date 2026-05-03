<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chirper</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-white min-h-screen">

    <nav class="flex items-center justify-between px-10 py-5 border-b border-gray-800">
        <h1 class="text-3xl font-bold text-cyan-400">Chirper</h1>

        <div class="space-x-4">
            <a href="#" class="hover:text-cyan-400 transition">Home</a>
            <a href="#" class="hover:text-cyan-400 transition">Explore</a>
            <a href="#" class="hover:text-cyan-400 transition">About</a>
        </div>
    </nav>

    <section class="max-w-6xl mx-auto px-10 py-20 grid md:grid-cols-2 gap-10 items-center">

        <div>
            <h2 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">
                Share Your Thoughts
                <span class="text-cyan-400">With The World</span>
            </h2>

            <p class="text-gray-400 text-lg mb-8 leading-relaxed">
                Chirper adalah aplikasi microblog modern menggunakan Laravel.
                Tulis ide, berbagi cerita, dan terhubung dengan semua orang.
            </p>

            <div class="flex gap-4">
                <button class="bg-cyan-500 hover:bg-cyan-600 px-6 py-3 rounded-xl font-semibold transition shadow-lg shadow-cyan-500/20">
                    Get Started
                </button>

                <button class="border border-gray-700 hover:border-cyan-400 px-6 py-3 rounded-xl font-semibold transition">
                    Learn More
                </button>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-3xl p-8 shadow-2xl">
            <div class="space-y-6">

                <div class="bg-gray-800 rounded-2xl p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 bg-cyan-500 rounded-full"></div>
                        <div>
                            <h3 class="font-bold">Faris</h3>
                            <p class="text-gray-400 text-sm">@farisdev</p>
                        </div>
                    </div>

                    <p class="text-gray-300">
                        Baru berhasil setup Laravel + Tailwind di Laragon 🔥
                    </p>
                </div>

                <div class="bg-gray-800 rounded-2xl p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 bg-pink-500 rounded-full"></div>
                        <div>
                            <h3 class="font-bold">Developer</h3>
                            <p class="text-gray-400 text-sm">@webcreator</p>
                        </div>
                    </div>

                    <p class="text-gray-300">
                        UI Chirper sekarang jadi lebih modern dan keren 🚀
                    </p>
                </div>

            </div>
        </div>

    </section>

</body>
</html>
