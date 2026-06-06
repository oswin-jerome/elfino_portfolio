import { Head, Link, router } from '@inertiajs/react';
import { Pencil, Plus, Trash2 } from 'lucide-react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';

type Blog = {
    id: number;
    title: string;
    slug: string;
    theme: string;
    is_published: boolean;
    published_at: string | null;
    created_at: string;
};

export default function BlogsIndex({ blogs }: { blogs: Blog[] }) {
    const destroy = (id: number) => {
        if (confirm('Delete this blog post?')) {
            router.delete(`/admin/blogs/${id}`);
        }
    };

    return (
        <>
            <Head title="Blogs" />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <Heading title="Blog posts" description="Manage themed blog content for the public site." />
                    <Button asChild>
                        <Link href="/admin/blogs/create">
                            <Plus className="size-4" />
                            New post
                        </Link>
                    </Button>
                </div>

                <Card>
                    <CardContent className="p-0">
                        <div className="overflow-x-auto">
                            <table className="w-full text-sm">
                                <thead className="border-b bg-muted/40 text-left">
                                    <tr>
                                        <th className="px-4 py-3 font-medium">Title</th>
                                        <th className="px-4 py-3 font-medium">Theme</th>
                                        <th className="px-4 py-3 font-medium">Status</th>
                                        <th className="px-4 py-3 font-medium">Published</th>
                                        <th className="px-4 py-3 font-medium text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {blogs.map((blog) => (
                                        <tr key={blog.id} className="border-b last:border-0">
                                            <td className="px-4 py-3 font-medium">{blog.title}</td>
                                            <td className="px-4 py-3 capitalize text-muted-foreground">
                                                {blog.theme.replace(/-/g, ' ')}
                                            </td>
                                            <td className="px-4 py-3">
                                                <span
                                                    className={
                                                        blog.is_published
                                                            ? 'text-green-600'
                                                            : 'text-muted-foreground'
                                                    }
                                                >
                                                    {blog.is_published ? 'Published' : 'Draft'}
                                                </span>
                                            </td>
                                            <td className="px-4 py-3 text-muted-foreground">
                                                {blog.published_at
                                                    ? new Date(blog.published_at).toLocaleDateString()
                                                    : '—'}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex justify-end gap-2">
                                                    <Button asChild size="sm" variant="outline">
                                                        <Link href={`/admin/blogs/${blog.id}/edit`}>
                                                            <Pencil className="size-3.5" />
                                                            Edit
                                                        </Link>
                                                    </Button>
                                                    <Button
                                                        size="sm"
                                                        variant="destructive"
                                                        onClick={() => destroy(blog.id)}
                                                    >
                                                        <Trash2 className="size-3.5" />
                                                        Delete
                                                    </Button>
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}

BlogsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/admin' },
        { title: 'Blogs', href: '/admin/blogs' },
    ],
};
