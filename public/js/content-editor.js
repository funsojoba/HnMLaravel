(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    document.addEventListener('click', (e) => {
        const el = e.target.closest('[data-editable]');
        if (!el) return;
        e.preventDefault();
        e.stopPropagation();
        openEditor(el);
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
                    if (!data.url) throw new Error(data.message || 'Upload failed');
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
})();
