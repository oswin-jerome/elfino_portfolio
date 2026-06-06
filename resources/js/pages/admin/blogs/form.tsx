import { Head, Link, useForm } from '@inertiajs/react';
import { FormEvent } from 'react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import RichTextEditor from '@/components/rich-text-editor';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { isEditorContentEmpty } from '@/lib/rich-text';

type ThemeOption = { value: string; label: string };

type Blog = {
    id: number;
    title: string;
    slug: string;
    theme: string;
    excerpt: string | null;
    content: string;
    youtube_url: string | null;
    is_published: boolean;
};

type Props = {
    blog: Blog | null;
    themes: ThemeOption[];
};

export default function BlogForm({ blog, themes }: Props) {
    const isEditing = blog !== null;

    const form = useForm({
        title: blog?.title ?? '',
        slug: blog?.slug ?? '',
        theme: blog?.theme ?? themes[0]?.value ?? '',
        excerpt: blog?.excerpt ?? '',
        content: blog?.content ?? '',
        youtube_url: blog?.youtube_url ?? '',
        is_published: blog?.is_published ?? false,
    });

    const submit = (event: FormEvent) => {
        event.preventDefault();

        if (isEditorContentEmpty(form.data.content)) {
            form.setError('content', 'Content is required.');

            return;
        }

        if (isEditing) {
            form.put(`/admin/blogs/${blog.id}`);
        } else {
            form.post('/admin/blogs');
        }
    };

    return (
        <>
            <Head title={isEditing ? 'Edit blog post' : 'Create blog post'} />

            <div className="flex flex-col gap-6 p-4">
                <Heading
                    title={isEditing ? 'Edit blog post' : 'Create blog post'}
                    description="Write content for the public site. You can optionally link a YouTube video."
                />

                <form onSubmit={submit} className="mx-auto w-full max-w-3xl space-y-6">
                    <div className="grid gap-2">
                        <Label htmlFor="title">Title</Label>
                        <Input
                            id="title"
                            name="title"
                            value={form.data.title}
                            onChange={(event) => form.setData('title', event.target.value)}
                            required
                        />
                        <InputError message={form.errors.title} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="slug">Slug (optional)</Label>
                        <Input
                            id="slug"
                            name="slug"
                            value={form.data.slug}
                            onChange={(event) => form.setData('slug', event.target.value)}
                            placeholder="auto-generated from title"
                        />
                        <InputError message={form.errors.slug} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="theme">Theme</Label>
                        <select
                            id="theme"
                            name="theme"
                            value={form.data.theme}
                            onChange={(event) => form.setData('theme', event.target.value)}
                            className="border-input bg-background flex h-9 w-full rounded-md border px-3 py-1 text-sm shadow-xs"
                            required
                        >
                            {themes.map((theme) => (
                                <option key={theme.value} value={theme.value}>
                                    {theme.label}
                                </option>
                            ))}
                        </select>
                        <InputError message={form.errors.theme} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="excerpt">Excerpt</Label>
                        <textarea
                            id="excerpt"
                            name="excerpt"
                            rows={2}
                            value={form.data.excerpt}
                            onChange={(event) => form.setData('excerpt', event.target.value)}
                            className="border-input bg-background flex min-h-[60px] w-full rounded-md border px-3 py-2 text-sm shadow-xs"
                        />
                        <InputError message={form.errors.excerpt} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="content">Content</Label>
                        <RichTextEditor
                            value={form.data.content}
                            onChange={(content) => form.setData('content', content)}
                            invalid={Boolean(form.errors.content)}
                        />
                        <InputError message={form.errors.content} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="youtube_url">YouTube URL (optional)</Label>
                        <Input
                            id="youtube_url"
                            name="youtube_url"
                            value={form.data.youtube_url}
                            onChange={(event) => form.setData('youtube_url', event.target.value)}
                            placeholder="https://www.youtube.com/watch?v=..."
                        />
                        <InputError message={form.errors.youtube_url} />
                    </div>

                    <div className="flex items-center gap-2">
                        <input
                            id="is_published"
                            name="is_published"
                            type="checkbox"
                            checked={form.data.is_published}
                            onChange={(event) => form.setData('is_published', event.target.checked)}
                            className="size-4 rounded border"
                        />
                        <Label htmlFor="is_published">Publish on the public site</Label>
                    </div>

                    <div className="flex gap-3">
                        <Button type="submit" disabled={form.processing}>
                            {isEditing ? 'Save changes' : 'Create post'}
                        </Button>
                        <Button asChild variant="outline">
                            <Link href="/admin/blogs">Cancel</Link>
                        </Button>
                    </div>
                </form>
            </div>
        </>
    );
}

BlogForm.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/admin' },
        { title: 'Blogs', href: '/admin/blogs' },
        { title: 'Form', href: '#' },
    ],
};
