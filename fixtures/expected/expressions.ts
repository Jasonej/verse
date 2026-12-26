const localArrow = () => ({});
export const exportedArrow = (value: number) => value + 1;

const localAsConst = ['draft'] as const;
export const exportedAsConst = {
    Draft: 'draft',
} as const;

const localBinary = 1 + 1;
export const exportedBinary = localBinary > 1 && localBinary < 3;

const localCall = String(1);
export const exportedCall = Object.keys({
    draft: 'Draft',
});

const localPropertyAccess = 'draft'.length;
export const exportedPropertyAccess = [].length;

const localUnary = !true;
export const exportedUnary = typeof 'draft';
