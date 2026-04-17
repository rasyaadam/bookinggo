<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-6 py-3 text-left">
                <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lapangan</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        @foreach($owners as $owner)
        <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-6 py-4 whitespace-nowrap">
                <input type="checkbox" value="{{ $owner->id }}" name="owner_ids[]" class="owner-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            </td>
            
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-semibold">
                        {{ substr($owner->name, 0, 1) }}
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ $owner->name }}</div>
                        <div class="text-xs text-gray-500">ID: OWN{{ str_pad($owner->id, 3, '0', STR_PAD_LEFT) }}</div>
                    </div>
                </div>
            </td>
            
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ $owner->email }}</div>
                <div class="text-xs text-gray-500">{{ $owner->phone }}</div>
            </td>
            
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">{{ $owner->venues_count ?? 0 }}</div>
                <div class="text-xs text-gray-500">{{ $owner->venues_count ?? 0 }} lapangan</div>
            </td>
            
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <button data-id="{{ $owner->id }}" 
                            class="toggle-status-btn px-3 py-1 rounded-full text-xs font-semibold {{ $owner->status ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-rose-100 text-rose-800 hover:bg-rose-200' }}">
                        {{ $owner->status ? 'Active' : 'Inactive' }}
                    </button>
                </div>
            </td>
            
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900">{{ $owner->created_at->format('d M Y') }}</div>
                <div class="text-xs text-gray-500">{{ $owner->created_at->diffForHumans() }}</div>
            </td>
            
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center space-x-2">
                    <button onclick="editOwner({{ $owner }})" class="edit-btn text-indigo-600 hover:text-indigo-900 p-1.5 rounded hover:bg-indigo-50" title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H9a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M11 5a2 2 0 012 2v1h5a2 2 0 012 2v7a2 2 0 01-2 2h-5a2 2 0 01-2-2v-1m0-4v6"/>
                        </svg>
                    </button>
                    
                    <button data-id="{{ $owner->id }}" 
                            class="delete-btn text-rose-600 hover:text-rose-900 p-1.5 rounded hover:bg-rose-50" title="Delete">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
