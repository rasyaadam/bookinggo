

<?php $__env->startSection('title', 'Manajemen Lapangan'); ?>

<?php $__env->startSection('content'); ?>
<!-- Loading Overlay -->
<div x-data="{ loading: true }" x-show="loading" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-cloak x-init="setTimeout(() => loading = false, 200)">
    <div class="bg-white rounded-xl p-8 flex flex-col items-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mb-4"></div>
        <p class="text-gray-700">Memuat data...</p>
    </div>
</div>

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg" x-data="{
                    openRejectModal: false,
                    lapanganToReject: null,
                    rejectionReason: '',
                    
                    openDeleteModal: false,
                    lapanganToDelete: null,
                    
                    csrfToken: document.querySelector('input[name=\'_token\']').value,

                    handleStatusChange(event, lapanganId) {
                        if (event.target.value === 'rejected') {
                            event.preventDefault();
                            this.lapanganToReject = lapanganId;
                            this.openRejectModal = true;
                            // Reset dropdown to original value in case user cancels
                            const select = event.target;
                            setTimeout(() => {
                                const originalStatus = select.closest('tr').querySelector('select[name=status] option[selected]').value;
                                select.value = originalStatus;
                            }, 0);
                        } else {
                            event.target.form.submit();
                        }
                    },

                    async toggleIsPilihanStatus(lapanganId, newStatus) {
                        try {
                            const response = await fetch(`/admin/lapangan/${lapanganId}/toggle-is-pilihan`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': this.csrfToken,
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                },
                                body: JSON.stringify({ is_pilihan: newStatus }),
                            });
                            const data = await response.json();
                            if (data.success) {
                                // You might want to update the local state if not reloading page
                                // this.lapangans.find(l => l.id === lapanganId).is_pilihan = newStatus;
                                alert(data.message); // Use a toast or better notification
                            } else {
                                alert(data.message || 'Gagal mengubah status lapangan pilihan.');
                                // Revert UI if update failed
                                // this.lapangans.find(l => l.id === lapanganId).is_pilihan = !newStatus;
                            }
                        } catch (error) {
                            console.error('Error toggling is_pilihan status:', error);
                            alert('Terjadi kesalahan saat mengubah status.');
                            // Revert UI if network error
                            // this.lapangans.find(l => l.id === lapanganId).is_pilihan = !newStatus;
                        }
                    },

                    submitReject() {
                        if (!this.rejectionReason.trim()) {
                            alert('Alasan penolakan tidak boleh kosong.');
                            return;
                        }
                        const form = document.getElementById('rejectForm');
                        form.querySelector('[name=\'rejection_reason\']').value = this.rejectionReason;
                        form.action = `/admin/lapangan/${this.lapanganToReject}/status`;
                        form.submit();
                    },

                    showDeleteModal(lapanganId) {
                        this.lapanganToDelete = lapanganId;
                        this.openDeleteModal = true;
                    },

                    confirmDelete() {
                        const form = document.getElementById('deleteForm');
                        form.action = `/admin/lapangan/${this.lapanganToDelete}`;
                        form.submit();
                    }
                }"
    x-init="setTimeout(() => loading = false, 500)">

    <div class="p-6 bg-white border-b border-gray-200">

        <h3 class="text-2xl font-semibold text-gray-800 mb-6">Verifikasi Lapangan</h3>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg p-6 flex justify-between items-center transform hover:-translate-y-1 transition-transform duration-300">
                        <div>
                            <h4 class="text-lg font-medium opacity-80">Total Menunggu</h4>
                            <p class="text-4xl font-bold"><?php echo e($totalPending); ?></p>
                        </div>
                        <div class="bg-white bg-opacity-20 p-3 rounded-full">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-lg p-6 flex justify-between items-center transform hover:-translate-y-1 transition-transform duration-300">
                        <div>
                            <h4 class="text-lg font-medium opacity-80">Total Disetujui</h4>
                            <p class="text-4xl font-bold"><?php echo e($totalApproved); ?></p>
                        </div>
                        <div class="bg-white bg-opacity-20 p-3 rounded-full">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-red-500 to-red-600 text-white rounded-xl shadow-lg p-6 flex justify-between items-center transform hover:-translate-y-1 transition-transform duration-300">
                        <div>
                            <h4 class="text-lg font-medium opacity-80">Total Ditolak</h4>
                            <p class="text-4xl font-bold"><?php echo e($totalRejected); ?></p>
                        </div>
                        <div class="bg-white bg-opacity-20 p-3 rounded-full">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-gray-500 to-gray-600 text-white rounded-xl shadow-lg p-6 flex justify-between items-center transform hover:-translate-y-1 transition-transform duration-300">
                        <div>
                            <h4 class="text-lg font-medium opacity-80">Total Tidak Aktif</h4>
                            <p class="text-4xl font-bold"><?php echo e($totalInactive); ?></p>
                        </div>
                        <div class="bg-white bg-opacity-20 p-3 rounded-full">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        </div>
                    </div>
                </div>
                <!-- End Summary Cards -->
        
                <?php if(session('success')): ?>            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-md">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
         <?php if(session('error')): ?>
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-md">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- Filter Tabs -->
        <div class="mb-4 border-b border-gray-200">
            <nav class="flex space-x-4" aria-label="Tabs">
                <a href="<?php echo e(route('admin.lapangan.index', ['status' => 'pending'])); ?>" 
                   class="px-3 py-2 font-medium text-sm rounded-md <?php echo e(request('status', 'pending') == 'pending' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-500 hover:text-gray-700'); ?>">
                    Menunggu
                </a>
                <a href="<?php echo e(route('admin.lapangan.index', ['status' => 'approved'])); ?>"
                   class="px-3 py-2 font-medium text-sm rounded-md <?php echo e(request('status') == 'approved' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-500 hover:text-gray-700'); ?>">
                    Disetujui
                </a>
                <a href="<?php echo e(route('admin.lapangan.index', ['status' => 'rejected'])); ?>"
                   class="px-3 py-2 font-medium text-sm rounded-md <?php echo e(request('status') == 'rejected' ? 'bg-indigo-100 text-indigo-700' : 'text-gray-500 hover:text-gray-700'); ?>">
                    Ditolak
                </a>
            </nav>
        </div>

        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Lapangan</th>
                        <th scope="col" class="px-4 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Owner</th>
                        <th scope="col" class="px-2 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Lokasi</th>
                        <th scope="col" class="px-2 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Harga</th>
                        <th scope="col" class="px-2 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider">Pilihan</th>
                        <th scope="col" class="px-2 py-3 text-left text-[10px] font-bold text-gray-600 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-4 py-3 text-center text-[10px] font-bold text-gray-600 uppercase tracking-wider w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $lapangans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lapangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-12">
                                        <img src="<?php echo e($lapangan->image_url); ?>" alt="<?php echo e($lapangan->name); ?>" class="h-10 w-12 object-cover rounded-md">
                                    </div>
                                    <div class="ml-3">
                                        <a href="<?php echo e(route('admin.lapangan.show', $lapangan)); ?>" class="text-xs font-bold text-gray-900 hover:text-indigo-600 truncate max-w-[100px] block"><?php echo e($lapangan->name); ?></a>
                                        <div class="text-[9px] text-gray-400 font-bold uppercase"><?php echo e($lapangan->type); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-xs font-bold text-gray-800"><?php echo e($lapangan->owner->name ?? 'N/A'); ?></div>
                                <div class="text-[9px] text-gray-400"><?php echo e($lapangan->owner->email ?? 'N/A'); ?></div>
                            </td>
                            <td class="px-2 py-4 whitespace-nowrap text-[11px] text-gray-600 truncate max-w-[120px]">
                                <?php echo e($lapangan->short_alamat); ?>

                            </td>
                            <td class="px-2 py-4 whitespace-nowrap text-xs font-bold text-gray-800">
                                <?php echo e(number_format($lapangan->price_per_hour/1000, 0)); ?>k
                            </td>
                            <td class="px-2 py-4 whitespace-nowrap text-center">
                                <?php if($lapangan->status === 'approved'): ?>
                                    <div x-data="{ isPilihan: <?php echo e($lapangan->is_pilihan ? 'true' : 'false'); ?>, lapanganId: <?php echo e($lapangan->id); ?> }">
                                        <button @click="isPilihan = !isPilihan; toggleIsPilihanStatus(lapanganId, isPilihan)"
                                                class="relative inline-flex items-center h-5 rounded-full w-9 transition-colors focus:outline-none"
                                                :class="isPilihan ? 'bg-indigo-600' : 'bg-gray-200'">
                                            <span :class="isPilihan ? 'translate-x-4' : 'translate-x-1'"
                                                  class="inline-block w-3 h-3 transform bg-white rounded-full transition-transform duration-200 ease-in-out"></span>
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <span class="text-[10px] text-gray-400 italic font-bold">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-2 py-4 whitespace-nowrap">
                                <form method="POST" action="<?php echo e(route('admin.lapangan.updateStatus', $lapangan)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <select name="status"
                                            @change="handleStatusChange($event, <?php echo e($lapangan->id); ?>)"
                                            class="block w-full min-w-[100px] pl-2 pr-6 py-1 text-[10px] font-bold border-gray-300 focus:outline-none rounded-md
                                            <?php
                                                $statusClasses = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                                    'approved' => 'bg-green-100 text-green-800 border-green-300',
                                                    'rejected' => 'bg-red-100 text-red-800 border-red-300',
                                                    'inactive' => 'bg-gray-100 text-gray-800 border-gray-300',
                                                ];
                                                echo $statusClasses[$lapangan->status] ?? 'bg-gray-100 text-gray-800';
                                            ?>">
                                        <option value="pending" <?php if($lapangan->status == 'pending'): echo 'selected'; endif; ?>>Menunggu</option>
                                        <option value="approved" <?php if($lapangan->status == 'approved'): echo 'selected'; endif; ?>>Disetujui</option>
                                        <option value="rejected" <?php if($lapangan->status == 'rejected'): echo 'selected'; endif; ?>>Ditolak</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center justify-center space-x-1">
                                    <a href="<?php echo e(route('admin.lapangan.show', $lapangan)); ?>" class="p-1.5 rounded-md bg-gray-500 text-white hover:bg-gray-600 transition-colors" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <?php if($lapangan->status !== 'pending' && $lapangan->status !== 'rejected'): ?>
                                    <a href="<?php echo e(route('admin.lapangan.edit', $lapangan)); ?>" class="p-1.5 rounded-md bg-indigo-500 text-white hover:bg-indigo-600 transition-colors" title="Ubah">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L16.732 3.732z"></path></svg>
                                    </a>
                                    <?php endif; ?>
                                    <?php if($lapangan->status === 'approved'): ?>
                                    <button type="button" @click="showDeleteModal(<?php echo e($lapangan->id); ?>)" class="p-1.5 rounded-md bg-red-500 text-white hover:bg-red-600 transition-colors" title="Nonaktif">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                        <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak Ada Lapangan Ditemukan</h3>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Tidak ada lapangan dengan status "<?php echo e(request('status', 'pending')); ?>".
                                    </p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
         <div class="mt-6">
            <?php echo e($lapangans->appends(request()->query())->links()); ?>

        </div>
        <!-- Hidden forms for modal submissions -->
        <form id="rejectForm" method="POST" class="hidden">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="status" value="rejected">
            <input type="hidden" name="rejection_reason">
        </form>
        <form id="deleteForm" method="POST" class="hidden">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
        </form>


        <!-- Reject Reason Modal -->
        <div x-show="openRejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full flex items-center justify-center z-50" x-cloak>
            <div @click.away="openRejectModal = false" class="relative mx-auto p-6 border-t-4 border-red-500 w-full max-w-md shadow-xl rounded-lg bg-white">
                <div class="text-center">
                    <h3 class="text-xl font-semibold text-gray-800">Alasan Penolakan</h3>
                    <p class="text-sm text-gray-500 mt-2">Mohon berikan alasan mengapa lapangan ini ditolak.</p>
                    <div class="mt-4">
                        <textarea x-model="rejectionReason" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-500 focus:ring-opacity-50" rows="4" placeholder="Contoh: Foto lapangan tidak jelas, informasi tidak lengkap, dll..."></textarea>
                    </div>
                    <div class="flex justify-end items-center mt-6 space-x-4">
                        <button type="button" @click="openRejectModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400">
                            Batal
                        </button>
                        <button type="button" @click="submitReject()" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Kirim Penolakan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div x-show="openDeleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 overflow-y-auto h-full w-full flex items-center justify-center z-50" x-cloak>
            <div @click.away="openDeleteModal = false" class="relative mx-auto p-6 border-t-4 border-yellow-500 w-full max-w-md shadow-xl rounded-lg bg-white">
                <div class="text-center">
                    <h3 class="text-xl font-semibold text-gray-800">Konfirmasi Nonaktifkan</h3>
                    <p class="text-sm text-gray-500 mt-2">Anda yakin ingin menonaktifkan lapangan ini? Tindakan ini akan menyembunyikan lapangan dari pengguna tetapi tidak menghapusnya secara permanen.</p>
                    <div class="flex justify-end items-center mt-6 space-x-4">
                        <button type="button" @click="openDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400">
                            Batal
                        </button>
                        <button type="button" @click="confirmDelete()" class="px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md shadow-sm hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                            Ya, Nonaktifkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hantumalam\resources\views/admin/lapangan/index.blade.php ENDPATH**/ ?>