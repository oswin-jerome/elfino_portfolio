import { Head, Link } from '@inertiajs/react';
import { FileText, Instagram, Youtube } from 'lucide-react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

type BlogSummary = {
    id: number;
    title: string;
    theme: string;
    is_published: boolean;
    published_at: string | null;
    created_at: string;
};

type Props = {
    stats: {
        blogs: number;
        publishedBlogs: number;
        videos: number;
        instagramPosts: number;
    };
    recentBlogs: BlogSummary[];
};

const statCards = [
    { key: 'blogs', label: 'Total blogs', icon: FileText },
    { key: 'publishedBlogs', label: 'Published blogs', icon: FileText },
    { key: 'videos', label: 'YouTube videos', icon: Youtube },
    { key: 'instagramPosts', label: 'Instagram posts', icon: Instagram },
] as const;

export default function AdminDashboard({ stats, recentBlogs }: Props) {
    return (
        <>
            <Head title="Admin Dashboard" />

            <div className="flex flex-col gap-6 p-4">
                <Heading
                    title="Elfino Admin"
                    description="Manage blogs, videos, and Instagram posts for the public site."
                />

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {statCards.map(({ key, label, icon: Icon }) => (
                        <Card key={key}>
                            <CardHeader className="flex flex-row items-center justify-between pb-2">
                                <CardTitle className="text-sm font-medium text-muted-foreground">
                                    {label}
                                </CardTitle>
                                <Icon className="size-4 text-muted-foreground" />
                            </CardHeader>
                            <CardContent>
                                <p className="text-3xl font-semibold">{stats[key]}</p>
                            </CardContent>
                        </Card>
                    ))}
                </div>

                <div className="flex flex-wrap gap-3">
                    <Button asChild>
                        <Link href="/admin/blogs/create">New blog post</Link>
                    </Button>
                    <Button asChild variant="outline">
                        <Link href="/admin/youtube-videos/create">Add YouTube video</Link>
                    </Button>
                    <Button asChild variant="outline">
                        <Link href="/admin/instagram-posts/create">Add Instagram post</Link>
                    </Button>
                    <Button asChild variant="ghost">
                        <a href="/" target="_blank" rel="noopener noreferrer">
                            View public site
                        </a>
                    </Button>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle>Recent blog posts</CardTitle>
                    </CardHeader>
                    <CardContent>
                        {recentBlogs.length === 0 ? (
                            <p className="text-sm text-muted-foreground">No blog posts yet.</p>
                        ) : (
                            <ul className="divide-y">
                                {recentBlogs.map((blog) => (
                                    <li
                                        key={blog.id}
                                        className="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between"
                                    >
                                        <div>
                                            <Link
                                                href={`/admin/blogs/${blog.id}/edit`}
                                                className="font-medium hover:underline"
                                            >
                                                {blog.title}
                                            </Link>
                                            <p className="text-xs text-muted-foreground">
                                                {blog.theme.replace(/-/g, ' ')} ·{' '}
                                                {blog.is_published ? 'Published' : 'Draft'}
                                            </p>
                                        </div>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </CardContent>
                </Card>
            </div>
        </>
    );
}

AdminDashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard', href: '/admin' }],
};
