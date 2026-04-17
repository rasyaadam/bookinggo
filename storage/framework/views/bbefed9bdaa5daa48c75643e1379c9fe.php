


<?php $__env->startSection('title', 'Kelola Owner'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6" x-data="ownerPage()" x-init="initPage()">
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
                <a href="<?php echo e(route('admin.owners.export')); ?>"
                        class="bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white px-5 py-2.5 rounded-lg font-medium flex items-center shadow-md transition-all duration-300 hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export
                </a>
                <a href="<?php echo e(route('admin.owners.create')); ?>" 
                        class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-5 py-2.5 rounded-lg font-medium flex items-center shadow-md transition-all duration-300 hover:shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Owner
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-4">
        <!-- Total Owners Card -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg transform transition-transform hover:scale-[1.02]">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Owner</p>
                    <h3 class="text-3xl font-bold mt-1" x-text="stats.total">0</h3>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Active Owners Card -->
        <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl p-6 text-white shadow-lg transform transition-transform hover:scale-[1.02]">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">Owner Aktif</p>
                    <h3 class="text-3xl font-bold mt-1" x-text="stats.active">0</h3>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Inactive Owners Card -->
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-xl p-6 text-white shadow-lg transform transition-transform hover:scale-[1.02]">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-amber-100 text-sm font-medium">Owner Tidak Aktif</p>
                    <h3 class="text-3xl font-bold mt-1" x-text="stats.inactive">0</h3>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Total Lapangan Card -->
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white shadow-lg transform transition-transform hover:scale-[1.02]">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Total Lapangan</p>
                    <h3 class="text-3xl font-bold mt-1" x-text="stats.total_lapangans">0</h3>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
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
                    <input type="text" x-model="searchQuery" @input.debounce.300ms="searchOwners()" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" placeholder="Cari nama, email, atau telepon...">
                </div>
            </div>
            <div class="flex items-center gap-3">
                <select x-model="statusFilter" @change="searchOwners()" class="border border-gray-300 rounded-lg pl-4 pr-8 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition text-gray-700 bg-white">
                    <option value="all">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lapangan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <template x-for="owner in owners.data" :key="owner.id">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold" :class="getAvatarColor(owner.name)">
                                        <span x-text="getInitials(owner.name)"></span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900" x-text="owner.name"></div>
                                        <div class="text-xs text-gray-500" x-text="'ID: OWN' + String(owner.id).padStart(3, '0')"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900" x-text="owner.email"></div>
                                <div class="text-xs text-gray-500" x-text="owner.phone || 'No phone'"></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="owner.lapangans_count"></td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <button @click="toggleStatus(owner)"
                                            class="relative inline-flex items-center h-5 rounded-full w-9 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                            :class="owner.status ? 'bg-indigo-600' : 'bg-rose-500'">
                                        <span class="sr-only">Toggle Status</span>
                                        <span class="inline-block w-3 h-3 transform bg-white rounded-full transition-transform"
                                              :class="{ 'translate-x-5': owner.status, 'translate-x-1': !owner.status }"></span>
                                    </button>
                                    <span class="text-sm font-medium" :class="owner.status ? 'text-green-600' : 'text-red-600'" x-text="owner.status ? 'Aktif' : 'Tidak Aktif'"></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="formatDate(owner.created_at)"></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <button @click="openEditModal(owner)" class="p-2 rounded-lg bg-indigo-500 text-white hover:bg-indigo-600 transition-colors" title="Ubah">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L16.732 3.732z"></path></svg>
                                    </button>
                                    <button @click="openDetailModal(owner.id)" class="p-2 rounded-lg bg-gray-500 text-white hover:bg-gray-600 transition-colors" title="Lihat Detail">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </button>
                                    <button @click="confirmDelete(owner.id, owner.name)" class="p-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!loading && owners.data.length === 0">
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">Tidak ada data owner.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200" id="paginationContainer">
            <!-- Pagination links will be injected here -->
        </div>
    </div>

    <!-- Modals -->
    <!-- Detail Modal -->
    <div x-show="showDetailModal" @keydown.escape.window="closeDetailModal()" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60" x-cloak>
        <div @click.away="closeDetailModal()" class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all">
            <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Detail Owner</h3>
                <button @click="closeDetailModal()" class="text-gray-400 hover:text-gray-600 p-2 rounded-full -mr-2 -mt-2">&times;</button>
            </div>
            <div class="p-6" x-show="!loadingModal">
                <template x-if="detailOwner">
                    <div>
                        <div class="flex items-center mb-6">
                            <div class="w-16 h-16 rounded-full flex items-center justify-center text-white font-bold text-2xl" :class="getAvatarColor(detailOwner.name)">
                                <span x-text="getInitials(detailOwner.name)"></span>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-2xl font-bold text-gray-900" x-text="detailOwner.name"></h4>
                                <p class="text-gray-500" x-text="'ID: OWN' + String(detailOwner.id).padStart(3, '0')"></p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="bg-gray-50 p-3 rounded-lg"><label class="font-semibold text-gray-600">Email:</label><p class="text-gray-800" x-text="detailOwner.email"></p></div>
                            <div class="bg-gray-50 p-3 rounded-lg"><label class="font-semibold text-gray-600">Telepon:</label><p class="text-gray-800" x-text="detailOwner.phone || '-'"></p></div>
                            <div class="bg-gray-50 p-3 rounded-lg"><label class="font-semibold text-gray-600">Status:</label><span class="px-3 py-1 rounded-full text-xs font-semibold" :class="detailOwner.status ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'" x-text="detailOwner.status ? 'Aktif' : 'Tidak Aktif'"></span></div>
                            <div class="bg-gray-50 p-3 rounded-lg"><label class="font-semibold text-gray-600">Bergabung:</label><p class="text-gray-800" x-text="formatDate(detailOwner.created_at)"></p></div>
                        </div>
                        <div class="mt-6">
                            <h5 class="font-semibold text-gray-700 mb-2">Daftar Lapangan (<span x-text="detailOwner.lapangans ? detailOwner.lapangans.length : 0"></span>):</h5>
                            <div class="max-h-40 overflow-y-auto border rounded-lg">
                                <template x-if="detailOwner.lapangans && detailOwner.lapangans.length > 0">
                                    <ul class="divide-y">
                                        <template x-for="lapangan in detailOwner.lapangans" :key="lapangan.id">
                                            <li class="p-3 text-sm text-gray-700" x-text="lapangan.name"></li>
                                        </template>
                                    </ul>
                                </template>
                                <template x-if="!detailOwner.lapangans || detailOwner.lapangans.length === 0">
                                    <p class="p-3 text-sm text-gray-500 text-center">Owner ini belum memiliki lapangan.</p>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            <div class="p-6 flex justify-center" x-show="loadingModal">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <button @click="closeDetailModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="showEditModal" @keydown.escape.window="closeEditModal()" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60" x-cloak x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div @click.away="closeEditModal()" class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 transform transition-all" x-show="showEditModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
            <form @submit.prevent="submitEditForm()">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.5L16.732 3.732z"></path></svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Edit Owner</h3>
                    </div>
                    <button type="button" @click="closeEditModal()" class="text-gray-400 hover:text-gray-600 p-2 rounded-full transition-colors">&times;</button>
                </div>

                <div class="p-6">
                    <input type="hidden" x-model="editForm.id" name="id">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Name Field -->
                        <div>
                            <label for="edit_name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" id="edit_name" x-model="editForm.name" name="name" class="w-full bg-gray-50 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition p-3" required>
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label for="edit_email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" id="edit_email" x-model="editForm.email" name="email" class="w-full bg-gray-50 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition p-3" required>
                        </div>

                        <!-- Phone Field -->
                        <div>
                            <label for="edit_phone" class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                            <input type="text" id="edit_phone" x-model="editForm.phone" name="phone" class="w-full bg-gray-50 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition p-3" required>
                        </div>

                        <!-- Status Field -->
                        <div>
                            <label for="edit_status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select id="edit_status" x-model="editForm.status" name="status" class="w-full bg-gray-50 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition p-3">
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr class="border-t border-dashed my-6"/>

                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-3">Ubah Password (Opsional)</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <!-- New Password Field -->
                                                    <div>
                                                        <label for="edit_password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                                                        <div class="relative">
                                                            <span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg></span>
                                                            <input type="password" id="edit_password" x-model="editForm.password" name="password" autocomplete="new-password" class="pl-10 w-full bg-gray-50 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition p-3">
                                                        </div>
                                                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                                                    </div>
                                                    <!-- Password Confirmation Field -->
                                                    <div>
                                                        <label for="edit_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                                                        <div class="relative">
                                                            <span class="absolute inset-y-0 left-0 flex items-center pl-3"><svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg></span>
                                                            <input type="password" id="edit_password_confirmation" x-model="editForm.password_confirmation" name="password_confirmation" class="pl-10 w-full bg-gray-50 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition p-3">
                                                        </div>
                                                    </div>                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end items-center space-x-3">
                    <button type="button" @click="closeEditModal()" class="bg-white hover:bg-gray-100 border border-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold transition-colors">Batal</button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-colors flex items-center justify-center min-w-[140px]" :disabled="isSubmitting">
                        <svg x-show="isSubmitting" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-show="!isSubmitting">Simpan Perubahan</span>
                        <span x-show="isSubmitting">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal" @keydown.escape.window="closeDeleteModal()" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60" x-cloak>
         <div @click.away="closeDeleteModal()" class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 p-6 text-center transform transition-all">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Hapus Owner</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">Anda yakin ingin menghapus owner <strong x-text="deleteOwnerName"></strong>? Aksi ini tidak dapat dibatalkan.</p>
            </div>
            <div class="flex justify-center mt-4 space-x-4">
                <button @click="closeDeleteModal()" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition w-24">Batal</button>
                <button @click="deleteOwner()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition w-24">Hapus</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function ownerPage() {
    return {
        // State
        loading: false,
        owners: { data: [] },
        stats: { total: 0, active: 0, inactive: 0, total_lapangans: 0 },
        searchQuery: '',
        statusFilter: 'all',
        isSubmitting: false,
        
        // Modal States
        showDetailModal: false,
        showEditModal: false,
        showDeleteModal: false, // <-- Added this state
        loadingModal: false,
        detailOwner: null,
        editForm: {
            id: null, name: '', email: '', phone: '', status: true, password: '', password_confirmation: ''
        },
        deleteOwnerId: null,
        deleteOwnerName: '',
        
        // Initialize
        async initPage() {
            await this.loadOwners();
            await this.loadStats();
        },
        
        // Load owners
        async loadOwners(page = 1) {
            this.loading = true;
            try {
                const params = new URLSearchParams({ search: this.searchQuery, status: this.statusFilter, page: page });
                const response = await fetch(`<?php echo e(route('admin.owners.index')); ?>?${params}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await response.json();
                if (data.success) {
                    this.owners = data.owners || { data: [] };
                    const paginationContainer = document.getElementById('paginationContainer');
                    if (data.pagination && paginationContainer) {
                        paginationContainer.innerHTML = data.pagination;
                        this.attachPaginationListeners();
                    }
                }
            } catch (error) { this.showToast('error', 'Gagal memuat data owner'); }
            finally { this.loading = false; }
        },

        attachPaginationListeners() {
            document.querySelectorAll('#paginationContainer .pagination a').forEach(item => {
                item.addEventListener('click', e => {
                    e.preventDefault();
                    const url = new URL(e.target.href);
                    this.loadOwners(url.searchParams.get('page'));
                });
            });
        },
        
        async loadStats() {
            try {
                const response = await fetch(`<?php echo e(route('admin.owners.index')); ?>?stats_only=true`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await response.json();
                if (data.success && data.stats) this.stats = data.stats;
            } catch (error) { console.error('Error loading stats:', error); }
        },
        
        searchOwners() { this.loadOwners(1); },

        async toggleStatus(owner) {
            try {
                const response = await fetch(`/admin/owners/${owner.id}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    owner.status = data.status === 'active';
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
        async openDetailModal(ownerId) {
            this.showDetailModal = true; this.loadingModal = true; document.body.classList.add('overflow-hidden');
            try {
                const response = await fetch(`/admin/owners/${ownerId}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await response.json();
                if (data.success) this.detailOwner = data.owner;
                else { this.showToast('error', data.message || 'Gagal memuat detail.'); this.closeDetailModal(); }
            } catch (error) { this.showToast('error', 'Terjadi kesalahan jaringan.'); this.closeDetailModal(); }
            finally { this.loadingModal = false; }
        },
        closeDetailModal() { this.showDetailModal = false; this.detailOwner = null; document.body.classList.remove('overflow-hidden'); },

        openEditModal(owner) {
            this.editForm = { id: owner.id, name: owner.name, email: owner.email, phone: owner.phone, status: owner.status, password: '', password_confirmation: '' };
            this.showEditModal = true; document.body.classList.add('overflow-hidden');
        },
        closeEditModal() {
            this.showEditModal = false; document.body.classList.remove('overflow-hidden');
        },
        async submitEditForm() {
            this.isSubmitting = true;
            try {
                const response = await fetch(`/admin/owners/${this.editForm.id}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ _method: 'PUT', ...this.editForm })
                });
                const data = await response.json();
                if (response.ok && data.success) {
                    this.showToast('success', data.message);
                    this.closeEditModal();
                    await this.loadOwners(this.owners.current_page);
                } else {
                    if (data.errors) for (const key in data.errors) this.showToast('error', data.errors[key][0]);
                    else this.showToast('error', data.message || 'Gagal memperbarui owner.');
                }
            } catch (error) { this.showToast('error', 'Terjadi kesalahan jaringan.'); }
            finally { this.isSubmitting = false; }
        },

        confirmDelete(ownerId, ownerName) {
            this.deleteOwnerId = ownerId;
            this.deleteOwnerName = ownerName;
            this.showDeleteModal = true; // <-- REFACTORED
            document.body.classList.add('overflow-hidden');
        },
        closeDeleteModal() {
            this.showDeleteModal = false; // <-- REFACTORED
            document.body.classList.remove('overflow-hidden');
        },
        async deleteOwner() {
                    this.loading = true;
                    try {
                        const response = await fetch(`/admin/owners/${this.deleteOwnerId}`, {
                            method: 'DELETE',
                            headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' }
                        });
                        const data = await response.json();
                        if (data.success) {
                            this.showToast('success', data.message);
                            this.closeDeleteModal();
                            await this.loadOwners(this.owners.current_page);
                        } else { this.showToast('error', data.message || 'Gagal menghapus owner.'); }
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hantumalam\resources\views/admin/owners/index.blade.php ENDPATH**/ ?>