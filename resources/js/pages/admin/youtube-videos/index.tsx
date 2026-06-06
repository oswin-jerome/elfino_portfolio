import { Head, Link, router } from '@inertiajs/react';
import { Pencil, Plus, Trash2 } from 'lucide-react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';

type Video = {
    id: number;
    title: string;
    youtube_url: string;
    description: string | null;
    sort_order: number;
    is_published: boolean;
};

export default function YoutubeVideosIndex({ videos }: { videos: Video[] }) {
    const destroy = (id: number) => {
        if (confirm('Delete this video?')) {
            router.delete(`/admin/youtube-videos/${id}`);
        }
    };

    return (
        <>
            <Head title="YouTube Videos" />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <Heading title="YouTube videos" description="Manage videos shown on the public site." />
                    <Button asChild>
                        <Link href="/admin/youtube-videos/create">
                            <Plus className="size-4" />
                            Add video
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
                                        <th className="px-4 py-3 font-medium">Order</th>
                                        <th className="px-4 py-3 font-medium">Status</th>
                                        <th className="px-4 py-3 font-medium text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {videos.map((video) => (
                                        <tr key={video.id} className="border-b last:border-0">
                                            <td className="px-4 py-3">
                                                <p className="font-medium">{video.title}</p>
                                                <p className="text-xs text-muted-foreground">{video.youtube_url}</p>
                                            </td>
                                            <td className="px-4 py-3">{video.sort_order}</td>
                                            <td className="px-4 py-3">
                                                {video.is_published ? 'Published' : 'Hidden'}
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex justify-end gap-2">
                                                    <Button asChild size="sm" variant="outline">
                                                        <Link href={`/admin/youtube-videos/${video.id}/edit`}>
                                                            <Pencil className="size-3.5" />
                                                            Edit
                                                        </Link>
                                                    </Button>
                                                    <Button
                                                        size="sm"
                                                        variant="destructive"
                                                        onClick={() => destroy(video.id)}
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

YoutubeVideosIndex.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/admin' },
        { title: 'YouTube', href: '/admin/youtube-videos' },
    ],
};
