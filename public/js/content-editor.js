(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    document.addEventListener('click', (e) => {
        const del = e.target.closest('[data-testimonial-delete]');
        const add = e.target.closest('[data-testimonial-add]');
        const card = e.target.closest('[data-testimonial-card]');
        const sponsorDel = e.target.closest('[data-sponsor-delete]');
        const sponsorAdd = e.target.closest('[data-sponsor-add]');
        const galleryDel = e.target.closest('[data-gallery-delete]');
        const galleryAdd = e.target.closest('[data-gallery-add]');
        const el = e.target.closest('[data-editable]');

        if (del) {
            e.preventDefault();
            e.stopPropagation();
            deleteTestimonial(del.dataset.testimonialDelete);
            return;
        }
        if (add) {
            e.preventDefault();
            e.stopPropagation();
            openTestimonialEditor(null, add.dataset.testimonialAdd);
            return;
        }
        if (card) {
            e.preventDefault();
            e.stopPropagation();
            openTestimonialEditor(card.dataset.testimonialCard, null);
            return;
        }
        if (sponsorDel) {
            e.preventDefault();
            e.stopPropagation();
            deleteSponsor(sponsorDel.dataset.sponsorDelete);
            return;
        }
        if (sponsorAdd) {
            e.preventDefault();
            e.stopPropagation();
            openSponsorEditor();
            return;
        }
        if (galleryDel) {
            e.preventDefault();
            e.stopPropagation();
            deleteGalleryPhoto(galleryDel.dataset.galleryDelete);
            return;
        }
        if (galleryAdd) {
            e.preventDefault();
            e.stopPropagation();
            openGalleryEditor(galleryAdd.dataset.galleryAdd);
            return;
        }
        if (el) {
            e.preventDefault();
            e.stopPropagation();
            openEditor(el);
        }
    });

    function openEditor(el) {
        const type = el.dataset.editableType;
        if (type === 'image') openImageEditor(el);
        else if (type === 'richtext') openRichtextEditor(el);
        else if (type === 'link') openLinkEditor(el);
        else openTextEditor(el);
    }

    function overlay(innerHtml) {
        const wrap = document.createElement('div');
        wrap.className = 'content-editor-overlay';
        wrap.innerHTML = `<div class="content-editor-panel">${innerHtml}</div>`;
        wrap.addEventListener('click', (e) => { if (e.target === wrap) wrap.remove(); });
        document.body.appendChild(wrap);
        return wrap;
    }

    function saveContent(key, page, type, value) {
        return fetch('/admin/content', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ key, page, type, value }),
        }).then((r) => {
            if (!r.ok) throw new Error('Save failed');
            return r.json();
        });
    }

    function openTextEditor(el) {
        const current = el.innerText.trim();
        const wrap = overlay(`
            <h3>Edit text</h3>
            <textarea>${current.replace(/</g, '&lt;')}</textarea>
            <div class="content-editor-actions">
                <button type="button" class="content-editor-cancel">Cancel</button>
                <button type="button" class="content-editor-save">Save</button>
            </div>
        `);
        const textarea = wrap.querySelector('textarea');
        wrap.querySelector('.content-editor-cancel').addEventListener('click', () => wrap.remove());
        wrap.querySelector('.content-editor-save').addEventListener('click', () => {
            const value = textarea.value;
            saveContent(el.dataset.editable, el.dataset.editablePage, 'text', value)
                .then(() => { el.innerText = value; wrap.remove(); })
                .catch(() => alert('Could not save — please try again.'));
        });
    }

    function openLinkEditor(el) {
        const current = el.getAttribute('href') || '';
        const wrap = overlay(`
            <h3>Edit link URL</h3>
            <textarea style="min-height:auto;" rows="2">${current.replace(/</g, '&lt;')}</textarea>
            <div class="content-editor-actions">
                <button type="button" class="content-editor-cancel">Cancel</button>
                <button type="button" class="content-editor-save">Save</button>
            </div>
        `);
        const textarea = wrap.querySelector('textarea');
        wrap.querySelector('.content-editor-cancel').addEventListener('click', () => wrap.remove());
        wrap.querySelector('.content-editor-save').addEventListener('click', () => {
            const value = textarea.value.trim();
            saveContent(el.dataset.editable, el.dataset.editablePage, 'link', value)
                .then(() => { el.setAttribute('href', value); wrap.remove(); })
                .catch(() => alert('Could not save — please try again.'));
        });
    }

    function openRichtextEditor(el) {
        const current = el.innerHTML;
        const wrap = overlay(`
            <h3>Edit content</h3>
            <div id="rte"></div>
            <div class="content-editor-actions">
                <button type="button" class="content-editor-cancel">Cancel</button>
                <button type="button" class="content-editor-save">Save</button>
            </div>
        `);
        const quill = new Quill(wrap.querySelector('#rte'), { theme: 'snow' });
        quill.root.innerHTML = current;

        wrap.querySelector('.content-editor-cancel').addEventListener('click', () => wrap.remove());
        wrap.querySelector('.content-editor-save').addEventListener('click', () => {
            const value = quill.root.innerHTML;
            saveContent(el.dataset.editable, el.dataset.editablePage, 'richtext', value)
                .then(() => { el.innerHTML = value; wrap.remove(); })
                .catch(() => alert('Could not save — please try again.'));
        });
    }

    function openImageEditor(el) {
        const wrap = overlay(`
            <h3>Replace image</h3>
            <input type="file" accept="image/jpeg,image/png,image/webp">
            <div class="content-editor-actions">
                <button type="button" class="content-editor-cancel">Cancel</button>
                <button type="button" class="content-editor-save">Upload &amp; Save</button>
            </div>
        `);
        const fileInput = wrap.querySelector('input[type="file"]');

        wrap.querySelector('.content-editor-cancel').addEventListener('click', () => wrap.remove());
        wrap.querySelector('.content-editor-save').addEventListener('click', () => {
            const file = fileInput.files[0];
            if (!file) { alert('Choose an image first.'); return; }

            const body = new FormData();
            body.append('key', el.dataset.editable);
            body.append('page', el.dataset.editablePage);
            body.append('image', file);
            body.append('_token', csrfToken);

            fetch('/admin/content/image', {
                method: 'POST',
                body,
                headers: { Accept: 'application/json' },
            })
                .then((r) => r.json())
                .then((data) => {
                    if (!data.url) {
                        alert(data.message || 'Upload failed.');
                        return;
                    }
                    if (el.tagName === 'IMG') {
                        el.src = data.url;
                    } else if (el.dataset.editableBg) {
                        el.style.background = `${el.dataset.editableGradient}, url('${data.url}') center/cover no-repeat`;
                    }
                    wrap.remove();
                })
                .catch(() => alert('Could not upload — please try again.'));
        });
    }

    function escapeAttr(value) {
        return String(value).replace(/"/g, '&quot;');
    }

    function deleteTestimonial(id) {
        if (!confirm('Remove this review?')) return;

        fetch(`/admin/testimonials/${id}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
        })
            .then((r) => {
                if (!r.ok) throw new Error('Delete failed');
                location.reload();
            })
            .catch(() => alert('Could not remove this review — please try again.'));
    }

    function openTestimonialEditor(id, page) {
        let quote = '';
        let name = '';
        let role = '';
        let rating = 5;
        let pageValue = page;

        if (id) {
            const card = document.querySelector(`[data-testimonial-card="${id}"]`);
            quote = card.querySelector('.testimonial-quote').textContent.replace(/^[“"]+|[”"]+$/g, '');
            name = card.querySelector('.testimonial-author .name').textContent;
            const roleEl = card.querySelector('.testimonial-author .role');
            role = roleEl ? roleEl.textContent : '';
            const starsMatch = card.querySelector('.stars').getAttribute('aria-label').match(/(\d+)/);
            rating = starsMatch ? starsMatch[1] : 5;
            pageValue = card.dataset.testimonialPage;
        }

        const options = [1, 2, 3, 4, 5]
            .map((n) => `<option value="${n}" ${String(rating) === String(n) ? 'selected' : ''}>${n} star${n === 1 ? '' : 's'}</option>`)
            .join('');

        const wrap = overlay(`
            <h3>${id ? 'Edit review' : 'Add a review'}</h3>
            <label>Quote</label>
            <textarea style="min-height:90px;">${quote.replace(/</g, '&lt;')}</textarea>
            <label>Name</label>
            <input type="text" value="${escapeAttr(name)}">
            <label>Role (optional)</label>
            <input type="text" value="${escapeAttr(role)}">
            <label>Rating</label>
            <select>${options}</select>
            <div class="content-editor-actions">
                <button type="button" class="content-editor-cancel">Cancel</button>
                <button type="button" class="content-editor-save">Save</button>
            </div>
        `);

        const [quoteEl, nameEl, roleEl2, ratingEl] = [
            wrap.querySelector('textarea'),
            wrap.querySelectorAll('input[type="text"]')[0],
            wrap.querySelectorAll('input[type="text"]')[1],
            wrap.querySelector('select'),
        ];

        wrap.querySelector('.content-editor-cancel').addEventListener('click', () => wrap.remove());
        wrap.querySelector('.content-editor-save').addEventListener('click', () => {
            const payload = {
                page: pageValue,
                quote: quoteEl.value.trim(),
                name: nameEl.value.trim(),
                role: roleEl2.value.trim(),
                rating: ratingEl.value,
            };

            if (!payload.quote || !payload.name) {
                alert('A quote and a name are required.');
                return;
            }

            const url = id ? `/admin/testimonials/${id}` : '/admin/testimonials';
            const method = id ? 'PUT' : 'POST';

            fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
            })
                .then((r) => r.json().then((data) => ({ ok: r.ok, data })))
                .then(({ ok, data }) => {
                    if (!ok) {
                        const first = data.errors ? Object.values(data.errors)[0][0] : data.message;
                        alert(first || 'Could not save this review.');
                        return;
                    }
                    location.reload();
                })
                .catch(() => alert('Could not save this review — please try again.'));
        });
    }

    function deleteSponsor(id) {
        if (!confirm('Remove this logo?')) return;

        fetch(`/admin/sponsors/${id}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
        })
            .then((r) => {
                if (!r.ok) throw new Error('Delete failed');
                location.reload();
            })
            .catch(() => alert('Could not remove this logo — please try again.'));
    }

    function openSponsorEditor() {
        const wrap = overlay(`
            <h3>Add a logo</h3>
            <label>Sponsor / partner name</label>
            <input type="text">
            <label>Logo image</label>
            <input type="file" accept="image/jpeg,image/png,image/webp">
            <div class="content-editor-actions">
                <button type="button" class="content-editor-cancel">Cancel</button>
                <button type="button" class="content-editor-save">Upload &amp; Save</button>
            </div>
        `);

        const nameInput = wrap.querySelector('input[type="text"]');
        const fileInput = wrap.querySelector('input[type="file"]');

        wrap.querySelector('.content-editor-cancel').addEventListener('click', () => wrap.remove());
        wrap.querySelector('.content-editor-save').addEventListener('click', () => {
            const name = nameInput.value.trim();
            const file = fileInput.files[0];

            if (!name) { alert('A sponsor name is required.'); return; }
            if (!file) { alert('Choose a logo image first.'); return; }

            const body = new FormData();
            body.append('name', name);
            body.append('image', file);
            body.append('_token', csrfToken);

            fetch('/admin/sponsors', {
                method: 'POST',
                body,
                headers: { Accept: 'application/json' },
            })
                .then((r) => r.json().then((data) => ({ ok: r.ok, data })))
                .then(({ ok, data }) => {
                    if (!ok) {
                        const first = data.errors ? Object.values(data.errors)[0][0] : data.message;
                        alert(first || 'Could not save this logo.');
                        return;
                    }
                    location.reload();
                })
                .catch(() => alert('Could not upload — please try again.'));
        });
    }

    function deleteGalleryPhoto(id) {
        if (!confirm('Remove this photo?')) return;

        fetch(`/admin/program-images/${id}`, {
            method: 'DELETE',
            headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrfToken },
        })
            .then((r) => {
                if (!r.ok) throw new Error('Delete failed');
                location.reload();
            })
            .catch(() => alert('Could not remove this photo — please try again.'));
    }

    function openGalleryEditor(program) {
        const wrap = overlay(`
            <h3>Add a photo</h3>
            <input type="file" accept="image/jpeg,image/png,image/webp">
            <div class="content-editor-actions">
                <button type="button" class="content-editor-cancel">Cancel</button>
                <button type="button" class="content-editor-save">Upload &amp; Save</button>
            </div>
        `);

        const fileInput = wrap.querySelector('input[type="file"]');

        wrap.querySelector('.content-editor-cancel').addEventListener('click', () => wrap.remove());
        wrap.querySelector('.content-editor-save').addEventListener('click', () => {
            const file = fileInput.files[0];
            if (!file) { alert('Choose a photo first.'); return; }

            const body = new FormData();
            body.append('program', program);
            body.append('image', file);
            body.append('_token', csrfToken);

            fetch('/admin/program-images', {
                method: 'POST',
                body,
                headers: { Accept: 'application/json' },
            })
                .then((r) => r.json().then((data) => ({ ok: r.ok, data })))
                .then(({ ok, data }) => {
                    if (!ok) {
                        const first = data.errors ? Object.values(data.errors)[0][0] : data.message;
                        alert(first || 'Could not save this photo.');
                        return;
                    }
                    location.reload();
                })
                .catch(() => alert('Could not upload — please try again.'));
        });
    }
})();
