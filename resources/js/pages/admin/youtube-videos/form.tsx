import { Form, Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Video = {
    id: number;
    title: string;
    youtube_url: string;
    description: string | null;
    sort_order: number;
    is_published: boolean;
};

export default function YoutubeVideoForm({ video }: { video: Video | null }) {
    const isEditing = video !== null;

    return (
        <>
            <Head title={isEditing ? 'Edit video' : 'Add video'} />

            <div className="flex flex-col gap-6 p-4">
                <Heading
                    title={isEditing ? 'Edit YouTube video' : 'Add YouTube video'}
                    description="Paste a YouTube URL or video ID."
                />

                <Form
                    action={isEditing ? `/admin/youtube-videos/${video.id}` : '/admin/youtube-videos'}
                    method={isEditing ? 'put' : 'post'}
                    className="mx-auto w-full max-w-2xl space-y-6"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="title">Title</Label>
                                <Input id="title" name="title" defaultValue={video?.title ?? ''} required />
                                <InputError message={errors.title} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="youtube_url">YouTube URL</Label>
                                <Input
                                    id="youtube_url"
                                    name="youtube_url"
                                    defaultValue={video?.youtube_url ?? ''}
                                    required
                                />
                                <InputError message={errors.youtube_url} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="description">Description</Label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows={4}
                                    defaultValue={video?.description ?? ''}
                                    className="border-input bg-background flex w-full rounded-md border px-3 py-2 text-sm shadow-xs"
                                />
                                <InputError message={errors.description} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="sort_order">Sort order</Label>
                                <Input
                                    id="sort_order"
                                    name="sort_order"
                                    type="number"
                                    min={0}
                                    defaultValue={video?.sort_order ?? 0}
                                />
                                <InputError message={errors.sort_order} />
                            </div>

                            <div className="flex items-center gap-2">
                                <input
                                    id="is_published"
                                    name="is_published"
                                    type="checkbox"
                                    value="1"
                                    defaultChecked={video?.is_published ?? true}
                                    className="size-4 rounded border"
                                />
                                <Label htmlFor="is_published">Visible on public site</Label>
                            </div>

                            <div className="flex gap-3">
                                <Button type="submit" disabled={processing}>
                                    {isEditing ? 'Save changes' : 'Add video'}
                                </Button>
                                <Button asChild variant="outline">
                                    <Link href="/admin/youtube-videos">Cancel</Link>
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

YoutubeVideoForm.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/admin' },
        { title: 'YouTube', href: '/admin/youtube-videos' },
        { title: 'Form', href: '#' },
    ],
};
