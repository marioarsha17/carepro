

<?php $__env->startSection('title', 'CarePro - Temukan Karir Impian Anda'); ?>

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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\carepro\resources\views/welcome.blade.php ENDPATH**/ ?>