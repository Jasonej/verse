const localAsConst = ['draft'] as const;
export const exportedAsConst = {
    Draft: 'draft',
} as const;

const localCall = String(1);
export const exportedCall = Object.keys({
    draft: 'Draft',
});

const localPropertyAccess = 'draft'.length;
export const exportedPropertyAccess = [].length;

const localUnary = !true;
export const exportedUnary = typeof 'draft';
