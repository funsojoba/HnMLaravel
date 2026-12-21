@extends('admin.layout')

@section('title', 'Blog — Admin')

@section('content')
<div class="topbar">
    <h1>Blog</h1>
    <a href="{{ route('admin.blog.create') }}" class="btn btn-purple">+ New Post</a>
</div>

<table>
    <tr><th>Cover</th><th>Title</th><th>Author</th><th>Published</th><th>Date</th><th></th></tr>
    @forelse ($posts as $post)
        <tr>
            <td>
                @if ($post->cover_image)
                    <img src="{{ $post->cover_image }}" alt="" style="width:56px;height:40px;object-fit:cover;border-radius:6px;">
                @else
                    —
                @endif
            </td>
            <td>{{ $post->title }}</td>
            <td>{{ $post->author_name ?? '—' }}</td>
            <td>
                @if ($post->is_published)
                    <span class="pill paid">Published</span>
                @else
                    <span class="pill pending">Draft</span>
                @endif
            </td>
            <td>{{ $post->published_at?->format('M j, Y') ?? $post->created_at->format('M j, Y') }}</td>
            <td style="white-space:nowrap;">
                @if ($post->is_published)
                    <a href="{{ route('blog.show', $post) }}" class="btn btn-ghost" target="_blank">View</a>
                @endif
                <a href="{{ route('admin.blog.edit', $post) }}" class="btn btn-ghost">Edit</a>
                <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" style="display:inline"
                      onsubmit="return confirm('Delete this post?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">No blog posts yet — write your first one.</td></tr>
    @endforelse
</table>

<div class="pagination">{{ $posts->links() }}</div>
@endsection
