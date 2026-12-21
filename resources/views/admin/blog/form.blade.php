@extends('admin.layout')

@section('title', ($post->exists ? 'Edit' : 'New').' Post — Admin')

@section('content')
<div class="topbar">
    <h1>{{ $post->exists ? 'Edit Post' : 'New Post' }}</h1>
    <a href="{{ route('admin.blog.index') }}" class="btn btn-ghost">← Back</a>
</div>

@if ($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
@endif

<form method="POST" enctype="multipart/form-data" id="postForm"
      action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
      class="card" style="max-width:860px;">
    @csrf
    @if ($post->exists) @method('PUT') @endif

    <div class="form-grid">
        <div class="field full">
            <label>Title *</label>
            <input type="text" id="titleInput" name="title" value="{{ old('title', $post->title) }}" required>
        </div>
        <div class="field full">
            <label>Slug</label>
            <input type="text" id="slugInput" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="auto-generated from the title if left blank">
            <span class="hint">Used in the post's URL: /blog/your-slug</span>
        </div>
        <div class="field">
            <label>Author</label>
            <input type="text" name="author_name" value="{{ old('author_name', $post->author_name ?? session('admin_name')) }}">
        </div>
        <div class="field full">
            <label>Excerpt</label>
            <textarea name="excerpt" rows="2" maxlength="500">{{ old('excerpt', $post->excerpt) }}</textarea>
            <span class="hint">Short summary shown on the blog listing page. Leave blank to auto-generate one from the content.</span>
        </div>
        <div class="field full">
            <label>Cover Image</label>
            @if ($post->exists && $post->cover_image)
                <div style="display:flex;align-items:center;gap:.8rem;margin-bottom:.6rem;">
                    <img src="{{ $post->cover_image }}" alt="" style="width:120px;height:72px;object-fit:cover;border-radius:8px;">
                    <label style="display:flex;align-items:center;gap:.4rem;font-weight:400;">
                        <input type="checkbox" name="remove_cover_image" value="1" style="width:auto;"> Remove cover image
                    </label>
                </div>
            @endif
            <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
            <span class="hint">JPG, PNG or WEBP, up to 5MB.</span>
        </div>
        <div class="field full">
            <label>Content *</label>
            <div id="editor" style="background:#fff;min-height:320px;">{!! old('content', $post->content) !!}</div>
            <textarea name="content" id="contentInput" style="display:none;">{{ old('content', $post->content) }}</textarea>
        </div>
        <div class="field full">
            <label style="display:flex;align-items:center;gap:.5rem;">
                <input type="checkbox" name="is_published" value="1" style="width:auto;"
                       {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                Published (visible on the website)
            </label>
        </div>
    </div>

    <button type="submit" class="btn btn-purple" style="margin-top:1.4rem;">
        {{ $post->exists ? 'Save Changes' : 'Create Post' }}
    </button>
</form>

<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
(function () {
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Write the post…',
        modules: {
            toolbar: {
                container: [
                    [{ header: [2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'link', 'image'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['clean'],
                ],
                handlers: { image: () => fileInput.click() },
            },
        },
    });

    // Hidden file input used by both the toolbar image button and drag/paste.
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/jpeg,image/png,image/webp,image/gif';
    fileInput.style.display = 'none';
    document.body.appendChild(fileInput);
    fileInput.addEventListener('change', () => {
        if (fileInput.files[0]) uploadAndEmbed(fileInput.files[0]);
        fileInput.value = '';
    });

    function uploadAndEmbed(file) {
        const range = quill.getSelection(true);
        quill.insertText(range.index, 'Uploading image…', { italic: true });

        const body = new FormData();
        body.append('image', file);
        body.append('_token', document.querySelector('input[name="_token"]').value);

        fetch(@json(route('admin.blog.upload-image')), {
            method: 'POST',
            body,
            headers: { Accept: 'application/json' },
        })
            .then((r) => r.json())
            .then((data) => {
                quill.deleteText(range.index, 'Uploading image…'.length);
                if (data.url) {
                    quill.insertEmbed(range.index, 'image', data.url);
                    quill.setSelection(range.index + 1);
                } else {
                    alert(data.message || 'Image upload failed.');
                }
            })
            .catch(() => {
                quill.deleteText(range.index, 'Uploading image…'.length);
                alert('Image upload failed.');
            });
    }

    // Drag-and-drop images straight into the editor.
    quill.root.addEventListener('drop', (e) => {
        const file = e.dataTransfer?.files?.[0];
        if (file && file.type.startsWith('image/')) {
            e.preventDefault();
            uploadAndEmbed(file);
        }
    });

    // Auto-suggest a slug from the title, but only while the admin hasn't
    // typed their own slug yet.
    const titleInput = document.getElementById('titleInput');
    const slugInput = document.getElementById('slugInput');
    let slugTouched = slugInput.value.length > 0;
    slugInput.addEventListener('input', () => { slugTouched = slugInput.value.length > 0; });
    titleInput.addEventListener('input', () => {
        if (slugTouched) return;
        slugInput.value = titleInput.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    });

    const contentInput = document.getElementById('contentInput');
    quill.on('text-change', () => { contentInput.value = quill.root.innerHTML; });

    document.getElementById('postForm').addEventListener('submit', (e) => {
        contentInput.value = quill.root.innerHTML;
        if (quill.getText().trim().length === 0) {
            e.preventDefault();
            alert('Please write some content for the post.');
        }
    });
})();
</script>
@endsection
