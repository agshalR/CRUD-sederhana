<div class="grid">
    <label>
        Nama Lengkap
        <input type="text" name="name" value="{{ old('name', $student->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </label>
    <label>
        Email
        <input type="email" name="email" value="{{ old('email', $student->email) }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </label>
    <label>
        No. WhatsApp
        <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" required>
        @error('phone') <div class="error">{{ $message }}</div> @enderror
    </label>
    <label>
        Avatar
        <div class="avatar-input-wrapper">
            @if ($student->avatar)
                <img id="avatarPreview" src="{{ asset('storage/' . $student->avatar) }}" alt="Avatar {{ $student->name }}" class="avatar-preview">
            @else
                <span id="avatarPreview" class="avatar-fallback">Pilih</span>
            @endif
        </div>
        <input type="file" name="avatar" accept="image/*">
        @error('avatar') <div class="error">{{ $message }}</div> @enderror
    </label>
    <label>
        Pendidikan
        <input type="text" name="education" value="{{ old('education', $student->education) }}" required>
        @error('education') <div class="error">{{ $message }}</div> @enderror
    </label>
    <label>
        Bahasa Pemrograman
        <input type="text" name="programming_language" value="{{ old('programming_language', $student->programming_language) }}" required>
        @error('programming_language') <div class="error">{{ $message }}</div> @enderror
    </label>
    <label>
        Tanggal Uji
        <input type="date" name="test_date" value="{{ old('test_date', optional($student->test_date)->format('Y-m-d')) }}" required>
        @error('test_date') <div class="error">{{ $message }}</div> @enderror
    </label>
    <label>
        Status
        <select name="status" required>
            @foreach (['registered' => 'Terdaftar', 'tested' => 'Sudah Uji', 'passed' => 'Kompeten', 'failed' => 'Belum Kompeten'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $student->status ?: 'registered') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror
    </label>
    <label>
        Nilai
        <input type="number" name="score" min="0" max="100" value="{{ old('score', $student->score) }}">
        @error('score') <div class="error">{{ $message }}</div> @enderror
    </label>
</div>
<label>
    Alamat
    <textarea name="address" rows="4" required>{{ old('address', $student->address) }}</textarea>
    @error('address') <div class="error">{{ $message }}</div> @enderror
</label>
<div class="actions actions-gap-top">
    <button class="button" type="submit">Simpan</button>
    <a class="button secondary" href="{{ route('peserta.index') }}">Kembali</a>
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
