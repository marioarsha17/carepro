



<?php $__env->startSection('content'); ?>


<section id="beranda" class="gradient-bg text-white pt-36 pb-20">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-5xl font-bold mb-6">Temukan Karir Impian Anda</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">CarePro menghubungkan talenta terbaik dengan perusahaan terpercaya. Mulai perjalanan karir Anda hari ini!</p>
        <div class="bg-white rounded-lg p-6 max-w-4xl mx-auto shadow-xl">
            <div class="flex flex-col md:flex-row gap-4">
                <input type="text" placeholder="Posisi atau kata kunci..." class="flex-1 px-4 py-3 border border-gray-300 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                <input type="text" placeholder="Lokasi..." class="flex-1 px-4 py-3 border border-gray-300 rounded-lg text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                <button onclick="searchJobs()" class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition-colors">Cari Kerja</button>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-purple-600 mb-2">10,000+</div>
                <div class="text-gray-600">Lowongan Aktif</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-purple-600 mb-2">5,000+</div>
                <div class="text-gray-600">Perusahaan Terdaftar</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-purple-600 mb-2">50,000+</div>
                <div class="text-gray-600">Pencari Kerja</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-purple-600 mb-2">95%</div>
                <div class="text-gray-600">Tingkat Kepuasan</div>
            </div>
        </div>
    </div>
</section>

<section id="lowongan" class="py-16 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h3 class="text-3xl font-bold text-gray-800 mb-4">Lowongan Terbaru</h3>
            <p class="text-gray-600">Temukan peluang karir terbaik dari perusahaan terpercaya</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="jobListings">
            </div>
        <div class="text-center mt-12">
            <button onclick="showCreateJobModal()" class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors mr-4">+ Buat Lowongan</button>
            <button onclick="loadMoreJobs()" class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition-colors">Lihat Semua Lowongan</button>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
     <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h3 class="text-3xl font-bold text-gray-800 mb-4">Mengapa Memilih CarePro?</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-6 card-hover bg-gray-50 rounded-lg">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">🎯</span>
                </div>
                <h4 class="text-xl font-semibold mb-3">Pencarian Tepat Sasaran</h4>
                <p class="text-gray-600">Algoritma canggih yang mencocokkan skill dan preferensi Anda dengan lowongan yang tepat</p>
            </div>
            <div class="text-center p-6 card-hover bg-gray-50 rounded-lg">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">🏢</span>
                </div>
                <h4 class="text-xl font-semibold mb-3">Perusahaan Terpercaya</h4>
                <p class="text-gray-600">Bermitra dengan perusahaan-perusahaan terbaik di Indonesia</p>
            </div>
            <div class="text-center p-6 card-hover bg-gray-50 rounded-lg">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl">⚡</span>
                </div>
                <h4 class="text-xl font-semibold mb-3">Proses Cepat</h4>
                <p class="text-gray-600">Lamar pekerjaan dengan mudah dan dapatkan respon lebih cepat</p>
            </div>
        </div>
    </div>
</section>

<section id="tentang" class="py-16 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h3 class="text-3xl font-bold text-gray-800 mb-6">Tentang CarePro</h3>
            <p class="text-lg text-gray-600 mb-8">CarePro adalah platform pencarian kerja terdepan di Indonesia yang menghubungkan talenta terbaik dengan perusahaan-perusahaan terpercaya. Kami berkomitmen untuk membantu setiap individu menemukan karir yang sesuai dengan passion dan kemampuan mereka.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-12">
                <div class="text-left">
                    <h4 class="text-xl font-semibold mb-4 text-purple-600">Untuk Pencari Kerja</h4>
                    <ul class="space-y-2 text-gray-600">
                        <li>✓ Akses ke ribuan lowongan kerja</li>
                        <li>✓ Profile builder yang mudah</li>
                        <li>✓ Notifikasi lowongan sesuai kriteria</li>
                        <li>✓ Tips karir dan interview</li>
                    </ul>
                </div>
                <div class="text-left">
                    <h4 class="text-xl font-semibold mb-4 text-purple-600">Untuk Perusahaan</h4>
                    <ul class="space-y-2 text-gray-600">
                        <li>✓ Posting lowongan dengan mudah</li>
                        <li>✓ Database kandidat berkualitas</li>
                        <li>✓ Tools screening yang efektif</li>
                        <li>✓ Analytics dan reporting</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="kontak" class="py-16 bg-white">
    <div class="container mx-auto px-6">
        <div class="max-w-2xl mx-auto text-center">
            <h3 class="text-3xl font-bold text-gray-800 mb-6">Hubungi Kami</h3>
            <p class="text-gray-600 mb-8">Ada pertanyaan? Tim kami siap membantu Anda</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="text-center">
                    <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-xl">📧</span>
                    </div>
                    <p class="font-semibold">Email</p>
                    <p class="text-gray-600">info@carepro.id</p>
                </div>
                <div class="text-center">
                    <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-xl">📞</span>
                    </div>
                    <p class="font-semibold">Telepon</p>
                    <p class="text-gray-600">+62 21 1234 5678</p>
                </div>
                <div class="text-center">
                    <div class="bg-purple-100 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-xl">📍</span>
                    </div>
                    <p class="font-semibold">Alamat</p>
                    <p class="text-gray-600">Jakarta, Indonesia</p>
                </div>
            </div>
        </div>
    </div>
</section>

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

<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\carepro\resources\views/home.blade.php ENDPATH**/ ?>