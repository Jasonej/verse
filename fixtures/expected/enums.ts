export const Status = {
    Draft: 'draft',
    Published: 'published',
} as const;

export type Status = (typeof Status)[keyof typeof Status];
