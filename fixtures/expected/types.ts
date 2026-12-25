type LocalKeyword = string;
export type ExportedKeyword = number;

type LocalLiteral = 'draft';
export type ExportedLiteral = -1;

type LocalReference = LocalKeyword;
export type ExportedReference = ExportedKeyword;

type LocalTypeof = typeof localValue;
export type ExportedTypeof = typeof exportedValue;

type LocalUnion = string | null;
export type ExportedUnion = 'draft' | 'published';
