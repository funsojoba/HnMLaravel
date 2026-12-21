<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Services\CloudinaryUploader;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogPostController extends Controller
{
    public function __construct(private CloudinaryUploader $cloudinary)
    {
    }

    public function index()
    {
        $posts = BlogPost::latest()->paginate(25);

        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.form', ['post' => new BlogPost()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = ($data['slug'] ?? null) ?: BlogPost::generateUniqueSlug($data['title']);
        $data['cover_image'] = $this->storeCoverImage($request);

        if ($data['is_published']) {
            $data['published_at'] = now();
        }

        BlogPost::create($data);

        return redirect()->route('admin.blog.index')->with('success', 'Post created.');
    }

    public function edit(BlogPost $post)
    {
        return view('admin.blog.form', compact('post'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $data = $this->validated($request, $post->id);
        $data['slug'] = ($data['slug'] ?? null) ?: BlogPost::generateUniqueSlug($data['title'], $post->id);

        if ($request->boolean('remove_cover_image')) {
            $this->deleteCoverImage($post->cover_image);
            $data['cover_image'] = null;
        } elseif ($newImage = $this->storeCoverImage($request)) {
            $this->deleteCoverImage($post->cover_image);
            $data['cover_image'] = $newImage;
        }

        // Stamp published_at the first time a post goes live; leave it alone
        // on every later save so the original publish date sticks.
        if ($data['is_published'] && ! $post->published_at) {
            $data['published_at'] = now();
        } elseif (! $data['is_published']) {
            $data['published_at'] = null;
        }

        $post->update($data);

        return redirect()->route('admin.blog.index')->with('success', 'Post updated.');
    }

    public function destroy(BlogPost $post)
    {
        $this->deleteCoverImage($post->cover_image);

        $post->delete();

        return redirect()->route('admin.blog.index')->with('success', 'Post deleted.');
    }

    /**
     * Upload a single image dropped/pasted into the rich text editor and
     * hand its Cloudinary URL back as JSON for the editor to embed inline.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        $url = $this->cloudinary->upload($request->file('image'), 'blog-content');

        return response()->json(['url' => $url]);
    }

    private function storeCoverImage(Request $request): ?string
    {
        if (! $request->hasFile('cover_image')) {
            return null;
        }

        return $this->cloudinary->upload($request->file('cover_image'), 'blog-covers');
    }

    private function deleteCoverImage(?string $url): void
    {
        if ($url) {
            rescue(fn () => $this->cloudinary->deleteByUrl($url), report: false);
        }
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable', 'string', 'max:255', 'alpha_dash:ascii',
                Rule::unique('blog_posts', 'slug')->ignore($ignoreId),
            ],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'author_name' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        unset($data['cover_image']);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
