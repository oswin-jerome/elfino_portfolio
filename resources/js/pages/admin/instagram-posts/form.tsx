import { Form, Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Post = {
    id: number;
    image_url: string;
    post_url: string;
    caption: string | null;
    sort_order: number;
    is_published: boolean;
};

export default function InstagramPostForm({ post }: { post: Post | null }) {
    const isEditing = post !== null;

    return (
        <>
            <Head title={isEditing ? 'Edit Instagram post' : 'Add Instagram post'} />

            <div className="flex flex-col gap-6 p-4">
                <Heading
                    title={isEditing ? 'Edit Instagram post' : 'Add Instagram post'}
                    description="Use the image URL and link to the Instagram post."
                />

                <Form
                    action={isEditing ? `/admin/instagram-posts/${post.id}` : '/admin/instagram-posts'}
                    method={isEditing ? 'put' : 'post'}
                    className="mx-auto w-full max-w-2xl space-y-6"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="image_url">Image URL</Label>
                                <Input
                                    id="image_url"
                                    name="image_url"
                                    defaultValue={post?.image_url ?? ''}
                                    required
                                />
                                <InputError message={errors.image_url} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="post_url">Instagram post URL</Label>
                                <Input
                                    id="post_url"
                                    name="post_url"
                                    defaultValue={post?.post_url ?? ''}
                                    required
                                />
                                <InputError message={errors.post_url} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="caption">Caption</Label>
                                <textarea
                                    id="caption"
                                    name="caption"
                                    rows={3}
                                    defaultValue={post?.caption ?? ''}
                                    className="border-input bg-background flex w-full rounded-md border px-3 py-2 text-sm shadow-xs"
                                />
                                <InputError message={errors.caption} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="sort_order">Sort order</Label>
                                <Input
                                    id="sort_order"
                                    name="sort_order"
                                    type="number"
                                    min={0}
                                    defaultValue={post?.sort_order ?? 0}
                                />
                                <InputError message={errors.sort_order} />
                            </div>

                            <div className="flex items-center gap-2">
                                <input
                                    id="is_published"
                                    name="is_published"
                                    type="checkbox"
                                    value="1"
                                    defaultChecked={post?.is_published ?? true}
                                    className="size-4 rounded border"
                                />
                                <Label htmlFor="is_published">Visible on public site</Label>
                            </div>

                            <div className="flex gap-3">
                                <Button type="submit" disabled={processing}>
                                    {isEditing ? 'Save changes' : 'Add post'}
                                </Button>
                                <Button asChild variant="outline">
                                    <Link href="/admin/instagram-posts">Cancel</Link>
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

InstagramPostForm.layout = {
    breadcrumbs: [
        { title: 'Dashboard', href: '/admin' },
        { title: 'Instagram', href: '/admin/instagram-posts' },
        { title: 'Form', href: '#' },
    ],
};
