<?php
    $message = null;
    $type = null;

    if (session()->has('success')) {
        $message = session('success');
        $type = 'success';
    } elseif (session()->has('error')) {
        $message = session('error');
        $type = 'error';
    } elseif (session()->has('warning')) {
        $message = session('warning');
        $type = 'warning';
    } elseif (session()->has('info')) {
        $message = session('info');
        $type = 'info';
    }

    $colorClass = '';
    if ($type === 'success') {
        $role = auth()->user() ? auth()->user()->role : '';
        switch ($role) {
            case 'admin':
                $colorClass = 'bg-blue-800 text-white';
                break;
            case 'owner':
                $colorClass = 'bg-green-500 text-white';
                break;
            default:
                $colorClass = 'bg-blue-300 text-black';
                break;
        }
    } elseif ($type === 'error') {
        $colorClass = 'bg-red-500 text-white';
    } elseif ($type === 'warning') {
        $colorClass = 'bg-yellow-400 text-black';
    } elseif ($type === 'info') {
        $colorClass = 'bg-sky-500 text-white';
    }
?>

<?php if($message && $type): ?>
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition
        class="fixed top-24 right-5 z-50 p-4 rounded-lg shadow-lg <?php echo e($colorClass); ?>">
        <p><?php echo e($message); ?></p>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/components/flash-message.blade.php ENDPATH**/ ?>