<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'CarePro - Platform Pencarian Kerja Terpercaya'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50">
    <header class="gradient-bg text-white shadow-lg fixed top-0 w-full z-40">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="bg-white text-purple-600 rounded-lg p-2 font-bold text-xl">CP</div>
                    <h1 class="text-2xl font-bold">CarePro</h1>
                </div>
                <div class="hidden md:flex space-x-6">
                    <a href="#beranda" class="hover:text-purple-200 transition-colors">Beranda</a>
                    <a href="#lowongan" class="hover:text-purple-200 transition-colors">Lowongan</a>
                    <a href="#tentang" class="hover:text-purple-200 transition-colors">Tentang</a>
                    <a href="#kontak" class="hover:text-purple-200 transition-colors">Kontak</a>
                </div>
                <div class="flex space-x-3">
                    <button onclick="showLoginModal()" class="bg-white text-purple-600 px-4 py-2 rounded-lg font-semibold hover:bg-purple-50 transition-colors">Masuk</button>
                    <button onclick="showRegisterModal()" class="bg-purple-800 px-4 py-2 rounded-lg font-semibold hover:bg-purple-900 transition-colors">Daftar</button>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-purple-600 text-white rounded-lg p-2 font-bold text-xl">CP</div>
                        <h4 class="text-xl font-bold">CarePro</h4>
                    </div>
                    <p class="text-gray-400">Platform pencarian kerja terpercaya untuk menghubungkan talenta dengan peluang terbaik.</p>
                </div>
                <div>
                    <h5 class="font-semibold mb-4">Untuk Pencari Kerja</h5>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Cari Lowongan</a></li>
                        <li><a href="#" class="hover:text-white">Buat CV</a></li>
                        <li><a href="#" class="hover:text-white">Tips Karir</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-semibold mb-4">Untuk Perusahaan</h5>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Post Lowongan</a></li>
                        <li><a href="#" class="hover:text-white">Cari Kandidat</a></li>
                        <li><a href="#" class="hover:text-white">Paket Premium</a></li>
                    </ul>
                </div>
                <div>
                    <h5 class="font-semibold mb-4">Ikuti Kami</h5>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white">Facebook</a>
                        <a href="#" class="text-gray-400 hover:text-white">LinkedIn</a>
                        <a href="#" class="text-gray-400 hover:text-white">Instagram</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 CarePro. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Masuk ke CarePro</h3>
                <button onclick="closeModal('loginModal')" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form onsubmit="handleLogin(event)">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg font-semibold hover:bg-purple-700 transition-colors">Masuk</button>
            </form>
            <p class="text-center mt-4 text-gray-600">Belum punya akun? <a href="#" onclick="showRegisterModal(); closeModal('loginModal')" class="text-purple-600 hover:underline">Daftar di sini</a></p>
        </div>
    </div>

    <div id="registerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Daftar di CarePro</h3>
                <button onclick="closeModal('registerModal')" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form onsubmit="handleRegister(event)">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Tipe Akun</label>
                    <select required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="">Pilih tipe akun</option>
                        <option value="jobseeker">Pencari Kerja</option>
                        <option value="employer">Perusahaan</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg font-semibold hover:bg-purple-700 transition-colors">Daftar</button>
            </form>
            <p class="text-center mt-4 text-gray-600">Sudah punya akun? <a href="#" onclick="showLoginModal(); closeModal('registerModal')" class="text-purple-600 hover:underline">Masuk di sini</a></p>
        </div>
    </div>

    <div id="createJobModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Buat Lowongan Pekerjaan</h3>
                <button onclick="closeModal('createJobModal')" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form onsubmit="handleCreateJob(event)">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Judul Pekerjaan</label>
                        <input type="text" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Perusahaan</label>
                        <input type="text" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Lokasi</label>
                        <input type="text" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Tipe Pekerjaan</label>
                        <select required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="">Pilih tipe</option>
                            <option value="full-time">Full Time</option>
                            <option value="part-time">Part Time</option>
                            <option value="contract">Kontrak</option>
                            <option value="internship">Magang</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Gaji (Opsional)</label>
                    <input type="text" placeholder="Contoh: Rp 5.000.000 - 8.000.000" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Pekerjaan</label>
                    <textarea required rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Persyaratan</label>
                    <textarea required rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                </div>
                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition-colors">Posting Lowongan</button>
            </form>
        </div>
    </div>

    <script>
        // Sample job data
        let jobs = [{
            title: "Frontend Developer",
            company: "Tech Innovate",
            location: "Jakarta",
            type: "Full Time",
            salary: "Rp 8.000.000 - 12.000.000",
            description: "Mencari frontend developer berpengalaman untuk mengembangkan aplikasi web modern.",
            posted: "2 hari yang lalu"
        }, {
            title: "Digital Marketing Specialist",
            company: "Creative Agency",
            location: "Bandung",
            type: "Full Time",
            salary: "Rp 5.000.000 - 8.000.000",
            description: "Bertanggung jawab untuk strategi digital marketing dan campaign management.",
            posted: "1 hari yang lalu"
        }, {
            title: "Data Analyst",
            company: "DataCorp",
            location: "Surabaya",
            type: "Full Time",
            salary: "Rp 7.000.000 - 10.000.000",
            description: "Menganalisis data untuk memberikan insights bisnis yang valuable.",
            posted: "3 hari yang lalu"
        }, {
            title: "UI/UX Designer",
            company: "Design Studio",
            location: "Yogyakarta",
            type: "Part Time",
            salary: "Rp 4.000.000 - 6.000.000",
            description: "Merancang user interface dan user experience untuk aplikasi mobile dan web.",
            posted: "1 hari yang lalu"
        }, {
            title: "Content Writer",
            company: "Media Plus",
            location: "Jakarta",
            type: "Contract",
            salary: "Rp 3.500.000 - 5.000.000",
            description: "Menulis konten berkualitas untuk website, blog, dan media sosial.",
            posted: "4 hari yang lalu"
        }, {
            title: "Software Engineer",
            company: "StartupTech",
            location: "Bali",
            type: "Full Time",
            salary: "Rp 9.000.000 - 15.000.000",
            description: "Mengembangkan dan maintain aplikasi backend dengan teknologi terkini.",
            posted: "2 hari yang lalu"
        }];

        // Display jobs
        function displayJobs(jobsToShow = jobs.slice(0, 6)) {
            const jobListings = document.getElementById('jobListings');
            if (!jobListings) return; // Jangan jalankan jika elemen tidak ada
            jobListings.innerHTML = '';

            jobsToShow.forEach(job => {
                const jobCard = `
                    <div class="bg-white rounded-lg shadow-md p-6 card-hover">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="text-xl font-semibold text-gray-800 mb-2">${job.title}</h4>
                                <p class="text-purple-600 font-medium">${job.company}</p>
                            </div>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">${job.type}</span>
                        </div>
                        <div class="flex items-center text-gray-600 mb-3">
                            <span class="mr-4">📍 ${job.location}</span>
                            <span>💰 ${job.salary}</span>
                        </div>
                        <p class="text-gray-600 mb-4">${job.description}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">${job.posted}</span>
                            <button onclick="applyJob('${job.title}')" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">Lamar Sekarang</button>
                        </div>
                    </div>
                `;
                jobListings.innerHTML += jobCard;
            });
        }

        // Modal functions
        function showLoginModal() {
            document.getElementById('loginModal').classList.remove('hidden');
            document.getElementById('loginModal').classList.add('flex');
        }

        function showRegisterModal() {
            document.getElementById('registerModal').classList.remove('hidden');
            document.getElementById('registerModal').classList.add('flex');
        }

        function showCreateJobModal() {
            document.getElementById('createJobModal').classList.remove('hidden');
            document.getElementById('createJobModal').classList.add('flex');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
            document.getElementById(modalId).classList.remove('flex');
        }

        // Form handlers
        function handleLogin(event) {
            event.preventDefault();
            alert('Fitur login akan segera tersedia! Ini adalah demo website CarePro.');
            closeModal('loginModal');
        }

        function handleRegister(event) {
            event.preventDefault();
            alert('Pendaftaran berhasil! Selamat datang di CarePro. (Demo)');
            closeModal('registerModal');
        }

        function handleCreateJob(event) {
            event.preventDefault();
            const formData = new FormData(event.target);
            const newJob = {
                title: event.target[0].value,
                company: event.target[1].value,
                location: event.target[2].value,
                type: event.target[3].value,
                salary: event.target[4].value || 'Gaji dapat dinegosiasi',
                description: event.target[5].value,
                posted: 'Baru saja'
            };

            jobs.unshift(newJob);
            displayJobs();
            alert('Lowongan berhasil dibuat dan dipublikasikan!');
            closeModal('createJobModal');
            event.target.reset();
        }

        // Other functions
        function searchJobs() {
            alert('Fitur pencarian akan menampilkan hasil yang relevan. (Demo)');
        }

        function applyJob(jobTitle) {
            alert(`Anda akan melamar untuk posisi: ${jobTitle}. Fitur ini akan mengarahkan ke halaman aplikasi. (Demo)`);
        }

        function loadMoreJobs() {
            displayJobs(jobs);
            alert('Semua lowongan telah ditampilkan!');
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            displayJobs();
        });

        // Close modals when clicking outside
        window.onclick = function(event) {
            const modals = ['loginModal', 'registerModal', 'createJobModal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target === modal) {
                    closeModal(modalId);
                }
            });
        }
    </script>
    
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML = "window.__CF$cv$params={r:'962fce12d06d9185',t:'MTc1MzE1NDQ1NS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                    b.getElementsByTagName('head')[0].appendChild(d)
                }
            }
            if (document.body) {
                var a = document.createElement('iframe');
                a.height = 1;
                a.width = 1;
                a.style.position = 'absolute';
                a.style.top = 0;
                a.style.left = 0;
                a.style.border = 'none';
                a.style.visibility = 'hidden';
                document.body.appendChild(a);
                if ('loading' !== document.readyState) c();
                else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                else {
                    var e = document.onreadystatechange || function() {};
                    document.onreadystatechange = function(b) {
                        e(b);
                        'loading' !== document.readyState && (document.onreadystatechange = e, c())
                    }
                }
            }
        })();
    </script>
</body>

</html><?php /**PATH C:\Users\hp\carepro\resources\views/layouts/app.blade.php ENDPATH**/ ?>