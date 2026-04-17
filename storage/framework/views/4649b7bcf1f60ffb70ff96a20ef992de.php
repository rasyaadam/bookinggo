<div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
    
    <!-- Kolom Kiri -->
    <div>
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-700">Nama Lapangan</label>
            <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('name', isset($lapangan) ? $lapangan->name : '')); ?>" required>
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-4">
            <label for="type" class="block text-sm font-medium text-slate-700">Jenis Olahraga</label>
            <select name="type" id="type" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                <option value="">Pilih Jenis Olahraga</option>
                <?php $__currentLoopData = ['Futsal', 'Badminton', 'Basket', 'Tenis', 'Voli', 'Tenis Meja', 'Mini Soccer']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type); ?>" <?php echo e(old('type', isset($lapangan) ? $lapangan->type : '') == $type ? 'selected' : ''); ?>><?php echo e($type); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-4">
            <label for="price_per_hour" class="block text-sm font-medium text-slate-700">Harga per Jam</label>
            <input type="number" name="price_per_hour" id="price_per_hour" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['price_per_hour'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('price_per_hour', isset($lapangan) ? $lapangan->price_per_hour : '')); ?>" required min="5000" step="5000">
            <?php $__errorArgs = ['price_per_hour'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    <!-- Kolom Kanan -->
    <div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi</label>
            <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('description', isset($lapangan) ? $lapangan->description : '')); ?></textarea>
            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-4">
            <label for="fasilitas" class="block text-sm font-medium text-slate-700">Fasilitas (Pisahkan dengan koma, contoh: Toilet, Mushola)</label>
            <textarea name="fasilitas" id="fasilitas" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['fasilitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('fasilitas', isset($lapangan) ? (is_array($lapangan->fasilitas) ? implode(', ', $lapangan->fasilitas) : $lapangan->fasilitas) : '')); ?></textarea>
            <?php $__errorArgs = ['fasilitas'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        
        <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="regency" class="block text-sm font-medium text-slate-700">Kabupaten/Kota (Jawa Tengah) <span class="text-red-500">*</span></label>
                <select name="regency" id="regency" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['regency'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <option value="">Pilih Kabupaten/Kota</option>
                    <?php $__currentLoopData = [
                        'Kabupaten Banjarnegara', 'Kabupaten Banyumas', 'Kabupaten Batang', 'Kabupaten Blora', 'Kabupaten Boyolali',
                        'Kabupaten Brebes', 'Kabupaten Cilacap', 'Kabupaten Demak', 'Kabupaten Grobogan', 'Kabupaten Jepara',
                        'Kabupaten Karanganyar', 'Kabupaten Kebumen', 'Kabupaten Kendal', 'Kabupaten Klaten', 'Kabupaten Kudus',
                        'Kabupaten Magelang', 'Kabupaten Pati', 'Kabupaten Pekalongan', 'Kabupaten Pemalang', 'Kabupaten Purbalingga',
                        'Kabupaten Purworejo', 'Kabupaten Rembang', 'Kabupaten Semarang', 'Kabupaten Sragen', 'Kabupaten Sukoharjo',
                        'Kabupaten Tegal', 'Kabupaten Temanggung', 'Kabupaten Wonogiri', 'Kabupaten Wonosobo',
                        'Kota Magelang', 'Kota Pekalongan', 'Kota Salatiga', 'Kota Semarang', 'Kota Surakarta (Solo)', 'Kota Tegal'
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kota): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kota); ?>" <?php echo e(old('regency', isset($lapangan) ? $lapangan->regency : '') == $kota ? 'selected' : ''); ?>><?php echo e($kota); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['regency'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label for="district" class="block text-sm font-medium text-slate-700">Kecamatan <span class="text-red-500">*</span></label>
                <select name="district" id="district" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['district'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required disabled>
                    <option value="">Pilih Kecamatan</option>
                </select>
                <?php $__errorArgs = ['district'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <div class="mb-4">
            <label for="alamat" class="block text-sm font-medium text-slate-700">Alamat Lengkap (Jl, No, Blok) <span class="text-red-500">*</span></label>
            <textarea name="alamat" id="alamat" rows="2" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Contoh: Jl. Ahmad Yani No. 123" required><?php echo e(old('alamat', isset($lapangan) ? $lapangan->alamat : '')); ?></textarea>
            <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-4">
            <label for="google_maps_url" class="block text-sm font-medium text-slate-700">Link Google Maps <span class="text-red-500">*</span> (Penting untuk navigasi pelanggan)</label>
            <input type="url" name="google_maps_url" id="google_maps_url" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring focus:ring-sky-200 focus:ring-opacity-50 <?php $__errorArgs = ['google_maps_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('google_maps_url', isset($lapangan) ? $lapangan->google_maps_url : '')); ?>" placeholder="https://goo.gl/maps/..." required>
            <?php $__errorArgs = ['google_maps_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
    </div>

    <!-- Baris Bawah (lebar penuh) -->
    <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
        
        <div>
            <label for="image" class="block text-sm font-bold text-slate-700 mb-2">Foto Utama Lapangan <span class="text-red-500">*</span></label>
            <div class="relative group">
                <input type="file" name="image" id="image" accept="image/*" onchange="previewImage(event)" 
                    class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all cursor-pointer <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            </div>
            <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-xs text-red-600 font-bold italic"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            
            <div class="mt-4">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Pratinjau Foto Utama:</p>
                <div class="relative w-full aspect-video rounded-2xl overflow-hidden border-2 border-dashed border-slate-200 bg-slate-50 flex items-center justify-center">
                    <img id="imagePreview" src="<?php echo e((isset($lapangan) && $lapangan->image) ? $lapangan->image_url : '#'); ?>" 
                         alt="Foto Lapangan Preview" 
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 <?php echo e((isset($lapangan) && $lapangan->image) ? '' : 'hidden'); ?>">
                    <div id="noImagePlaceholder" class="<?php echo e((isset($lapangan) && $lapangan->image) ? 'hidden' : ''); ?> flex flex-col items-center gap-2 text-slate-300">
                        <i class="fas fa-image text-3xl"></i>
                        <span class="text-[10px] uppercase font-bold tracking-wider">Belum Ada Foto</span>
                    </div>
                </div>
            </div>
        </div>

        
        <div>
            <label for="images" class="block text-sm font-bold text-slate-700 mb-2">Galeri Foto Lainnya (Fasilitas & Dokumentasi)</label>
            <div class="relative group">
                <input type="file" name="images[]" id="images" accept="image/*" multiple onchange="previewImages(event)" 
                    class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 transition-all cursor-pointer <?php $__errorArgs = ['images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            </div>
            <p class="mt-2 text-[10px] text-slate-400 font-medium">Bisa pilih lebih dari satu foto. Unggah foto fasilitas seperti toilet, parkiran, kantin, dll.</p>
            <?php $__errorArgs = ['images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-xs text-red-600 font-bold italic"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            
            <div class="mt-4">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Pratinjau Galeri:</p>
                <div id="imagesPreviewContainer" class="grid grid-cols-3 gap-2 min-h-[100px] border-2 border-dashed border-slate-200 bg-slate-50 rounded-2xl p-3 content-start">
                    <?php if(isset($lapangan) && $lapangan->images): ?>
                        <?php $__currentLoopData = $lapangan->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="relative aspect-square rounded-lg overflow-hidden border border-slate-200 shadow-sm">
                                <img src="<?php echo e(\Illuminate\Support\Facades\Storage::url($img)); ?>" class="w-full h-full object-cover">
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div id="noGalleryPlaceholder" class="col-span-3 flex flex-col items-center justify-center gap-2 text-slate-300 py-4">
                            <i class="fas fa-images text-2xl"></i>
                            <span class="text-[9px] uppercase font-bold tracking-wider text-center">Belum Ada Galeri</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo e(asset('js/data-kecamatan-jateng.js')); ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const regencySelect = document.getElementById('regency');
        const districtSelect = document.getElementById('district');
        const oldDistrict = "<?php echo e(old('district', isset($lapangan) ? $lapangan->district : '')); ?>";

        function updateDistricts(selectedRegency) {
            // Bersihkan opsi saat ini
            districtSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
            
            if (selectedRegency && typeof kecamatanJateng !== 'undefined' && kecamatanJateng[selectedRegency]) {
                districtSelect.disabled = false;
                const districts = kecamatanJateng[selectedRegency];
                
                // Urutkan kecamatan sesuai abjad agar lebih mudah dicari
                districts.sort().forEach(function(district) {
                    const option = document.createElement('option');
                    option.value = district;
                    option.textContent = district;
                    if (district === oldDistrict) {
                        option.selected = true;
                    }
                    districtSelect.appendChild(option);
                });
            } else {
                districtSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                districtSelect.disabled = true;
            }
        }

        // Event listener saat kabupaten/kota berubah
        regencySelect.addEventListener('change', function() {
            updateDistricts(this.value);
        });

        // Eksekusi saat inisialisasi awal (berguna saat mode edit atau validasi gagal)
        if (regencySelect.value) {
            updateDistricts(regencySelect.value);
        }
    });
</script>
<script>
    function previewImage(event) {
        var input = event.target;
        var preview = document.getElementById('imagePreview');
        var placeholder = document.getElementById('noImagePlaceholder');

        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewImages(event) {
        var input = event.target;
        var container = document.getElementById('imagesPreviewContainer');
        var placeholder = document.getElementById('noGalleryPlaceholder');

        if (input.files) {
            // Keep existing images on screen while adding new ones? 
            // Better to clear if it's a new upload choice to reflect the input
            container.innerHTML = '';
            
            Array.from(input.files).forEach(file => {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var div = document.createElement('div');
                    div.className = 'relative aspect-square rounded-lg overflow-hidden border border-slate-200 shadow-sm';
                    div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                    container.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        }
    }
</script>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/lapangan/_form.blade.php ENDPATH**/ ?>