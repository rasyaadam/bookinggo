

<?php $__env->startSection('title', 'Detail Lapangan'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="lapanganDetailPage(
        <?php echo e(Js::from($lapangan)); ?>,
        '<?php echo e(route('admin.lapangan.updateStatus', $lapangan)); ?>',
        '<?php echo e(route('admin.lapangan.updateAdminNote', $lapangan)); ?>',
        '<?php echo e(csrf_token()); ?>'
    )">
    
    <!-- Toast Notification -->
    <div x-show="toast.visible"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform opacity-0 translate-y-2"
         x-transition:enter-end="transform opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="transform opacity-100 translate-y-0"
         x-transition:leave-end="transform opacity-0 translate-y-2"
         class="fixed bottom-5 right-5 px-6 py-3 rounded-lg shadow-lg text-white z-50"
         :class="toast.type === 'success' ? 'bg-green-500' : 'bg-red-500'"
         x-cloak>
        <span x-text="toast.message"></span>
    </div>
    
    <!-- Header Section (Back button, Title, Location) -->
    <div class="mb-6 bg-white p-6 rounded-xl shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <a href="<?php echo e(route('admin.lapangan.index', ['status' => $lapangan->status])); ?>" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar Verifikasi
            </a>
        </div>
        <div class="flex items-center">
            <h2 class="text-3xl font-bold text-gray-800 mr-3" x-text="lapangan.name"></h2>
            <?php 
                $typeBadges = [
                    'Futsal' => 'bg-blue-100 text-blue-800',
                    'Badminton' => 'bg-teal-100 text-teal-800',
                    'Basket' => 'bg-purple-100 text-purple-800',
                    'Mini Soccer' => 'bg-green-100 text-green-800',
                    'Tenis' => 'bg-indigo-100 text-indigo-800',
                    'Tenis Meja' => 'bg-pink-100 text-pink-800',
                ];
            ?>
            <span class="px-3 py-1 text-xs font-semibold rounded-full <?php echo e($typeBadges[$lapangan->type] ?? 'bg-gray-100 text-gray-800'); ?>">
                <?php echo e(ucfirst($lapangan->type)); ?>

            </span>
        </div>
        <p class="text-sm text-gray-500 mt-1" x-text="lapangan.alamat"></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content Area (Left Column) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Image Gallery Card -->
            <div class="bg-white p-6 rounded-xl shadow-sm" x-data="{ mainImage: '<?php echo e($lapangan->all_image_urls[0] ?? ''); ?>', allImages: <?php echo e(json_encode($lapangan->all_image_urls)); ?> }">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Galeri Foto</h3>
                <?php if(count($lapangan->all_image_urls) > 0): ?>
                    <div class="mb-4 aspect-w-16 aspect-h-9 rounded-lg overflow-hidden shadow-md">
                        <img x-bind:src="mainImage" alt="Foto Lapangan" class="w-full h-full object-cover">
                    </div>
                    <div class="grid grid-cols-5 gap-2">
                        <template x-for="(imgUrl, index) in allImages" :key="index">
                            <img :src="imgUrl" @click="mainImage = imgUrl" class="w-full h-20 object-cover rounded-md cursor-pointer border-2 border-transparent hover:border-indigo-500 transition-all duration-200" :class="{ 'border-indigo-500': imgUrl === mainImage }">
                        </template>
                    </div>
                <?php else: ?>
                    <div class="w-full h-48 bg-gray-100 rounded-lg flex flex-col items-center justify-center border-2 border-dashed border-gray-300">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="mt-2 text-sm font-medium text-gray-500">Owner belum mengunggah foto</span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Detail Lapangan Card -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Detail Lapangan</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Jenis Olahraga</dt>
                        <dd class="mt-1 text-base text-gray-900" x-text="lapangan.type"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Deskripsi</dt>
                        <dd class="mt-1 text-base text-gray-900 prose max-w-none" x-html="lapangan.description || '-'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Harga per Jam</dt>
                        <dd class="mt-1 text-base text-gray-900 font-semibold" x-text="formatCurrency(lapangan.price_per_hour)"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Fasilitas</dt>
                        <dd class="mt-1">
                            <template x-if="lapangan.fasilitas && lapangan.fasilitas.length > 0">
                                <div class="flex flex-wrap gap-2">
                                    <template x-for="fasilitas in lapangan.fasilitas" :key="fasilitas">
                                        <span class="bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-0.5 rounded-full" x-text="fasilitas"></span>
                                    </template>
                                </div>
                            </template>
                            <template x-if="!lapangan.fasilitas || lapangan.fasilitas.length === 0">
                                <p class="text-base text-gray-500">Tidak ada data fasilitas.</p>
                            </template>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Sidebar Area (Right Column) -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Action Card (Approve/Reject) -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Aksi Verifikasi</h3>
                <div class="space-y-4">
                    <template x-if="lapangan.status === 'pending'">
                        <div class="space-y-4">
                            <button @click.prevent="updateStatus('approved')" :disabled="isSubmitting" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors flex items-center justify-center disabled:opacity-50">
                                <svg x-show="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <svg x-show="!isSubmitting" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span x-text="isSubmitting ? 'Memproses...' : 'Setujui Lapangan'"></span>
                            </button>
                            <button @click="openRejectModal = true" :disabled="isSubmitting" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors flex items-center justify-center disabled:opacity-50">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Tolak Lapangan
                            </button>
                        </div>
                    </template>
                    <template x-if="lapangan.status !== 'pending'">
                        <div class="space-y-4">
                            <div class="p-3 text-sm text-gray-700 bg-gray-100 rounded-lg">
                                Lapangan ini berstatus <strong x-text="{pending: 'Menunggu', approved: 'Disetujui', rejected: 'Ditolak', inactive: 'Tidak Aktif'}[lapangan.status] || lapangan.status"></strong>.
                            </div>
                            <button @click.prevent="updateStatus('pending')" :disabled="isSubmitting" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center disabled:opacity-50">
                                <svg x-show="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <svg x-show="!isSubmitting" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span x-text="isSubmitting ? 'Memproses...' : 'Ubah ke Menunggu'"></span>
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Reject Reason Modal -->
                <div x-show="openRejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full flex items-center justify-center z-50" x-cloak>
                    <div @click.away="openRejectModal = false" class="relative mx-auto p-6 border-t-4 border-red-500 w-full max-w-md shadow-xl rounded-lg bg-white">
                        <div class="text-center">
                            <h3 class="text-xl font-semibold text-gray-800">Alasan Penolakan</h3>
                            <p class="text-sm text-gray-500 mt-2">Mohon berikan alasan mengapa lapangan ini ditolak.</p>
                            <div class="mt-4">
                                <textarea x-model="rejectionReason" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50" rows="4" placeholder="Contoh: Foto lapangan tidak jelas, informasi tidak lengkap, dll..." required></textarea>
                            </div>
                            <div class="flex justify-end items-center mt-6 space-x-4">
                                <button type="button" @click="openRejectModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400">
                                    Batal
                                </button>
                                <button type="button" @click.prevent="updateStatus('rejected')" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    Kirim Penolakan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Admin Note Card -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Catatan Internal</h3>
                <div>
                    <label for="admin_note" class="sr-only">Admin Note</label>
                    <select id="admin_note" x-model="lapangan.admin_note" @change="updateAdminNote($event.target.value)" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                        <option value="Tidak ada">Tidak ada</option>
                        <option value="Perlu survey">Perlu survey</option>
                        <option value="Data tidak lengkap">Data tidak lengkap</option>
                        <option value="Foto tidak valid">Foto tidak valid</option>
                    </select>
                    <p class="mt-2 text-xs text-gray-500">Catatan ini hanya terlihat oleh admin.</p>
                </div>
            </div>

            <!-- Status & Owner Info Card -->
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-3">Informasi Tambahan</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status Verifikasi</dt>
                        <dd class="mt-1">
                            <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full" 
                                  :class="{
                                      'bg-yellow-100 text-yellow-800': lapangan.status === 'pending',
                                      'bg-green-100 text-green-800': lapangan.status === 'approved',
                                      'bg-red-100 text-red-800': lapangan.status === 'rejected',
                                      'bg-gray-100 text-gray-800': lapangan.status === 'inactive'
                                  }"
                                  x-text="{pending: 'Menunggu', approved: 'Disetujui', rejected: 'Ditolak', inactive: 'Tidak Aktif'}[lapangan.status] || lapangan.status">
                            </span>
                        </dd>
                    </div>
                    <template x-if="lapangan.rejection_reason">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Alasan Penolakan</dt>
                            <dd class="mt-1 p-3 bg-red-50 text-red-700 text-base rounded-md" x-text="lapangan.rejection_reason"></dd>
                        </div>
                    </template>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nama Owner</dt>
                        <dd class="mt-1 text-base text-gray-900 hover:text-indigo-600 transition">
                            <a :href="'<?php echo e(route('admin.owners.index')); ?>?search=' + encodeURIComponent(lapangan.owner.name)" x-text="lapangan.owner.name || 'N/A'"></a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Email Owner</dt>
                        <dd class="mt-1 text-base text-gray-900" x-text="lapangan.owner.email || 'N/A'"></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tanggal Pengajuan</dt>
                        <dd class="mt-1 text-base text-gray-900" x-text="formatDate(lapangan.created_at)"></dd>
                    </div>
                    <template x-if="lapangan.verified_at">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Disetujui</dt>
                            <dd class="mt-1 text-base text-gray-900" x-text="formatDate(lapangan.verified_at)"></dd>
                        </div>
                    </template>
                    <template x-if="lapangan.rejected_at">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Tanggal Ditolak</dt>
                            <dd class="mt-1 text-base text-gray-900" x-text="formatDate(lapangan.rejected_at)"></dd>
                        </div>
                    </template>
                </dl>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function lapanganDetailPage(initialLapangan, updateStatusUrl, updateAdminNoteUrl, csrfToken) {
        return {
            lapangan: initialLapangan,
            isSubmitting: false,
            openRejectModal: false,
            rejectionReason: '',
            toast: {
                visible: false,
                message: '',
                type: 'success',
            },
            
            async updateStatus(newStatus) {
                if (newStatus === 'rejected' && !this.rejectionReason.trim()) {
                    this.showToast('Alasan penolakan tidak boleh kosong.', 'error');
                    return;
                }

                this.isSubmitting = true;
                
                try {
                    const response = await fetch(updateStatusUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            status: newStatus,
                            rejection_reason: newStatus === 'rejected' ? this.rejectionReason : null
                        })
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Terjadi kesalahan server.');
                    }
                    
                    this.lapangan.status = data.new_status;
                    if(newStatus === 'rejected') {
                        this.lapangan.rejection_reason = this.rejectionReason;
                    } else {
                        this.lapangan.rejection_reason = null;
                    }
                    
                    this.showToast(data.message || 'Status berhasil diperbarui.', 'success');
                    this.openRejectModal = false;
                    this.rejectionReason = '';

                } catch (error) {
                    this.showToast(error.message, 'error');
                } finally {
                    this.isSubmitting = false;
                }
            },

            async updateAdminNote(note) {
                try {
                    const response = await fetch(updateAdminNoteUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ admin_note: note })
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Gagal menyimpan catatan.');
                    }
                    
                    this.lapangan.admin_note = note;
                    this.showToast(data.message || 'Catatan berhasil disimpan.', 'success');

                } catch (error) {
                    this.showToast(error.message, 'error');
                }
            },
            
            showToast(message, type = 'success') {
                this.toast.message = message;
                this.toast.type = type;
                this.toast.visible = true;
                setTimeout(() => {
                    this.toast.visible = false;
                }, 3000);
            },

            formatCurrency(value) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
            },

            formatDate(dateString) {
                if (!dateString) return '-';
                return new Date(dateString).toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }
        }
    }
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hantumalam\resources\views/admin/lapangan/show.blade.php ENDPATH**/ ?>