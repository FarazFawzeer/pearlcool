/**
 * Pearlcool Billing — app script (vanilla JS + Bootstrap)
 */
import Modal from 'bootstrap/js/dist/modal';

const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];

const num = (v) => {
    const n = parseFloat(String(v ?? '').replace(/,/g, ''));
    return Number.isFinite(n) ? n : 0;
};
const fmt = (n) => {
    const r = Math.round(n * 100) / 100;
    return r.toLocaleString('en-US', { minimumFractionDigits: r % 1 ? 2 : 0, maximumFractionDigits: 2 });
};
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

function toast(message, error = false) {
    const stack = $('#flashStack');
    if (!stack) return alert(message);
    const el = document.createElement('div');
    el.className = 'flash' + (error ? ' flash-error' : '');
    el.innerHTML = `<i class="bx ${error ? 'bxs-error-circle' : 'bxs-check-circle'}"></i>${esc(message)}`;
    stack.appendChild(el);
    autohide(el);
}

function autohide(el) {
    setTimeout(() => {
        el.classList.add('hide');
        setTimeout(() => el.remove(), 300);
    }, 3200);
}

// ---------------------------------------------------------------
// Shell
// ---------------------------------------------------------------
function initShell() {
    const html = document.documentElement;
    // Side menu (phones): close on backdrop, Escape, link tap, and when returning via Back
    const closeMenu = () => html.classList.remove('sidebar-open');
    $$('[data-sidebar-open]').forEach((b) => b.addEventListener('click', () => html.classList.add('sidebar-open')));
    $$('[data-sidebar-close]').forEach((b) => b.addEventListener('click', closeMenu));
    $$('.app-sidebar a').forEach((a) => a.addEventListener('click', closeMenu));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMenu(); });
    window.addEventListener('pageshow', closeMenu);

    // Top bar border on scroll — at most one update per frame
    const topbar = $('#appTopbar');
    if (topbar) {
        let ticking = false;
        const update = () => {
            topbar.classList.toggle('scrolled', window.scrollY > 4);
            ticking = false;
        };
        window.addEventListener('scroll', () => {
            if (!ticking) { ticking = true; requestAnimationFrame(update); }
        }, { passive: true });
        update();
    }

    $$('.flash[data-autohide]').forEach(autohide);

    // Show/hide password
    $$('[data-pw-toggle]').forEach((btn) => btn.addEventListener('click', () => {
        const input = $(btn.dataset.pwToggle);
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.innerHTML = `<i class="bx ${show ? 'bx-hide' : 'bx-show'}"></i>`;
    }));

    // Confirm before destructive submits
    $$('form[data-confirm]').forEach((form) => form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    }));

    // Double-submit protection + "Saving…" label
    $$('form').forEach((form) => form.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        const btn = form.querySelector('[type="submit"][data-saving-text]');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<span class="spinner-border spinner-border-sm"></span> ${btn.dataset.savingText}`;
        }
    }));
}

// ---------------------------------------------------------------
// Document form
// ---------------------------------------------------------------
function initDocForm() {
    const form = $('#docForm');
    if (!form) return;

    const type = form.dataset.type;
    const currency = form.dataset.currency;
    const isWarranty = type === 'warranty';
    const list = $('#items');
    const tpl = $('#itemTemplate');
    let dirty = false;

    const autosize = (ta) => {
        ta.style.height = 'auto';
        ta.style.height = Math.max(ta.scrollHeight + 2, 46) + 'px';
    };

    const reindex = () => {
        $$('[data-item]', list).forEach((card, i) => {
            $('[data-item-no]', card).textContent = i + 1;
            $$('[name^="items["]', card).forEach((el) => {
                el.name = el.name.replace(/^items\[[^\]]*\]/, `items[${i}]`);
            });
            $$('[id^="m-"]', card).forEach((el) => {
                const suffix = el.id.endsWith('-p') ? 'p' : 'f';
                el.id = `m-${i}-${suffix}`;
                const label = el.nextElementSibling;
                if (label) label.htmlFor = el.id;
            });
        });
        const count = $$('[data-item]', list).length;
        $('#itemCount').textContent = `${count} ${count === 1 ? 'line' : 'lines'}`;
    };

    const calc = () => {
        if (isWarranty) return;
        let subtotal = 0;
        $$('[data-item]', list).forEach((card) => {
            const fixed = $('[data-mode][value="fixed"]', card)?.checked;
            let line;
            if (fixed) {
                line = num($('[data-amount]', card).value);
            } else {
                const qtyRaw = $('[data-qty]', card).value;
                line = num($('[data-price]', card).value) * (qtyRaw === '' ? 1 : num(qtyRaw));
            }
            $('[data-line-total]', card).textContent = fmt(line);
            subtotal += line;
        });
        const discount = Math.min(num($('#discount')?.value), subtotal);
        const total = subtotal - discount;
        $('#sumSubtotal').textContent = fmt(subtotal);
        $('#sumTotal').textContent = `${currency} ${fmt(total)}`;
        $('#barTotal').textContent = `${currency} ${fmt(total)}`;
        const adv = $('#advance');
        if (adv) {
            const a = num(adv.value);
            $('#balanceLine').hidden = a <= 0;
            $('#sumBalance').textContent = `${currency} ${fmt(Math.max(0, total - a))}`;
        }
    };

    const warrantyPreview = () => {
        const box = $('#warrantyPreview');
        if (!box) return;
        const start = $('#issue_date').value;
        if (!start) { box.textContent = ''; return; }
        const d = new Date(start + 'T00:00:00');
        const plus = (y) => { const x = new Date(d); x.setFullYear(x.getFullYear() + y); return x; };
        const f = (x) => x.toLocaleDateString('en-GB');
        const u = num($('#unit_warranty_years').value);
        const c = num($('#compressor_warranty_years').value);
        box.innerHTML = `<div><strong>Unit:</strong> ${f(d)} to ${f(plus(u))}</div><div><strong>Compressor:</strong> ${f(d)} to ${f(plus(c))}</div>`;
    };

    const setMode = (card) => {
        const fixed = $('[data-mode][value="fixed"]', card)?.checked;
        const priced = $('[data-priced]', card);
        const fixedBox = $('[data-fixed]', card);
        if (!priced) return;
        // Carry the value over so switching does not lose the number
        if (fixed && !$('[data-amount]', card).value) {
            const qtyRaw = $('[data-qty]', card).value;
            const v = num($('[data-price]', card).value) * (qtyRaw === '' ? 1 : num(qtyRaw));
            if (v) $('[data-amount]', card).value = v;
        }
        priced.hidden = fixed;
        fixedBox.hidden = !fixed;
    };

    const addItem = (data = {}) => {
        const html = tpl.innerHTML.replace(/__i__/g, String(Date.now()));
        const wrap = document.createElement('div');
        wrap.innerHTML = html.trim();
        const card = wrap.firstElementChild;
        list.appendChild(card);
        const ta = $('textarea', card);
        if (data.description) ta.value = data.description;
        if (!isWarranty) {
            if (data.price !== undefined && data.price !== null) {
                $('[data-price]', card).value = data.price;
            } else if (data.description) {
                // No price saved: let him type it
                setTimeout(() => $('[data-price]', card).focus(), 50);
            }
            if (data.unit) $('[name$="[unit]"]', card).value = data.unit;
        }
        reindex();
        calc();
        autosize(ta);
        if (!data.description) ta.focus({ preventScroll: true });
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        dirty = true;
        return card;
    };

    list.addEventListener('input', (e) => {
        dirty = true;
        if (e.target.matches('textarea')) autosize(e.target);
        calc();
    });
    list.addEventListener('change', (e) => {
        if (e.target.matches('[data-mode]')) {
            setMode(e.target.closest('[data-item]'));
            calc();
        }
    });
    list.addEventListener('click', (e) => {
        const card = e.target.closest('[data-item]');
        if (e.target.closest('[data-remove-item]')) {
            const cards = $$('[data-item]', list);
            if (cards.length === 1) {
                // Keep one empty line instead of none
                $$('input:not([type=radio]), textarea', card).forEach((el) => { el.value = ''; });
            } else {
                card.remove();
            }
            reindex(); calc(); dirty = true;
        }
    });

    $('[data-add-item]').addEventListener('click', () => addItem());
    form.addEventListener('input', (e) => {
        dirty = true;
        if (['discount', 'advance'].includes(e.target.id)) calc();
        if (['issue_date', 'unit_warranty_years', 'compressor_warranty_years'].includes(e.target.id)) warrantyPreview();
    });

    // Price list picker
    const priceData = JSON.parse($('#priceData')?.textContent || '[]');
    const priceList = $('#priceList');
    if (priceList) {
        const render = (term = '') => {
            const t = term.trim().toLowerCase();
            const rows = priceData.filter((p) => !t || p.name.toLowerCase().includes(t));
            priceList.innerHTML = rows.length
                ? rows.map((p) => `<button type="button" data-pick="${p.id}"><i class="bx bx-plus-circle"></i><span class="nm">${esc(p.name)}</span><span class="pr">${p.price !== null ? fmt(p.price) + (p.unit ? ' / ' + esc(p.unit) : '') : 'Ask'}</span></button>`).join('')
                : '<div class="text-center text-muted py-4">No items. Add them in Price List.</div>';
        };
        render();
        $('#priceSearch').addEventListener('input', (e) => render(e.target.value));
        priceList.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-pick]');
            if (!btn) return;
            const p = priceData.find((x) => String(x.id) === btn.dataset.pick);
            // Reuse the first line if it is still empty
            const first = $$('[data-item]', list);
            const emptyCard = first.length === 1 && !$('textarea', first[0]).value.trim() ? first[0] : null;
            if (emptyCard) emptyCard.remove();
            addItem({ description: p.name, price: p.price, unit: p.unit });
            Modal.getInstance($('#priceSheet'))?.hide();
            toast('Added: ' + p.name);
        });
        $('#priceSheet').addEventListener('shown.bs.modal', () => {
            if (window.innerWidth >= 768) $('#priceSearch').focus();
        });
    }

    // Customer suggestions
    const customers = JSON.parse($('#customersData')?.textContent || '[]');
    const nameInput = $('#customer_name');
    const box = $('#customerSuggest');
    let activeIdx = -1;
    const closeSuggest = () => { box.classList.remove('show'); activeIdx = -1; };
    const pickCustomer = (c) => {
        nameInput.value = c.name;
        if (c.phone) $('#customer_phone').value = c.phone;
        if (c.address) $('#customer_address').value = c.address;
        closeSuggest();
        dirty = true;
    };
    nameInput.addEventListener('input', () => {
        const t = nameInput.value.trim().toLowerCase();
        if (t.length < 1) return closeSuggest();
        const rows = customers.filter((c) => c.name.toLowerCase().includes(t) || (c.phone || '').includes(t)).slice(0, 6);
        if (!rows.length || (rows.length === 1 && rows[0].name.toLowerCase() === t)) return closeSuggest();
        box.innerHTML = rows.map((c, i) => `<button type="button" data-cust="${i}"><strong>${esc(c.name)}</strong><small>${esc([c.phone, c.address].filter(Boolean).join(' · ') || 'Saved customer')}</small></button>`).join('');
        box._rows = rows;
        box.classList.add('show');
    });
    nameInput.addEventListener('keydown', (e) => {
        if (!box.classList.contains('show')) return;
        const btns = $$('button', box);
        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            activeIdx = (activeIdx + (e.key === 'ArrowDown' ? 1 : -1) + btns.length) % btns.length;
            btns.forEach((b, i) => b.classList.toggle('active', i === activeIdx));
        } else if (e.key === 'Enter' && activeIdx >= 0) {
            e.preventDefault();
            pickCustomer(box._rows[activeIdx]);
        } else if (e.key === 'Escape') {
            closeSuggest();
        }
    });
    box.addEventListener('mousedown', (e) => {
        const btn = e.target.closest('[data-cust]');
        if (btn) { e.preventDefault(); pickCustomer(box._rows[+btn.dataset.cust]); }
    });
    nameInput.addEventListener('blur', () => setTimeout(closeSuggest, 120));

    // Client-side check before submit (server validates too)
    form.addEventListener('submit', (e) => {
        let firstBad = null;
        $$('[required]', form).forEach((el) => {
            const bad = !String(el.value).trim();
            el.classList.toggle('is-invalid', bad);
            if (bad && !firstBad) firstBad = el;
        });
        if (firstBad) {
            e.preventDefault();
            e.stopImmediatePropagation();
            firstBad.focus();
            firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
            toast('Please fill the highlighted fields', true);
            return;
        }
        dirty = false;
    }, true);
    form.addEventListener('input', (e) => e.target.classList.remove('is-invalid'));

    window.addEventListener('beforeunload', (e) => {
        if (dirty) { e.preventDefault(); e.returnValue = ''; }
    });

    $$('textarea[data-autosize]', form).forEach(autosize);
    $$('[data-item]', list).forEach(setMode);
    reindex();
    calc();
    warrantyPreview();
    dirty = false;
}

// ---------------------------------------------------------------
// Document view: scaled A4 preview + share
// ---------------------------------------------------------------
function initDocView() {
    const scaler = $('[data-paper]');
    if (scaler) {
        const frame = $('iframe', scaler);
        const fit = () => {
            let h = 1123;
            try {
                const body = frame.contentDocument?.body;
                if (body) h = Math.max(1123, body.scrollHeight);
            } catch (_) { /* cross-origin: keep A4 */ }
            frame.style.height = h + 'px';
            const scale = Math.min(1, scaler.clientWidth / 794);
            frame.style.transform = `scale(${scale})`;
            scaler.style.height = h * scale + 'px';
        };
        frame.addEventListener('load', fit);
        window.addEventListener('resize', fit);
        fit();
    }

    $$('[data-share-pdf]').forEach((btn) => btn.addEventListener('click', async () => {
        const url = btn.dataset.sharePdf;
        const name = btn.dataset.fileName;
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Preparing PDF…';
        try {
            const res = await fetch(url, { credentials: 'same-origin' });
            if (!res.ok) throw new Error('PDF failed');
            const blob = await res.blob();
            const file = new File([blob], name, { type: 'application/pdf' });
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                await navigator.share({ files: [file], title: btn.dataset.shareTitle });
            } else {
                // Desktop / older browsers: download instead
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = name;
                document.body.appendChild(a);
                a.click();
                setTimeout(() => { URL.revokeObjectURL(a.href); a.remove(); }, 1000);
                toast('PDF downloaded — attach it in WhatsApp or email');
            }
        } catch (err) {
            if (err?.name !== 'AbortError') toast('Could not share the PDF. Try Download.', true);
        } finally {
            btn.disabled = false;
            btn.innerHTML = original;
        }
    }));
}

// ---------------------------------------------------------------
// Price list page
// ---------------------------------------------------------------
function initPriceList() {
    const form = $('#priceEditForm');
    if (!form) return;
    const modal = Modal.getOrCreateInstance($('#priceEdit'));
    let current = null;

    $$('[data-price-edit]').forEach((btn) => btn.addEventListener('click', () => {
        current = JSON.parse(btn.dataset.priceEdit);
        const editing = !!current.id;
        form.action = editing ? `${form.dataset.update}/${current.id}` : form.dataset.store;
        form.querySelector('[name="_method"]').value = editing ? 'PUT' : 'POST';
        $('#pe-name').value = current.name || '';
        $('#pe-price').value = current.price ?? '';
        $('#pe-unit').value = current.unit || '';
        $('#pe-delete').hidden = !editing;
        $('#priceEditTitle').textContent = editing ? 'Edit item' : 'New item';
        modal.show();
    }));

    $('#priceEdit').addEventListener('shown.bs.modal', () => $('#pe-name').focus());

    $('#pe-delete').addEventListener('click', () => {
        if (!current?.id || !confirm('Delete this item from the price list?')) return;
        const del = $('#priceDeleteForm');
        del.action = `${form.dataset.update}/${current.id}`;
        del.submit();
    });
}

// ---------------------------------------------------------------
// PWA: service worker + install button
// ---------------------------------------------------------------
function initPwa() {
    if ('serviceWorker' in navigator && location.protocol === 'https:') {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    }
    let deferred = null;
    const btn = $('#installBtn');
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferred = e;
        if (btn) btn.hidden = false;
    });
    btn?.addEventListener('click', async () => {
        if (!deferred) return;
        deferred.prompt();
        await deferred.userChoice;
        deferred = null;
        btn.hidden = true;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initShell();
    initDocForm();
    initDocView();
    initPriceList();
    initPwa();
});
