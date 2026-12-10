@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleInp = document.getElementById('title');
    const slugInp  = document.getElementById('slug');
    const genBtn   = document.getElementById('gen-slug');
    const editForm = document.getElementById('edit-form');
    let isDirty    = false;

    function toSlug(t) {
        return t.toString().toLowerCase().trim()
            .replace(/\s+/g, '-').replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-').replace(/^-+/, '').replace(/-+$/, '');
    }

    function markDirty() {
        if (!editForm) return;
        if (!isDirty) {
            isDirty = true;
            document.getElementById('unsaved-badge')?.classList.add('show');
            document.getElementById('unsaved-badge-2')?.classList.add('show');
        }
    }

    if (editForm) {
        editForm.querySelectorAll('input,textarea,select').forEach(function (el) {
            el.addEventListener('change', markDirty);
            el.addEventListener('input', markDirty);
        });
    }

    if (titleInp && slugInp) {
        titleInp.addEventListener('input', function () {
            if (!slugInp.dataset.manual) {
                slugInp.value = toSlug(this.value);
                const prevSlug = document.getElementById('prev-slug');
                if (prevSlug) prevSlug.textContent = slugInp.value || 'slug-artikel';
            }
        });
        slugInp.addEventListener('input', function () {
            this.dataset.manual = 'true';
            const prevSlug = document.getElementById('prev-slug');
            if (prevSlug) prevSlug.textContent = this.value || 'slug-artikel';
        });
    }

    if (genBtn && titleInp && slugInp) {
        genBtn.addEventListener('click', function () {
            if (titleInp.value) {
                slugInp.value = toSlug(titleInp.value);
                delete slugInp.dataset.manual;
                const prevSlug = document.getElementById('prev-slug');
                if (prevSlug) prevSlug.textContent = slugInp.value;
                slugInp.style.borderColor = 'var(--accent)';
                setTimeout(function () { slugInp.style.borderColor = ''; }, 600);
                markDirty();
            }
        });
    }

    // Char counter
    function charCount(id, countId, max, prevId) {
        const el = document.getElementById(id);
        const c  = document.getElementById(countId);
        if (!el || !c) return;

        function update() {
            const len = el.value.length;
            c.textContent = len + '/' + max;
            c.className = 'char-count ' + (len > max ? 'warn' : len >= max * 0.8 ? 'ok' : '');
            if (prevId) {
                const prev = document.getElementById(prevId);
                if (prev) prev.textContent = el.value || prev.dataset.default;
            }
        }
        update();
        el.addEventListener('input', update);
    }

    const prevTitle = document.getElementById('prev-title');
    const prevDesc  = document.getElementById('prev-desc');
    if (prevTitle && !prevTitle.dataset.default) prevTitle.dataset.default = 'Judul artikel akan muncul di sini';
    if (prevDesc && !prevDesc.dataset.default)   prevDesc.dataset.default  = 'Deskripsi meta akan ditampilkan sebagai cuplikan di hasil pencarian Google...';
    charCount('meta_title', 'mt-count', 60, 'prev-title');
    charCount('meta_description', 'md-count', 160, 'prev-desc');

    // AEO Direct Answer word counter
    const aeoDirect = document.getElementById('aeo_direct_answer');
    const aeoWordCount = document.getElementById('aeo-word-count');
    if (aeoDirect && aeoWordCount) {
        function updateWordCount() {
            const text = aeoDirect.value.trim();
            const words = text ? text.split(/\s+/).length : 0;
            aeoWordCount.textContent = words + ' kata';
            aeoWordCount.className = 'char-count ' + (words >= 35 && words <= 70 ? 'ok' : words > 75 ? 'warn' : '');
        }
        updateWordCount();
        aeoDirect.addEventListener('input', updateWordCount);
    }

    // Image preview
    const imgInput = document.getElementById('image-input');
    if (imgInput) {
        imgInput.addEventListener('change', function () {
            if (!this.files || !this.files[0]) return;
            const r = new FileReader();
            r.onload = function (e) {
                const prev = document.getElementById('img-preview');
                const wrap = document.getElementById('img-preview-wrap');
                if (prev && wrap) {
                    prev.src = e.target.result;
                    wrap.style.display = 'block';
                }
            };
            r.readAsDataURL(this.files[0]);
            markDirty();
        });
    }

    // ── Status Publikasi (Published / Draft / Archived) ──────────
    const statusConfigs = {
        published: {
            optId: 'opt-published',
            iconId: 'icon-published',
            bg: 'var(--accent-green-soft)',
            border: 'rgba(34,197,94,.28)',
            iconColor: 'var(--accent-green)'
        },
        draft: {
            optId: 'opt-draft',
            iconId: 'icon-draft',
            bg: '#fefce8',
            border: 'rgba(202,138,4,.25)',
            iconColor: '#eab308'
        },
        archived: {
            optId: 'opt-archived',
            iconId: 'icon-archived',
            bg: '#f1f5f9',
            border: 'rgba(100,116,139,.3)',
            iconColor: '#475569'
        }
    };
    const activeIconPath = '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>';
    const inactiveIconPath = '<circle cx="12" cy="12" r="10"/>';

    function applyStatusUI(selectedValue) {
        document.querySelectorAll('.status-opt').forEach(function (opt) {
            opt.style.background = '';
            opt.style.borderColor = 'transparent';
            opt.classList.remove('is-active');
        });
        Object.keys(statusConfigs).forEach(function (val) {
            const ico = document.getElementById('icon-' + val);
            if (ico) {
                ico.setAttribute('stroke', 'var(--text-muted)');
                ico.setAttribute('stroke-width', '2');
                ico.innerHTML = inactiveIconPath;
            }
        });

        const cfg = statusConfigs[selectedValue];
        if (!cfg) return;
        const activeOpt = document.getElementById(cfg.optId);
        const activeIco = document.getElementById(cfg.iconId);
        if (activeOpt) {
            activeOpt.style.background = cfg.bg;
            activeOpt.style.borderColor = cfg.border;
            activeOpt.classList.add('is-active');
        }
        if (activeIco) {
            activeIco.setAttribute('stroke', cfg.iconColor);
            activeIco.setAttribute('stroke-width', '2.5');
            activeIco.innerHTML = activeIconPath;
        }
    }

    document.querySelectorAll('input[name="status"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (this.checked) {
                applyStatusUI(this.value);
                markDirty();
            }
        });
    });

    document.querySelectorAll('.status-opt').forEach(function (label) {
        label.addEventListener('click', function () {
            const radio = this.querySelector('input[type="radio"]');
            if (radio && !radio.checked) {
                radio.checked = true;
                applyStatusUI(radio.value);
                markDirty();
            }
        });
    });

    const checkedRadio = document.querySelector('input[name="status"]:checked');
    if (checkedRadio) applyStatusUI(checkedRadio.value);

    // ── Dynamic FAQ Repeater (AEO) ───────────────────────────────
    const faqList = document.getElementById('faq-repeater-list');
    const addFaqBtn = document.getElementById('add-faq-btn');

    function reindexFaqs() {
        if (!faqList) return;
        const rows = faqList.querySelectorAll('.faq-row');
        const emptyHint = document.getElementById('faq-empty-hint');
        if (rows.length === 0) {
            if (!emptyHint) {
                const hint = document.createElement('div');
                hint.id = 'faq-empty-hint';
                hint.style.cssText = 'font-size:.75rem;color:var(--text-muted);text-align:center;padding:.8rem;border:1px dashed var(--border-strong);border-radius:8px;';
                hint.innerHTML = 'Belum ada FAQ. Klik <strong>+ Tambah FAQ</strong> untuk menambahkan pertanyaan yang sering dicari pengguna.';
                faqList.appendChild(hint);
            }
            return;
        }
        if (emptyHint) emptyHint.remove();
        rows.forEach(function (row, idx) {
            const num = row.querySelector('.faq-num');
            if (num) num.textContent = idx + 1;
            const q = row.querySelector('input[type="text"]');
            const a = row.querySelector('textarea');
            if (q) q.name = 'aeo_faqs[' + idx + '][question]';
            if (a) a.name = 'aeo_faqs[' + idx + '][answer]';
        });
    }

    if (addFaqBtn && faqList) {
        addFaqBtn.addEventListener('click', function () {
            const idx = faqList.querySelectorAll('.faq-row').length;
            const row = document.createElement('div');
            row.className = 'faq-row';
            row.style.cssText = 'background:var(--bg-surface-2);border:1px solid var(--border);border-radius:8px;padding:.8rem;position:relative;';
            row.innerHTML =
                '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">' +
                    '<span style="font-size:.68rem;font-weight:700;color:var(--accent);text-transform:uppercase;">FAQ #<span class="faq-num">' + (idx + 1) + '</span></span>' +
                    '<button type="button" class="remove-faq-btn" style="background:none;border:none;color:var(--accent-red);font-size:.75rem;font-weight:600;cursor:pointer;padding:2px 6px;">' +
                        '<i class="mdi mdi-trash-can-outline"></i> Hapus' +
                    '</button>' +
                '</div>' +
                '<input type="text" name="aeo_faqs[' + idx + '][question]" class="fi" style="margin-bottom:6px;background:#fff;" placeholder="Pertanyaan (misal: Berapa minimal order pembuatan sparepart custom?)">' +
                '<textarea name="aeo_faqs[' + idx + '][answer]" class="fi" rows="2" style="background:#fff;" placeholder="Jawaban singkat &amp; jelas..."></textarea>';
            faqList.appendChild(row);
            reindexFaqs();
            markDirty();
        });

        faqList.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-faq-btn');
            if (btn) {
                btn.closest('.faq-row')?.remove();
                reindexFaqs();
                markDirty();
            }
        });
    }

    if (editForm) {
        window.addEventListener('beforeunload', function (e) {
            if (isDirty) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
        editForm.addEventListener('submit', function () {
            isDirty = false;
        });
    }
});
</script>
@endpush
