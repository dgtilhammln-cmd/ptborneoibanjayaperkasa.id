@php
    $faqItems = old('aeo_faqs', (isset($blog) && is_array($blog->aeo_faqs)) ? $blog->aeo_faqs : []);
    if (!is_array($faqItems)) {
        $faqItems = [];
    }
@endphp

<div class="seo-section" style="margin-top:1.1rem;background:linear-gradient(135deg,#f8fafc 0%,#eef2ff 100%);border-color:rgba(30,58,138,.16);">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:1rem;">
        <div style="display:flex;align-items:center;gap:8px;">
            <span class="seo-badge" style="background:#0f2453;">AEO &amp; GEO</span>
            <span style="font-size:.82rem;font-weight:700;color:var(--text-primary);">Answer Engine &amp; Generative Engine Optimization</span>
        </div>
        <span style="font-size:.7rem;color:var(--text-secondary);">Dioptimalkan untuk Google AI Overview, ChatGPT, Perplexity &amp; Featured Snippet</span>
    </div>

    <div class="form-row" style="margin-bottom:.9rem;">
        <div class="form-group" style="grid-column: span 2;">
            <label class="fl" for="aeo_direct_answer">
                <i class="mdi mdi-flash-outline"></i> Direct Answer / Ringkasan Jawaban Langsung (AEO)
            </label>
            <textarea name="aeo_direct_answer" id="aeo_direct_answer" class="fi" rows="3"
                placeholder="Tulis jawaban langsung yang padat & faktual dalam 40–65 kata. Contoh: PT Borneo Iban Jaya Perkasa adalah pabrik sparepart motor di Waru, Sidoarjo yang memproduksi komponen stamping logam, bracket, dan suku cadang presisi langsung dari lini produksi untuk kebutuhan industri di Surabaya dan seluruh Indonesia.">{{ old('aeo_direct_answer', $blog->aeo_direct_answer ?? '') }}</textarea>
            <div class="char-info">
                <span style="font-size:.68rem;color:var(--text-muted);">Muncul sebagai "Ringkasan Cepat" di artikel &amp; schema Speakable/Abstract untuk AI Answer Engine</span>
                <span class="char-count" id="aeo-word-count">0 kata</span>
            </div>
        </div>

        <div class="form-group" style="grid-column: span 2;">
            <label class="fl" for="aeo_key_takeaways">
                <i class="mdi mdi-format-list-bulleted"></i> Poin Kunci / Key Takeaways (1 baris per poin)
            </label>
            <textarea name="aeo_key_takeaways" id="aeo_key_takeaways" class="fi" rows="4"
                placeholder="Pisahkan dengan baris baru (Enter). Contoh:&#10;Harga langsung dari pabrik manufaktur di Waru, Sidoarjo tanpa perantara&#10;Kapasitas produksi massal stamping press &amp; CNC bubut presisi&#10;Mendukung custom part OEM/ODM sesuai gambar teknik atau sampel fisik">{{ old('aeo_key_takeaways', $blog->aeo_key_takeaways ?? '') }}</textarea>
            <span style="font-size:.68rem;color:var(--text-muted);">Membantu AI &amp; pembaca menangkap poin fakta utama artikel secara instan.</span>
        </div>

        <div class="form-group">
            <label class="fl" for="geo_target_area">
                <i class="mdi mdi-map-marker-radius-outline"></i> Target Lokasi / Wilayah (GEO)
            </label>
            <input type="text" name="geo_target_area" id="geo_target_area"
                value="{{ old('geo_target_area', $blog->geo_target_area ?? '') }}"
                class="fi" placeholder="Contoh: Sidoarjo, Surabaya, Jawa Timur, Indonesia">
            <span style="font-size:.68rem;color:var(--text-muted);">Menjangkarkan sinyal lokasi (spatialCoverage) untuk pencarian AI lokal/regional.</span>
        </div>

        <div class="form-group">
            <label class="fl" for="geo_entities">
                <i class="mdi mdi-hubspot"></i> Entitas &amp; Topik Spesifik (GEO)
            </label>
            <input type="text" name="geo_entities" id="geo_entities"
                value="{{ old('geo_entities', $blog->geo_entities ?? '') }}"
                class="fi" placeholder="Contoh: Pabrik Sparepart Motor, Stamping Logam, CNC Bubut, OEM Otomotif">
            <span style="font-size:.68rem;color:var(--text-muted);">Pisahkan dengan koma. Dipetakan ke schema `about` agar LLM mengenali konteks otoritas.</span>
        </div>
    </div>

    {{-- Dynamic FAQ Repeater --}}
    <div style="background:#fff;border:1px solid var(--border);border-radius:10px;padding:1rem;">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:.8rem;flex-wrap:wrap;">
            <div>
                <div style="font-size:.78rem;font-weight:700;color:var(--text-primary);display:flex;align-items:center;gap:6px;">
                    <i class="mdi mdi-frequently-asked-questions" style="color:var(--accent);"></i>
                    FAQ Schema (Tanya &amp; Jawab — AEO)
                </div>
                <div style="font-size:.68rem;color:var(--text-muted);">Otomatis menghasilkan JSON-LD <code>FAQPage</code> &amp; daftar tanya jawab di halaman artikel.</div>
            </div>
            <button type="button" id="add-faq-btn" class="btn-ghost" style="padding:6px 12px;font-size:.75rem;">
                <i class="mdi mdi-plus"></i> Tambah FAQ
            </button>
        </div>

        <div id="faq-repeater-list" style="display:flex;flex-direction:column;gap:.75rem;">
            @forelse($faqItems as $idx => $faq)
                <div class="faq-row" style="background:var(--bg-surface-2);border:1px solid var(--border);border-radius:8px;padding:.8rem;position:relative;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <span style="font-size:.68rem;font-weight:700;color:var(--accent);text-transform:uppercase;">FAQ #<span class="faq-num">{{ $idx + 1 }}</span></span>
                        <button type="button" class="remove-faq-btn" style="background:none;border:none;color:var(--accent-red);font-size:.75rem;font-weight:600;cursor:pointer;padding:2px 6px;">
                            <i class="mdi mdi-trash-can-outline"></i> Hapus
                        </button>
                    </div>
                    <input type="text" name="aeo_faqs[{{ $idx }}][question]" value="{{ $faq['question'] ?? '' }}"
                        class="fi" style="margin-bottom:6px;background:#fff;" placeholder="Pertanyaan (misal: Berapa minimal order pembuatan sparepart custom?)">
                    <textarea name="aeo_faqs[{{ $idx }}][answer]" class="fi" rows="2" style="background:#fff;"
                        placeholder="Jawaban singkat &amp; jelas...">{{ $faq['answer'] ?? '' }}</textarea>
                </div>
            @empty
                <div id="faq-empty-hint" style="font-size:.75rem;color:var(--text-muted);text-align:center;padding:.8rem;border:1px dashed var(--border-strong);border-radius:8px;">
                    Belum ada FAQ. Klik <strong>+ Tambah FAQ</strong> untuk menambahkan pertanyaan yang sering dicari pengguna.
                </div>
            @endforelse
        </div>
    </div>
</div>
