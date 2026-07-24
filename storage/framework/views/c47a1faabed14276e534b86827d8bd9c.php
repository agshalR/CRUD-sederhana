<div class="grid">
    <label>
        Nama Lengkap
        <input type="text" name="name" value="<?php echo e(old('name', $student->name)); ?>" required>
        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>
        Email
        <input type="email" name="email" value="<?php echo e(old('email', $student->email)); ?>" required>
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>
        No. WhatsApp
        <input type="text" name="phone" value="<?php echo e(old('phone', $student->phone)); ?>" required>
        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>
        Avatar
        <div class="avatar-input-wrapper">
            <?php if($student->avatar): ?>
                <img id="avatarPreview" src="<?php echo e(asset('storage/' . $student->avatar)); ?>" alt="Avatar <?php echo e($student->name); ?>" class="avatar-preview">
            <?php else: ?>
                <span id="avatarPreview" class="avatar-fallback">Pilih</span>
            <?php endif; ?>
        </div>
        <input type="file" name="avatar" accept="image/*">
        <?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>
        Pendidikan
        <input type="text" name="education" value="<?php echo e(old('education', $student->education)); ?>" required>
        <?php $__errorArgs = ['education'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>
        Bahasa Pemrograman
        <input type="text" name="programming_language" value="<?php echo e(old('programming_language', $student->programming_language)); ?>" required>
        <?php $__errorArgs = ['programming_language'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>
        Tanggal Uji
        <input type="date" name="test_date" value="<?php echo e(old('test_date', optional($student->test_date)->format('Y-m-d'))); ?>" required>
        <?php $__errorArgs = ['test_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>
        Status
        <select name="status" required>
            <?php $__currentLoopData = ['registered' => 'Terdaftar', 'tested' => 'Sudah Uji', 'passed' => 'Kompeten', 'failed' => 'Belum Kompeten']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if(old('status', $student->status ?: 'registered') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
    <label>
        Nilai
        <input type="number" name="score" min="0" max="100" value="<?php echo e(old('score', $student->score)); ?>">
        <?php $__errorArgs = ['score'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </label>
</div>
<label>
    Alamat
    <textarea name="address" rows="4" required><?php echo e(old('address', $student->address)); ?></textarea>
    <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</label>
<div class="actions actions-gap-top">
    <button class="button" type="submit">Simpan</button>
    <a class="button secondary" href="<?php echo e(route('peserta.index')); ?>">Kembali</a>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const avatarInput = document.querySelector('input[name="avatar"]');
        const avatarPreview = document.getElementById('avatarPreview');

        if (!avatarInput || !avatarPreview) {
            return;
        }

        avatarInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) {
                if (avatarPreview.tagName.toLowerCase() === 'img') {
                    avatarPreview.style.display = 'inline-block';
                }
                return;
            }

            const objectUrl = URL.createObjectURL(file);
            if (avatarPreview.tagName.toLowerCase() === 'img') {
                avatarPreview.src = objectUrl;
                avatarPreview.style.display = 'inline-block';
            } else {
                const img = document.createElement('img');
                img.id = 'avatarPreview';
                img.src = objectUrl;
                img.alt = 'Preview Avatar';
                img.className = 'avatar-preview';
                avatarPreview.replaceWith(img);
            }
        });
    });
</script>
<?php /**PATH D:\bnsp\junior-programmer-app\resources\views/students/form.blade.php ENDPATH**/ ?>