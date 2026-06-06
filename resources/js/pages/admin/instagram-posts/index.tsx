import { Head, Link, router } from '@inertiajs/react';
import { Pencil, Plus, Trash2 } from 'lucide-react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';

type Post = {
    id: number;
    image_url: string;
    post_url: string;
    caption: string | null;
    sort_order: number;
    is_published: boolean;
};

export default function InstagramPostsIndex({ posts }: { posts: Post[] }) {
    const destroy = (id: number) => {
        if (confirm('Delete this Instagram post?')) {
            router.delete(`/admin/instagram-posts/${id}`);
        }
    };

    return (
        <>
            <Head title="Instagram Posts" />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <Heading title="Instagram posts" description="Manage Instagram gallery items on the public site." />
                    <Button asChild>
                        <Link href="/admin/instagram-posts/create">
                            <Plus className="size-4" />
                            Add post
                        </Link>
                    </Button>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {posts.map((post) => (
                        <Card key={post.id} className="overflow-hidden py-0">
                            <img
                                src={post.image_url}
                                alt={post.caption ?? 'Instagram post'}
                                className="aspect-square w-full object-cover"
                            />
                            <CardContent className="space-y-3 p-4">
                                <p className="line-clamp-2 text-sm text-muted-foreground">
                                    {post.caption ?? 'No caption'}
                                </p>
                                <p className="text-xs text-muted-foreground">
                                    Order: {post.sort_order} · {post.is_published ? 'Published' : 'Hidden'}
                                </p>
                                <div className="flex gap-2">
                                    <Button asChild size="sm" variant="outline">
                                        <Link href={`/admin/instagram-posts/${post.id}/edit`}>
                                            <Pencil className="size-3.5" />
                                            Edit
                                        </Link>
                                    </Button>
                                    <Button
                                        size="sm"
                                        variant="destructive"
                                        onClick={() => destroy(post.id)}
                                    >
                                        <Trash2 className="size-3.5" />
                                        Delete
                                    </Button>
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </div>
            </div>
        </>
    );
}

InstagramPostsIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/admin' },
        { title: 'Instagram', href: '/admin/instagram-posts' },
    ],
};
