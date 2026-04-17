


<?php $__env->startSection('title', 'Kelola User'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6" x-data="userPage()" x-init="initPage()">
    <!-- Loading Overlay -->
    <div x-show="loading" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-cloak>
        <div class="bg-white rounded-xl p-8 flex flex-col items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mb-4"></div>
            <p class="text-gray-700">Memuat data...</p>
        </div>
    </div>

    <!-- Header Section -->
    <div class="mb-4">
        <div class="flex justify-end items-center">
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('admin.users.create')); ?>"
                        class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-5 py-2.5 rounded-lg font-medium flex items-center shadow-md transition-all duration-300 hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah User
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-4">
        <!-- Total Users Card -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg transform transition-transform hover:scale-[1.02]">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total User</p>
                    <h3 class="text-3xl font-bold mt-1" x-text="stats.total">0</h3>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Active Users Card -->
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl p-6 text-white shadow-lg transform transition-transform hover:scale-[1.02]">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">User Aktif</p>
                    <h3 class="text-3xl font-bold mt-1" x-text="stats.active">0</h3>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Inactive Users Card -->
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-xl p-6 text-white shadow-lg transform transition-transform hover:scale-[1.02]">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-amber-100 text-sm font-medium">User Tidak Aktif</p>
                    <h3 class="text-3xl font-bold mt-1" x-text="stats.inactive">0</h3>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Total Pelanggan Card (Adjusted from Lapangan) -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg transform transition-transform hover:scale-[1.02]">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Total Pelanggan</p>
                    <h3 class="text-3xl font-bold mt-1" x-text="stats.total_pelanggan">0</h3>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 18.72a9.094 9.094 0 003.741-.479A3 3 0 0021 16.5v-2.5m-18 5.479a9.094 9.094 0 01-3.741-.479A3 3 0 003 16.5v-2.5M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3h2m-2 4h2m-4 2h4M9 9h.01M15 15h.01"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex-1">
                <div class="relative max-w-lg">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" x-model="searchQuery" @input.debounce.300ms="searchUsers()" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" placeholder="Cari nama, email, atau telepon...">
                </div>
            </div>
            <div class="flex items-center gap-3">
                <select x-model="statusFilter" @change="searchUsers()" class="border border-gray-300 rounded-lg pl-4 pr-8 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition text-gray-700 bg-white">
                    <option value="all">Semua Status</option>
                    <option value="1">Aktif</option>
                    <option value="0">Tidak Aktif</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="user in users.data" :key="user.id">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold" :class="getAvatarColor(user.name)">
                                        <span x-text="getInitials(user.name)"></span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900" x-text="user.name"></div>
                                        <div class="text-xs text-gray-500" x-text="'ID: USR' + String(user.id).padStart(3, '0')"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900" x-text="user.email"></div>
                                <div class="text-xs text-gray-500" x-text="user.phone_number || 'No phone'"></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="user.role"></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <button @click="toggleStatus(user)"
                                            class="relative inline-flex items-center h-5 rounded-full w-9 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                            :class="user.status ? 'bg-indigo-600' : 'bg-rose-500'">
                                        <span class="sr-only">Toggle Status</span>
                                        <span class="inline-block w-3 h-3 transform bg-white rounded-full transition-transform"
                                              :class="{ 'translate-x-5': user.status, 'translate-x-1': !user.status }"></span>
                                    </button>
                                    <span class="text-sm font-medium" :class="user.status ? 'text-green-600' : 'text-red-600'" x-text="user.status ? 'Aktif' : 'Tidak Aktif'"></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="formatDate(user.created_at)"></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <a :href="`<?php echo e(route('admin.users.edit', ':userId')); ?>`.replace(':userId', user.id)" class="p-2 rounded-lg bg-indigo-500 text-white hover:bg-indigo-600 transition-colors" title="Ubah">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L16.732 3.732z"></path></svg>
                                    </a>
                                    <button @click="confirmDelete(user.id, user.name)" class="p-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!loading && users.data.length === 0">
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">Tidak ada data user.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200" id="paginationContainer">
            <!-- Pagination links will be injected here -->
        </div>
    </div>

    <!-- Modals -->
    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" @keydown.escape.window="closeDeleteModal()" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60" x-cloak>
         <div @click.away="closeDeleteModal()" class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 p-6 text-center transform transition-all">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Hapus User</h3>
            <div class="mt-2 px-7 py-3">
                <p class="sm:text-sm text-gray-500">Anda yakin ingin menghapus user <strong x-text="deleteUserName"></strong>? Aksi ini tidak dapat dibatalkan.</p>
            </div>
            <div class="flex justify-center mt-4 space-x-4">
                <button type="button" @click="closeDeleteModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition w-24">Batal</button>
                <button type="button" @click="deleteUser()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition w-24">Hapus</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function userPage() {
    return {
        // State
        loading: false,
        users: { data: [] },
        stats: { total: 0, active: 0, inactive: 0, total_pelanggan: 0 },
        searchQuery: '',
        statusFilter: 'all',
        isSubmitting: false,

        // Modal States
        showDeleteModal: false,
        deleteUserId: null,
        deleteUserName: '',
        
        // Initialize
        async initPage() {
            await this.loadUsers();
            await this.loadStats();
        },
        
        // Load users
        async loadUsers(page = 1) {
            this.loading = true;
            try {
                const params = new URLSearchParams({ search: this.searchQuery, status: this.statusFilter, page: page });
                const response = await fetch(`<?php echo e(route('admin.users.index')); ?>?${params}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await response.json();
                if (data.success) {
                    this.users = data.users || { data: [] };
                    const paginationContainer = document.getElementById('paginationContainer');
                    if (data.pagination && paginationContainer) {
                        paginationContainer.innerHTML = data.pagination;
                        this.attachPaginationListeners();
                    }
                }
            } catch (error) { this.showToast('error', 'Gagal memuat data user'); }
            finally { this.loading = false; }
        },

        attachPaginationListeners() {
            document.querySelectorAll('#paginationContainer .pagination a').forEach(item => {
                item.addEventListener('click', e => {
                    e.preventDefault();
                    const url = new URL(e.target.href);
                    this.loadUsers(url.searchParams.get('page'));
                });
            });
        },
        
        async loadStats() {
            try {
                const response = await fetch(`<?php echo e(route('admin.users.index')); ?>?stats_only=true`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await response.json();
                if (data.success && data.stats) this.stats = data.stats;
            } catch (error) { console.error('Error loading stats:', error); }
        },
        
        searchUsers() { this.loadUsers(1); },

        async toggleStatus(user) {
            try {
                const response = await fetch(`/admin/users/${user.id}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    user.status = data.status; // status is boolean (1/0)
                    this.showToast('success', data.message);
                    await this.loadStats();
                } else {
                    this.showToast('error', data.message || 'Gagal mengubah status.');
                }
            } catch (error) {
                this.showToast('error', 'Terjadi kesalahan jaringan.');
            }
        },
        
        // Modals
        confirmDelete(userId, userName) {
            this.deleteUserId = userId;
            this.deleteUserName = userName;
            this.showDeleteModal = true;
            document.body.classList.add('overflow-hidden');
        },
        closeDeleteModal() {
            this.showDeleteModal = false;
            document.body.classList.remove('overflow-hidden');
        },
        async deleteUser() {
            this.loading = true;
            try {
                const response = await fetch(`/admin/users/${this.deleteUserId}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    this.showToast('success', data.message);
                    this.closeDeleteModal();
                    await this.loadUsers(this.users.current_page);
                } else { this.showToast('error', data.message || 'Gagal menghapus user.'); }
            } catch (error) {
                this.showToast('error', 'Terjadi kesalahan.');
            }
            finally { this.loading = false; this.closeDeleteModal(); }
        },        
        // Utilities
        getInitials: (name) => name ? name.charAt(0).toUpperCase() : '?',
        getAvatarColor(name) {
            const colors = ['bg-indigo-500', 'bg-pink-500', 'bg-blue-500', 'bg-green-500', 'bg-purple-500', 'bg-yellow-500', 'bg-red-500', 'bg-teal-500'];
            return colors[name ? name.charCodeAt(0) % colors.length : 0];
        },
        formatDate: (dateString) => dateString ? new Date(dateString).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : '-',
        showToast(type, message) {
            const toast = document.createElement('div');
            toast.className = `fixed top-5 right-5 px-6 py-3 rounded-lg shadow-lg text-white z-50 ${ type === 'success' ? 'bg-green-500' : 'bg-red-500' }`;
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>
[x-cloak] { display: none !important; }
.pagination { display: flex; list-style: none; padding: 0; }
.pagination li { margin: 0 4px; }
.pagination li a, .pagination li span { display: block; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; color: #333; transition: all 0.2s; }
.pagination li a:hover { background-color: #f5f5f5; }
.pagination li.active span { background-color: #4f46e5; color: white; border-color: #4f46e5; }
.pagination li.disabled span { color: #999; background-color: #f9f9f9; }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hantumalam\resources\views/admin/users/index.blade.php ENDPATH**/ ?>