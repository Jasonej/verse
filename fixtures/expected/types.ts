type LocalArray = string[];
export type ExportedArray = ('draft' | 'published')[];

type LocalFunction = () => void;
export type ExportedFunction = (id: number) => string;

type LocalIndexedAccess = LocalKeyword['length'];
export type ExportedIndexedAccess = (typeof exportedValue)['length'];

type LocalKeyof = keyof LocalKeyword;
export type ExportedKeyof = keyof (LocalKeyword | ExportedKeyword);

type LocalKeyword = string;
export type ExportedKeyword = number;

type LocalLiteral = 'draft';
export type ExportedLiteral = -1;

type LocalObject = {};
export type ExportedObject = {
    id: number;
    title?: string | null;
};

type LocalQualifiedReference = Intl.Collator;
export type ExportedQualifiedReference = Intl.NumberFormat;

type LocalReference = LocalKeyword;
export type ExportedReference = ExportedKeyword;

const localValue = 'draft';
type LocalTypeof = typeof localValue;
export const exportedValue = 'published';
export type ExportedTypeof = typeof exportedValue;

type LocalUnion = string | null;
export type ExportedUnion = 'draft' | 'published';
