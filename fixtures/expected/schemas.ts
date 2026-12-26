import { z } from 'zod';

export const Post = z.object({
    id: z.number(),
    title: z.string().nullable(),
    status: z.enum(['draft', 'published']),
});

export type Post = z.infer<typeof Post>;
