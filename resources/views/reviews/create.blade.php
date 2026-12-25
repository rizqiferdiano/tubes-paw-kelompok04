<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Ulasan & Rating</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #fff; color: #111; margin: 0; padding: 32px 16px; }
        .container { max-width: 520px; margin: 0 auto; }
        h1 { font-size: 1.5rem; margin-bottom: 4px; }
        .subtitle { color: #666; font-size: 0.9rem; margin-bottom: 24px; }
        .field { margin-bottom: 16px; }
        label { display: block; font-weight: 500; margin-bottom: 6px; font-size: 0.9rem; }
        select, textarea { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; font-size: 0.95rem; }
        .error { color: #dc2626; font-size: 0.85rem; margin-top: 4px; }
        button { background: #111; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-size: 0.95rem; }
        button:hover { background: #333; }
        a.back { display: inline-block; margin-top: 16px; color: #555; font-size: 0.9rem; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Beri Ulasan & Rating</h1>
        <p class="subtitle">Pesanan #{{ $booking->id }}</p>

        <form action="{{ route('reviews.store', $booking->id) }}" method="POST">
            @csrf

            <div class="field">
                <label for="rating">Rating (1 - 5)</label>
                <select name="rating" id="rating" required>
                    <option value="">Pilih rating...</option>
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                            {{ str_repeat('★', $i) }} ({{ $i }}/5)
                        </option>
                    @endfor
                </select>
                @error('rating') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="comment">Ulasan</label>
                <textarea name="comment" id="comment" rows="4" placeholder="Ceritakan pengalaman kamu...">{{ old('comment') }}</textarea>
                @error('comment') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit">Kirim Ulasan</button>
        </form>

        <a href="{{ route('reviews.index') }}" class="back">← Kembali ke Riwayat Ulasan</a>
    </div>
</body>
</html>
